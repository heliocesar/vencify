<?php

namespace App\Services\Nfe\Providers;

use App\Models\Invoice;
use App\Services\Nfe\NfeProviderInterface;
use Illuminate\Support\Facades\Http;

class AcbrNfeProvider implements NfeProviderInterface
{
    public function issue(Invoice $invoice): array
    {
        $payload = $this->buildPayload($invoice);
        $payload = $this->wrapPayload($payload);
        $endpoint = config('nfe.acbr.issue_endpoint');
        $url = $this->resolveUrl($endpoint);

        $request = Http::timeout(30)->withHeaders(config('nfe.acbr.headers', []));
        if (config('nfe.acbr.token')) {
            $request = $request->withToken(config('nfe.acbr.token'));
        }

        $response = $request->post($url, $payload);
        if (!$response->ok()) {
            throw new \RuntimeException('Resposta inválida do ACBr: ' . $response->body());
        }

        $data = $response->json();
        if (!is_array($data)) {
            throw new \RuntimeException('Resposta inesperada do ACBr.');
        }

        if (!empty($data['error'])) {
            throw new \RuntimeException($data['error']);
        }

        return [
            'access_key' => $data['access_key'] ?? null,
            'xml' => $data['xml'] ?? '',
            'protocol' => $data['protocol'] ?? null,
            'pdf_base64' => $data['pdf_base64'] ?? $data['pdf'] ?? null,
            'pdf_url' => $data['pdf_url'] ?? null,
        ];
    }

    private function buildPayload(Invoice $invoice): array
    {
        $client = $invoice->client;

        $items = $invoice->items->map(function ($item, $index) {
            return [
                'nItem' => $index + 1,
                'prod' => [
                    'xProd' => $item->description,
                    'NCM' => $item->ncm,
                    'CFOP' => $item->cfop,
                    'uCom' => $item->ucom,
                    'qCom' => (float) $item->quantity,
                    'vUnCom' => (float) $item->unit_value,
                    'vProd' => (float) $item->total_value,
                ],
                'imposto' => [
                    'ICMS' => [
                        'CST' => $item->cst,
                        'vBC' => $item->vbc ?? $item->total_value,
                        'pICMS' => $item->picms ?? 0,
                        'vICMS' => $item->vicms ?? 0,
                    ],
                    'PIS' => [
                        'pPIS' => $item->ppis ?? 0,
                        'vPIS' => $item->vpis ?? 0,
                    ],
                    'COFINS' => [
                        'pCOFINS' => $item->pcofins ?? 0,
                        'vCOFINS' => $item->vcofins ?? 0,
                    ],
                ],
            ];
        })->values()->toArray();

        $totalValue = $invoice->total_value ?? $invoice->items->sum('total_value');

        $emitDocument = $this->onlyDigits($client->document);
        $destDocument = $this->onlyDigits($invoice->recipient_document);
        $carrierDocument = $this->onlyDigits($invoice->carrier_document);

        return [
            'ide' => [
                'cUF' => $this->mapUfToCode($client->nfe_uf),
                'tpAmb' => $client->nfe_environment === 'producao' ? 1 : 2,
                'serie' => $invoice->series,
                'nNF' => $invoice->number,
                'dhEmi' => $invoice->issued_at->format('Y-m-d\TH:i:sP'),
            ],
            'emit' => [
                'xNome' => $client->name,
                'CNPJ' => strlen($emitDocument) === 14 ? $emitDocument : null,
                'CPF' => strlen($emitDocument) === 11 ? $emitDocument : null,
                'IE' => $client->nfe_ie,
                'CRT' => $client->nfe_crt,
                'UF' => $client->nfe_uf,
                'enderEmit' => [
                    'xLgr' => $client->nfe_address,
                    'nro' => $client->nfe_number,
                    'xBairro' => $client->nfe_neighborhood,
                    'xMun' => $client->nfe_city,
                    'cMun' => $client->nfe_city_code,
                    'UF' => $client->nfe_uf,
                    'CEP' => $client->nfe_zip,
                    'fone' => $client->nfe_phone,
                ],
            ],
            'dest' => [
                'xNome' => $invoice->recipient_name,
                'CNPJ' => strlen($destDocument) === 14 ? $destDocument : null,
                'CPF' => strlen($destDocument) === 11 ? $destDocument : null,
                'IE' => $invoice->recipient_ie,
                'email' => $invoice->recipient_email,
                'fone' => $invoice->recipient_phone,
                'enderDest' => [
                    'xLgr' => $invoice->recipient_address,
                    'nro' => $invoice->recipient_number,
                    'xBairro' => $invoice->recipient_neighborhood,
                    'xMun' => $invoice->recipient_city,
                    'cMun' => $invoice->recipient_city_code,
                    'UF' => $invoice->recipient_state,
                    'CEP' => $invoice->recipient_zip,
                ],
            ],
            'det' => $items,
            'total' => [
                'ICMSTot' => [
                    'vNF' => (float) $totalValue,
                ],
            ],
            'transp' => [
                'modFrete' => $invoice->freight_mode,
                'transporta' => [
                    'xNome' => $invoice->carrier_name,
                    'CNPJ' => strlen($carrierDocument) === 14 ? $carrierDocument : null,
                    'CPF' => strlen($carrierDocument) === 11 ? $carrierDocument : null,
                    'IE' => $invoice->carrier_ie,
                    'xEnder' => $invoice->carrier_address,
                    'xMun' => $invoice->carrier_city,
                    'UF' => $invoice->carrier_state,
                ],
                'veicTransp' => [
                    'placa' => $invoice->carrier_plate,
                    'UF' => $invoice->carrier_plate_uf,
                    'RNTC' => $invoice->carrier_rntc,
                ],
                'vol' => [
                    'qVol' => $invoice->volume_qty,
                    'esp' => $invoice->volume_species,
                    'marca' => $invoice->volume_brand,
                    'nVol' => $invoice->volume_number,
                    'pesoB' => $invoice->volume_weight,
                ],
            ],
            'pag' => [
                'detPag' => $this->buildPayments($invoice),
            ],
        ];
    }

    private function mapUfToCode(?string $uf): ?int
    {
        $map = [
            'RO' => 11, 'AC' => 12, 'AM' => 13, 'RR' => 14, 'PA' => 15, 'AP' => 16, 'TO' => 17,
            'MA' => 21, 'PI' => 22, 'CE' => 23, 'RN' => 24, 'PB' => 25, 'PE' => 26, 'AL' => 27,
            'SE' => 28, 'BA' => 29, 'MG' => 31, 'ES' => 32, 'RJ' => 33, 'SP' => 35, 'PR' => 41,
            'SC' => 42, 'RS' => 43, 'MS' => 50, 'MT' => 51, 'GO' => 52, 'DF' => 53,
        ];
        $uf = $uf ? strtoupper($uf) : null;
        return $uf && isset($map[$uf]) ? $map[$uf] : null;
    }

    private function onlyDigits(?string $value): string
    {
        return preg_replace('/\D/', '', (string) $value);
    }

    private function resolveUrl(string $endpoint): string
    {
        if (str_starts_with($endpoint, 'http://') || str_starts_with($endpoint, 'https://')) {
            return $endpoint;
        }
        $baseUrl = rtrim(config('nfe.acbr.base_url'), '/');
        return $baseUrl . $endpoint;
    }

    private function wrapPayload(array $payload): array
    {
        $wrapper = config('nfe.acbr.payload_wrapper');
        if (!$wrapper) {
            return $payload;
        }

        return [
            $wrapper => $payload,
        ];
    }

    private function buildPayments(Invoice $invoice): array
    {
        $payments = $invoice->payments_json ?? [];
        $totalValue = $invoice->total_value ?? $invoice->items->sum('total_value');

        if (empty($payments)) {
            return [[
                'tPag' => '90',
                'vPag' => (float) $totalValue,
            ]];
        }

        return collect($payments)->map(function ($payment) {
            return [
                'tPag' => $payment['method'] ?? '90',
                'vPag' => (float) ($payment['value'] ?? 0),
                'xPag' => $payment['detail'] ?? null,
            ];
        })->values()->toArray();
    }
}
