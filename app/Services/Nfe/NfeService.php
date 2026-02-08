<?php

namespace App\Services\Nfe;

use App\Models\ClientCertificate;
use App\Models\Invoice;
use App\Services\Nfe\Providers\AcbrNfeProvider;
use App\Services\Nfe\Providers\StubNfeProvider;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class NfeService
{
    public function issue(Invoice $invoice): array
    {
        $client = $invoice->client;

        if (!$client->nfe_enabled) {
            return $this->fail($invoice, 'Emissão NF-e desativada para este cliente.');
        }

        if (!$client->nfe_uf || !$client->nfe_environment) {
            return $this->fail($invoice, 'Configuração NF-e incompleta (UF/ambiente).');
        }

        if (!$client->nfe_ie || !$client->nfe_crt) {
            return $this->fail($invoice, 'Configuração NF-e incompleta (IE/CRT do emitente).');
        }

        if (!$client->nfe_address || !$client->nfe_city || !$client->nfe_city_code || !$client->nfe_zip) {
            return $this->fail($invoice, 'Endereço do emitente incompleto.');
        }

        if ($invoice->items()->count() === 0) {
            return $this->fail($invoice, 'Informe ao menos um item para emissão.');
        }

        if (!$invoice->recipient_name || !$invoice->recipient_document) {
            return $this->fail($invoice, 'Destinatário incompleto (nome/CPF/CNPJ).');
        }

        $certificate = ClientCertificate::where('client_id', $client->id)
            ->whereDate('expires_at', '>=', now()->toDateString())
            ->orderByDesc('expires_at')
            ->first();

        if (!$certificate || !$certificate->file_path || !$certificate->password) {
            return $this->fail($invoice, 'Certificado A1 e senha são obrigatórios para emissão.');
        }

        if (!Storage::disk('public')->exists($certificate->file_path)) {
            return $this->fail($invoice, 'Arquivo do certificado não encontrado.');
        }

        try {
            $provider = $this->resolveProvider($client->nfe_provider);
            $result = $provider->issue($invoice);
        } catch (\Exception $e) {
            return $this->fail($invoice, 'Falha ao emitir NF-e: ' . $e->getMessage());
        }

        $xmlPath = 'invoices/' . $client->id . '/nf-' . $invoice->number . '.xml';
        Storage::disk('public')->put($xmlPath, $result['xml']);

        $pdfPath = null;
        if (!empty($result['pdf_base64'])) {
            $pdfPath = 'invoices/' . $client->id . '/nf-' . $invoice->number . '.pdf';
            Storage::disk('public')->put($pdfPath, base64_decode($result['pdf_base64']));
        } elseif (!empty($result['pdf_url'])) {
            $pdfResponse = Http::timeout(30)->get($result['pdf_url']);
            if ($pdfResponse->ok()) {
                $pdfPath = 'invoices/' . $client->id . '/nf-' . $invoice->number . '.pdf';
                Storage::disk('public')->put($pdfPath, $pdfResponse->body());
            }
        }

        $invoice->update([
            'access_key' => $result['access_key'] ?? $invoice->access_key,
            'xml_path' => $xmlPath,
            'status' => 'issued',
            'nfe_uf' => $client->nfe_uf,
            'nfe_environment' => $client->nfe_environment,
            'nfe_protocol' => $result['protocol'] ?? null,
            'nfe_last_error' => null,
            'pdf_path' => $pdfPath ?? $invoice->pdf_path,
        ]);

        return ['success' => true, 'message' => 'Emissão concluída.'];
    }

    private function resolveProvider(?string $providerName): NfeProviderInterface
    {
        if (!$providerName) {
            $providerName = config('nfe.default_provider');
        }

        if ($providerName === 'acbr') {
            return new AcbrNfeProvider();
        }

        if (!$providerName || $providerName === 'stub') {
            return new StubNfeProvider();
        }

        return new StubNfeProvider();
    }

    private function fail(Invoice $invoice, string $message): array
    {
        $invoice->update([
            'status' => 'error',
            'nfe_last_error' => $message,
        ]);

        return ['success' => false, 'message' => $message];
    }
}
