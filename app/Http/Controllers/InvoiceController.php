<?php

namespace App\Http\Controllers;

use App\Mail\SendInvoiceToClient;
use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Services\Nfe\NfeService;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('client')
            ->whereHas('client', function ($query) {
                $query->where('office_id', auth()->user()->office_id);
            })
            ->orderByDesc('issued_at')
            ->paginate(10);

        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();

        return view('invoices.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'number' => ['required', 'string', 'max:30'],
            'series' => ['nullable', 'string', 'max:10'],
            'access_key' => ['nullable', 'string', 'max:60'],
            'issued_at' => ['required', 'date'],
            'total_value' => ['nullable', 'numeric', 'min:0'],
            'xml_file' => ['nullable', 'file', 'mimes:xml', 'max:5120'],
            'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:15360'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'issue_automatic' => ['nullable', 'boolean'],
            'recipient_name' => ['nullable', 'string', 'max:255'],
            'recipient_document' => ['nullable', 'string', 'max:20'],
            'recipient_ie' => ['nullable', 'string', 'max:20'],
            'recipient_email' => ['nullable', 'email', 'max:255'],
            'recipient_phone' => ['nullable', 'string', 'max:20'],
            'recipient_address' => ['nullable', 'string', 'max:255'],
            'recipient_number' => ['nullable', 'string', 'max:20'],
            'recipient_neighborhood' => ['nullable', 'string', 'max:100'],
            'recipient_city' => ['nullable', 'string', 'max:100'],
            'recipient_city_code' => ['nullable', 'string', 'max:20'],
            'recipient_state' => ['nullable', 'string', 'size:2'],
            'recipient_zip' => ['nullable', 'string', 'max:10'],
            'freight_mode' => ['nullable', 'string', 'max:2'],
            'carrier_name' => ['nullable', 'string', 'max:255'],
            'carrier_document' => ['nullable', 'string', 'max:20'],
            'carrier_ie' => ['nullable', 'string', 'max:20'],
            'carrier_address' => ['nullable', 'string', 'max:255'],
            'carrier_city' => ['nullable', 'string', 'max:255'],
            'carrier_state' => ['nullable', 'string', 'size:2'],
            'carrier_plate' => ['nullable', 'string', 'max:10'],
            'carrier_plate_uf' => ['nullable', 'string', 'size:2'],
            'carrier_rntc' => ['nullable', 'string', 'max:20'],
            'volume_qty' => ['nullable', 'integer', 'min:1'],
            'volume_species' => ['nullable', 'string', 'max:20'],
            'volume_brand' => ['nullable', 'string', 'max:30'],
            'volume_number' => ['nullable', 'string', 'max:30'],
            'volume_weight' => ['nullable', 'numeric', 'min:0'],
            'payments' => ['nullable', 'array'],
            'payments.*.method' => ['required_with:payments', 'string', 'max:2'],
            'payments.*.value' => ['required_with:payments', 'numeric', 'min:0.01'],
            'payments.*.detail' => ['nullable', 'string', 'max:60'],
            'items' => ['nullable', 'array'],
            'items.*.description' => ['required_with:items', 'string', 'max:255'],
            'items.*.ncm' => ['nullable', 'string', 'max:8'],
            'items.*.cfop' => ['nullable', 'string', 'max:4'],
            'items.*.cst' => ['nullable', 'string', 'max:3'],
            'items.*.ucom' => ['nullable', 'string', 'max:6'],
            'items.*.quantity' => ['required_with:items', 'numeric', 'min:0.0001'],
            'items.*.unit_value' => ['required_with:items', 'numeric', 'min:0'],
            'items.*.total_value' => ['required_with:items', 'numeric', 'min:0'],
            'items.*.vbc' => ['nullable', 'numeric', 'min:0'],
            'items.*.picms' => ['nullable', 'numeric', 'min:0'],
            'items.*.vicms' => ['nullable', 'numeric', 'min:0'],
            'items.*.ppis' => ['nullable', 'numeric', 'min:0'],
            'items.*.vpis' => ['nullable', 'numeric', 'min:0'],
            'items.*.pcofins' => ['nullable', 'numeric', 'min:0'],
            'items.*.vcofins' => ['nullable', 'numeric', 'min:0'],
        ]);

        $client = Client::findOrFail($validated['client_id']);
        if ($client->office_id !== auth()->user()->office_id) {
            abort(403);
        }

        $issueAutomatic = (bool) $request->input('issue_automatic', false);
        if (!$issueAutomatic && !$request->hasFile('xml_file')) {
            return back()->withErrors(['xml_file' => 'Envie o XML ou marque emissão automática.'])->withInput();
        }

        $xmlPath = null;
        if ($request->hasFile('xml_file')) {
            $xmlPath = $request->file('xml_file')->store('invoices/' . $client->id, 'public');
        }
        $pdfPath = null;
        if ($request->hasFile('pdf_file')) {
            $pdfPath = $request->file('pdf_file')->store('invoices/' . $client->id, 'public');
        }

        $invoice = new Invoice();
        $invoice->fill([
            'client_id' => $client->id,
            'number' => $validated['number'],
            'series' => $validated['series'] ?? null,
            'access_key' => $validated['access_key'] ?? null,
            'issued_at' => $validated['issued_at'],
            'total_value' => $validated['total_value'] ?? null,
            'xml_path' => $xmlPath,
            'pdf_path' => $pdfPath,
            'notes' => $validated['notes'] ?? null,
            'recipient_name' => $validated['recipient_name'] ?? null,
            'recipient_document' => $validated['recipient_document'] ?? null,
            'recipient_ie' => $validated['recipient_ie'] ?? null,
            'recipient_email' => $validated['recipient_email'] ?? null,
            'recipient_phone' => $validated['recipient_phone'] ?? null,
            'recipient_address' => $validated['recipient_address'] ?? null,
            'recipient_number' => $validated['recipient_number'] ?? null,
            'recipient_neighborhood' => $validated['recipient_neighborhood'] ?? null,
            'recipient_city' => $validated['recipient_city'] ?? null,
            'recipient_city_code' => $validated['recipient_city_code'] ?? null,
            'recipient_state' => $validated['recipient_state'] ? strtoupper($validated['recipient_state']) : null,
            'recipient_zip' => $validated['recipient_zip'] ?? null,
            'freight_mode' => $validated['freight_mode'] ?? null,
            'carrier_name' => $validated['carrier_name'] ?? null,
            'carrier_document' => $validated['carrier_document'] ?? null,
            'carrier_ie' => $validated['carrier_ie'] ?? null,
            'carrier_address' => $validated['carrier_address'] ?? null,
            'carrier_city' => $validated['carrier_city'] ?? null,
            'carrier_state' => $validated['carrier_state'] ? strtoupper($validated['carrier_state']) : null,
            'carrier_plate' => $validated['carrier_plate'] ?? null,
            'carrier_plate_uf' => $validated['carrier_plate_uf'] ? strtoupper($validated['carrier_plate_uf']) : null,
            'carrier_rntc' => $validated['carrier_rntc'] ?? null,
            'volume_qty' => $validated['volume_qty'] ?? null,
            'volume_species' => $validated['volume_species'] ?? null,
            'volume_brand' => $validated['volume_brand'] ?? null,
            'volume_number' => $validated['volume_number'] ?? null,
            'volume_weight' => $validated['volume_weight'] ?? null,
            'payments_json' => !empty($validated['payments']) ? $validated['payments'] : null,
        ]);
        $invoice->save();

        if (!empty($validated['items'])) {
            $items = [];
            foreach ($validated['items'] as $item) {
                $items[] = [
                    'description' => $item['description'],
                    'ncm' => $item['ncm'] ?? null,
                    'cfop' => $item['cfop'] ?? null,
                    'cst' => $item['cst'] ?? null,
                    'ucom' => $item['ucom'] ?? 'UN',
                    'quantity' => $item['quantity'],
                    'unit_value' => $item['unit_value'],
                    'total_value' => $item['total_value'],
                    'vbc' => $item['vbc'] ?? null,
                    'picms' => $item['picms'] ?? null,
                    'vicms' => $item['vicms'] ?? null,
                    'ppis' => $item['ppis'] ?? null,
                    'vpis' => $item['vpis'] ?? null,
                    'pcofins' => $item['pcofins'] ?? null,
                    'vcofins' => $item['vcofins'] ?? null,
                ];
            }
            $invoice->items()->createMany($items);
        }

        if (!$invoice->total_value && $invoice->items->isNotEmpty()) {
            $invoice->update(['total_value' => $invoice->items->sum('total_value')]);
        }

        if ($issueAutomatic) {
            $service = app(NfeService::class);
            $result = $service->issue($invoice);
            if (!$result['success']) {
                return redirect()
                    ->route('invoices.index')
                    ->with('error', $result['message']);
            }
        }

        return redirect()
            ->route('invoices.index')
            ->with('success', 'Nota fiscal cadastrada com sucesso.');
    }

    public function download(Invoice $invoice, string $type)
    {
        $this->ensureOfficeAccess($invoice);

        $path = $type === 'pdf' ? $invoice->pdf_path : $invoice->xml_path;

        if (!$path || !Storage::disk('public')->exists($path)) {
            return back()->with('error', 'Arquivo não encontrado.');
        }

        $extension = $type === 'pdf' ? 'pdf' : 'xml';
        $filename = 'nota-' . $invoice->number . '.' . $extension;

        return Storage::disk('public')->download($path, $filename);
    }

    public function sendEmail(Invoice $invoice)
    {
        $this->ensureOfficeAccess($invoice);

        $emailDestino = $invoice->client->email;
        if (!$emailDestino) {
            return back()->with('error', 'O cliente não possui e-mail cadastrado.');
        }

        if (!$invoice->xml_path || !Storage::disk('public')->exists($invoice->xml_path)) {
            return back()->with('error', 'XML não encontrado para esta nota.');
        }

        try {
            Mail::to($emailDestino)->send(new SendInvoiceToClient($invoice));
            $invoice->update(['sent_at' => now()]);

            return back()->with('success', "Nota enviada para {$emailDestino}.");
        } catch (\Exception $e) {
            \Log::error('Falha ao enviar nota: ' . $e->getMessage());
            return back()->with('error', 'Erro técnico ao disparar e-mail.');
        }
    }

    private function ensureOfficeAccess(Invoice $invoice)
    {
        if ($invoice->client->office_id !== auth()->user()->office_id) {
            abort(403);
        }
    }

    public function issue(Invoice $invoice)
    {
        $this->ensureOfficeAccess($invoice);

        $service = app(NfeService::class);
        $result = $service->issue($invoice);

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', 'Emissão automática realizada com sucesso.');
    }
}
