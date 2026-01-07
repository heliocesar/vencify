<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class OfficeController extends Controller
{
    public function index()
    {
        // Usamos withoutGlobalScopes para ignorar o filtro de office_id
        // e conseguir contar os clientes de cada escritório corretamente
        $offices = Office::withCount(['clients' => function ($query) {
            $query->withoutGlobalScopes();
        }])->get();

        return view('offices.index', compact('offices'));
    }

    public function create()
    {
        return view('offices.create');
    }

    // app/Http/Controllers/OfficeController.php

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:offices,email',
            'whatsapp' => 'nullable|string',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        DB::transaction(function () use ($request) {
            // IMPLEMENTAÇÃO AQUI:
            $office = Office::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'whatsapp'  => preg_replace('/\D/', '', $request->whatsapp),
                'plan_type' => 'trial',              // Define que começa como teste
                'plan_price' => 0.00,
                'expires_at' => now()->addDays(60),  // Define os 2 meses de validade
                'is_active' => true                  // Garante que o acesso está liberado
            ]);

            User::create([
                'name' => $request->admin_name,
                'email' => $request->admin_email,
                'password' => Hash::make($request->password),
                'office_id' => $office->id,
                'role' => 'admin',
            ]);
        });

        return redirect()->route('offices.index')->with('success', 'Escritório criado com 60 dias de trial!');
    }

    // app/Http/Controllers/OfficeController.php

    public function edit(Office $office)
    {
        // Apenas Super Admin acessa via middleware definido na rota
        return view('offices.edit', compact('office'));
    }

    // app/Http/Controllers/OfficeController.php

    public function update(Request $request, Office $office)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'plan_type' => 'required|in:trial,mensal,semestral,anual',
            'is_active' => 'required|boolean',
            'plan_price' => 'required|numeric|min:0',
        ]);

        // Pegamos todos os dados validados
        $data = $request->only(['name', 'email', 'whatsapp', 'plan_type', 'is_active', 'plan_price']);

        // Lógica de Renovação que você já criou
        if ($request->has('renew')) {
            $days = match ($request->plan_type) {
                'trial'    => 60,
                'mensal'   => 30,
                'semestral' => 180,
                'anual'    => 365,
            };

            $startPoint = $office->expires_at && $office->expires_at->isFuture()
                ? $office->expires_at
                : now();

            $data['expires_at'] = $startPoint->addDays($days);
            $data['last_payment_at'] = now();
        }

        // Agora o update irá funcionar porque os campos estão no $fillable do Model
        $office->update($data);

        return redirect()->route('offices.index')->with('success', 'Escritório atualizado com sucesso!');
    }
}
