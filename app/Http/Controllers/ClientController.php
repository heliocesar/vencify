<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Mail\SendClientDocuments;
use App\Models\ClientCertificate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::with('office')
            ->orderBy('name')
            ->paginate(10);

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'nullable|email',
            'document'  => 'nullable|string',
            'whatsapp'  => 'nullable|string',
            'fee_value' => 'nullable|numeric',
            'due_day'   => 'nullable|integer|min:1|max:31',
            'is_active' => 'required|boolean',
            'notes'     => 'nullable|string',
            'nfe_uf' => 'nullable|string|size:2',
            'nfe_environment' => 'nullable|in:homologacao,producao',
            'nfe_provider' => 'nullable|string|max:80',
            'nfe_series' => 'nullable|string|max:10',
            'nfe_next_number' => 'nullable|integer|min:1',
            'nfe_enabled' => 'nullable|boolean',
            'nfe_ie' => 'nullable|string|max:20',
            'nfe_crt' => 'nullable|string|max:3',
            'nfe_regime' => 'nullable|string|max:60',
            'nfe_address' => 'nullable|string|max:255',
            'nfe_number' => 'nullable|string|max:20',
            'nfe_neighborhood' => 'nullable|string|max:255',
            'nfe_city' => 'nullable|string|max:255',
            'nfe_city_code' => 'nullable|string|max:20',
            'nfe_zip' => 'nullable|string|max:10',
            'nfe_phone' => 'nullable|string|max:20',
        ]);

        // Limpeza das máscaras e preparação dos dados
        $validatedData['office_id'] = auth()->user()->office_id;
        $validatedData['document']  = $request->document ? preg_replace('/[^0-9]/', '', $request->document) : null;
        $validatedData['whatsapp']  = $request->whatsapp ? preg_replace('/\D/', '', $request->whatsapp) : null;
        $validatedData['nfe_uf'] = $request->nfe_uf ? strtoupper($request->nfe_uf) : null;
        $validatedData['nfe_enabled'] = (bool) $request->input('nfe_enabled', false);

        Client::create($validatedData);

        return redirect()->route('clients.index')->with('success', 'Cliente cadastrado com sucesso');
    }

    public function edit(Client $client)
    {
        // Carrega os documentos vinculados ao cliente
        $client->load('documents');
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validatedData = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'nullable|email',
            'document'  => 'nullable|string',
            'whatsapp'  => 'nullable|string',
            'fee_value' => 'nullable|numeric',
            'due_day'   => 'nullable|integer|min:1|max:31',
            'is_active' => 'required|boolean',
            'notes'     => 'nullable|string',
            'nfe_uf' => 'nullable|string|size:2',
            'nfe_environment' => 'nullable|in:homologacao,producao',
            'nfe_provider' => 'nullable|string|max:80',
            'nfe_series' => 'nullable|string|max:10',
            'nfe_next_number' => 'nullable|integer|min:1',
            'nfe_enabled' => 'nullable|boolean',
            'nfe_ie' => 'nullable|string|max:20',
            'nfe_crt' => 'nullable|string|max:3',
            'nfe_regime' => 'nullable|string|max:60',
            'nfe_address' => 'nullable|string|max:255',
            'nfe_number' => 'nullable|string|max:20',
            'nfe_neighborhood' => 'nullable|string|max:255',
            'nfe_city' => 'nullable|string|max:255',
            'nfe_city_code' => 'nullable|string|max:20',
            'nfe_zip' => 'nullable|string|max:10',
            'nfe_phone' => 'nullable|string|max:20',
        ]);

        // Limpeza das máscaras antes do update
        $validatedData['document'] = $request->document ? preg_replace('/[^0-9]/', '', $request->document) : null;
        $validatedData['whatsapp'] = $request->whatsapp ? preg_replace('/\D/', '', $request->whatsapp) : null;
        $validatedData['nfe_uf'] = $request->nfe_uf ? strtoupper($request->nfe_uf) : null;
        $validatedData['nfe_enabled'] = (bool) $request->input('nfe_enabled', false);

        $client->update($validatedData);

        return redirect()->route('clients.index')->with('success', 'Cliente atualizado com sucesso');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', 'Cliente removido');
    }

    public function storeDocument(Request $request, Client $client)
    {
        $request->validate([
            'doc_name' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,jpg,png|max:15360',
        ]);

        // Organiza por pasta de cliente para não virar bagunça no servidor
        $path = $request->file('file')->store('client_docs/' . $client->id, 'public');

        $client->documents()->create([
            'name' => $request->doc_name,
            'file_path' => $path,
        ]);

        return back()->with('success', 'Documento arquivado com sucesso!');
    }

    public function sendDocuments(Client $client)
    {
        $emailDestino = $client->email;

        if (!$emailDestino) {
            return back()->with('error', 'O cliente não possui e-mail cadastrado.');
        }

        if ($client->documents->isEmpty()) {
            return back()->with('error', 'Este cliente não possui documentos para enviar.');
        }

        try {
            // Envia para o cliente com cópia oculta para o escritório (opcional)
            Mail::to($emailDestino)->send(new SendClientDocuments($client));

            return back()->with('success', "O envio para {$emailDestino} foi agendado!");
        } catch (\Exception $e) {
            \Log::error("Falha SMTP: " . $e->getMessage());
            return back()->with('error', 'Erro técnico ao disparar e-mail.');
        }
    }

    public function storeCertificate(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:A1,A3',
            'expires_at' => 'required|date',
            'password' => 'nullable|string',
            'certificate_file' => 'nullable|file|max:5120', // Max 5MB
        ]);

        if ($request->hasFile('certificate_file')) {
            // Salva na pasta privada do cliente
            $path = $request->file('certificate_file')->store('certificates/' . $client->id, 'public');
            $validated['file_path'] = $path;
        }

        $client->certificates()->create($validated);

        return back()->with('success', 'Certificado adicionado com sucesso!');
    }

    public function destroyCertificate(ClientCertificate $certificate)
    {
        // Opcional: deletar o arquivo do storage antes de remover do banco
        if ($certificate->file_path) {
            Storage::disk('public')->delete($certificate->file_path);
        }

        $certificate->delete();
        return back()->with('success', 'Certificado removido!');
    }
}
