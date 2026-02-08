<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Deadline;
use App\Models\Client;
use App\Models\ClientCertificate;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'super_admin') {
            return redirect()->route('offices.index');
        }

        $officeId = auth()->user()->office_id;

        // 1. Total de clientes SOMENTE ATIVOS (O Global Scope já cuida do office_id)
        $totalClientsActive = Client::where('is_active', true)->count();

        // 2. Soma de todos os honorários de clientes ativos
        $totalFees = Client::where('is_active', true)->sum('fee_value');

        // 3. Próximos 5 vencimentos de honorários do mês
        $upcomingFees = Client::where('is_active', true)
            ->whereNotNull('fee_value')
            ->orderBy('due_day', 'asc')
            ->take(5)
            ->get();

        // 4. Prazos (Deadlines) do Escritório
        $totalPending = Deadline::where('status', 'pending')
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })->count();

        $totalDone = Deadline::where('status', 'done')
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })->count();

        // 5. Próximos 7 dias de prazos/obrigações
        $upcomingDeadlines = Deadline::with('client')
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })
            ->where('status', 'pending')
            ->whereDate('due_date', '<=', now()->addDays(7))
            ->orderBy('due_date', 'asc')
            ->get();

        $today = now()->startOfDay();
        $overdueCount = Deadline::where('status', 'pending')
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })
            ->whereDate('due_date', '<', $today)
            ->count();

        $dueTodayCount = Deadline::where('status', 'pending')
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })
            ->whereDate('due_date', '=', $today)
            ->count();

        $dueIn7Count = Deadline::where('status', 'pending')
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })
            ->whereDate('due_date', '>', $today)
            ->whereDate('due_date', '<=', $today->copy()->addDays(7))
            ->count();

        $criticalCount = Deadline::where('status', 'pending')
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })
            ->whereDate('due_date', '<=', $today->copy()->addDays(2))
            ->count();

        $deadlinesByClient = Deadline::select('client_id', DB::raw('count(*) as total'))
            ->where('status', 'pending')
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })
            ->groupBy('client_id')
            ->orderByDesc('total')
            ->with('client')
            ->take(5)
            ->get();

        $deadlinesByResponsible = Deadline::select('user_id', DB::raw('count(*) as total'))
            ->where('status', 'pending')
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->with('responsible')
            ->take(5)
            ->get();

        $riskChart = [
            ['label' => 'Atrasados', 'count' => $overdueCount, 'color' => 'bg-red-500'],
            ['label' => 'Vencem Hoje', 'count' => $dueTodayCount, 'color' => 'bg-orange-500'],
            ['label' => 'Até 7 dias', 'count' => $dueIn7Count, 'color' => 'bg-yellow-500'],
            ['label' => 'Críticos', 'count' => $criticalCount, 'color' => 'bg-indigo-500'],
        ];

        // 7. Indicadores financeiros (estimativas)
        $avgMinutesPerDeadline = (int) config('metrics.deadline_minutes', 20);
        $hourlyRate = (float) config('metrics.hourly_rate', 80);
        $lateFeePerDeadline = (float) config('metrics.late_fee_per_deadline', 150);

        $doneOnTime = Deadline::where('status', 'done')
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })
            ->whereRaw('DATE(updated_at) <= due_date')
            ->count();

        $doneLate = Deadline::where('status', 'done')
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })
            ->whereRaw('DATE(updated_at) > due_date')
            ->count();

        $estimatedHoursSaved = round(($doneOnTime * $avgMinutesPerDeadline) / 60, 1);
        $estimatedTimeSavings = $estimatedHoursSaved * $hourlyRate;
        $estimatedDelayAvoided = $doneOnTime * $lateFeePerDeadline;
        $estimatedRiskExposure = $overdueCount * $lateFeePerDeadline;

        // 6. Certificados Digitais vencendo nos próximos 30 dias
        $upcomingCertificates = \App\Models\ClientCertificate::with('client')
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })
            ->where('expires_at', '<=', now()->addDays(30))
            ->orderBy('expires_at', 'asc')
            ->get();

        return view('dashboard.index', compact(
            'totalClientsActive',
            'totalFees',
            'upcomingFees',
            'totalPending',
            'totalDone',
            'upcomingDeadlines',
            'upcomingCertificates',
            'overdueCount',
            'dueTodayCount',
            'dueIn7Count',
            'criticalCount',
            'deadlinesByClient',
            'deadlinesByResponsible',
            'riskChart',
            'doneOnTime',
            'doneLate',
            'estimatedHoursSaved',
            'estimatedTimeSavings',
            'estimatedDelayAvoided',
            'estimatedRiskExposure',
            'avgMinutesPerDeadline',
            'hourlyRate',
            'lateFeePerDeadline'
        ));
    }

    public function confirmCertificateView($id)
    {
        $cert = ClientCertificate::findOrFail($id);

        // Atualiza apenas se ainda não foi visualizado ou para atualizar a data do último clique
        $cert->update([
            'last_alert_viewed_at' => now()
        ]);

        // Retorna uma view simples de agradecimento
        return view('public.certificate_confirmed', ['cert' => $cert]);
    }
}
