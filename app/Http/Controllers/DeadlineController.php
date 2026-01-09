<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deadline;
use App\Models\Client;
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


    public function create()
    {
        $clients = Client::orderBy('name')->get();

        return view('deadlines.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'type' => 'required',
            'due_date' => 'required|date',
            'files.*' => 'nullable|file|mimes:pdf,jpg,png|max:10240',
            'is_recurring' => 'boolean|nullable',
        ]);

        $deadline = Deadline::create($request->only('client_id', 'type', 'due_date', 'notes'));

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

        return view('deadlines.edit', compact('deadline', 'clients'));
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
