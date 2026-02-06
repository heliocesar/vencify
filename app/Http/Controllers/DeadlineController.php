<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
use App\Models\Deadline;
use App\Models\Client;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class DeadlineController extends Controller
{
    public function index()
    {
        // O whereHas garante que o cliente do vencimento pertence ao escritório logado
        // (Embora o Global Scope do Client já faça boa parte do trabalho)
        $deadlines = Deadline::whereHas('client', function ($query) {
            $query->where('office_id', auth()->user()->office_id);
            $query->orderBy('due_date');
        })->with('client')->paginate(10);

        return view('deadlines.index', compact('deadlines'));
    }

    public function calendar(Request $request)
    {
        $officeId = auth()->user()->office_id;
        $view = $request->get('view', 'month');
        $referenceDate = Carbon::parse($request->get('date', now()));
        $clientId = $request->get('client_id');
        $typeFilter = $request->get('type');
        $statusFilter = $request->get('status');
        $responsibleId = $request->get('user_id');
        $recurringFilter = $request->get('recurring');
        $urgencyFilter = $request->get('urgency');
        $today = now()->startOfDay();

        if ($view === 'week') {
            $startDate = $referenceDate->copy()->startOfWeek(Carbon::MONDAY);
            $endDate = $referenceDate->copy()->endOfWeek(Carbon::SUNDAY);
        } else {
            $startDate = $referenceDate->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
            $endDate = $referenceDate->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);
        }

        $deadlinesQuery = Deadline::with(['client', 'responsible'])
            ->whereHas('client', function ($query) use ($officeId) {
                $query->where('office_id', $officeId);
            })
            ->whereDate('due_date', '>=', $startDate)
            ->whereDate('due_date', '<=', $endDate)
            ->orderBy('due_date', 'asc');

        if ($clientId) {
            $deadlinesQuery->where('client_id', $clientId);
        }

        if ($typeFilter) {
            $deadlinesQuery->where('type', 'like', '%' . $typeFilter . '%');
        }

        if ($statusFilter) {
            $deadlinesQuery->where('status', $statusFilter);
        }

        if ($responsibleId) {
            $deadlinesQuery->where('user_id', $responsibleId);
        }

        if ($recurringFilter !== null && $recurringFilter !== '') {
            $deadlinesQuery->where('is_recurring', $recurringFilter === '1');
        }

        if ($urgencyFilter) {
            if ($urgencyFilter === 'overdue') {
                $deadlinesQuery->whereDate('due_date', '<', $today);
            } elseif ($urgencyFilter === 'today') {
                $deadlinesQuery->whereDate('due_date', '=', $today);
            } elseif ($urgencyFilter === 'next7') {
                $deadlinesQuery->whereDate('due_date', '>', $today)
                    ->whereDate('due_date', '<=', $today->copy()->addDays(7));
            } elseif ($urgencyFilter === 'critical') {
                $deadlinesQuery->whereDate('due_date', '<=', $today->copy()->addDays(2));
            }
        }

        $deadlines = $deadlinesQuery->get()
            ->groupBy(function ($deadline) {
                return $deadline->due_date->format('Y-m-d');
            });

        $days = [];
        $cursor = $startDate->copy();
        while ($cursor->lte($endDate)) {
            $days[] = $cursor->copy();
            $cursor->addDay();
        }

        $clients = Client::orderBy('name')->get();
        $users = User::where('office_id', auth()->user()->office_id)
            ->orderBy('name')
            ->get();

        return view('deadlines.calendar', [
            'deadlines' => $deadlines,
            'days' => $days,
            'view' => $view,
            'referenceDate' => $referenceDate,
            'clients' => $clients,
            'users' => $users,
            'filters' => [
                'client_id' => $clientId,
                'type' => $typeFilter,
                'status' => $statusFilter,
                'user_id' => $responsibleId,
                'recurring' => $recurringFilter,
                'urgency' => $urgencyFilter,
            ],
        ]);
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();

        $users = User::where('office_id', auth()->user()->office_id)
            ->orderBy('name')
            ->get();

        return view('deadlines.create', compact('clients', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'type' => 'required',
            'due_date' => 'required|date',
            'user_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('office_id', auth()->user()->office_id),
            ],
            'files.*' => 'nullable|file|mimes:pdf,jpg,png|max:10240',
            'is_recurring' => 'boolean|nullable',
        ]);

        $deadline = Deadline::create($request->only('client_id', 'type', 'due_date', 'notes', 'is_recurring', 'user_id'));

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('deadlines', 'public');

                $deadline->attachments()->create([
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('deadlines.index')->with('success', 'Vencimento e anexos salvos!');
    }

    public function edit(Deadline $deadline)
    {
        $clients = Client::orderBy('name')->get();

        $users = User::where('office_id', auth()->user()->office_id)
            ->orderBy('name')
            ->get();

        return view('deadlines.edit', compact('deadline', 'clients', 'users'));
    }

    public function update(Request $request, Deadline $deadline)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'type' => 'required|string|max:255',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,done',
            'notes' => 'nullable|string',
            'is_recurring' => 'boolean|nullable',
            'user_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('office_id', auth()->user()->office_id),
            ],
            'files.*' => 'nullable|file|mimes:pdf,jpg,png|max:10240', // Adicione esta linha
        ]);

        $deadline->update($request->all());

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('deadlines', 'public');
                $deadline->attachments()->create([
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()
            ->route('deadlines.index')
            ->with('success', 'Vencimento atualizado');
    }

    public function destroy(Deadline $deadline)
    {
        $deadline->delete();

        return redirect()
            ->route('deadlines.index')
            ->with('success', 'Vencimento removido');
    }

    public function exportPdf()
    {
        // Buscamos apenas os pendentes, ordenados por data (respeitando o Global Scope do escritório)
        $deadlines = \App\Models\Deadline::with('client')
            ->where('status', 'pending')
            ->orderBy('due_date', 'asc')
            ->get();

        $office = auth()->user()->office;

        // Carregamos a view específica do PDF
        $pdf = Pdf::loadView('reports.deadlines_pdf', compact('deadlines', 'office'));

        // Retornamos o download com a data atual no nome
        return $pdf->download('vencify-urgencias-' . now()->format('d-m-Y') . '.pdf');
    }
}
