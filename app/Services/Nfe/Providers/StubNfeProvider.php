<?php

namespace App\Services\Nfe\Providers;

use App\Models\Invoice;
use App\Services\Nfe\NfeProviderInterface;

class StubNfeProvider implements NfeProviderInterface
{
    public function issue(Invoice $invoice): array
    {
        $accessKey = $invoice->access_key ?: $this->generateAccessKey();
        $xml = $this->buildXml($invoice, $accessKey);

        return [
            'access_key' => $accessKey,
            'xml' => $xml,
            'protocol' => 'STUB-' . now()->format('YmdHis'),
        ];
    }

    private function generateAccessKey(): string
    {
        return '35' . now()->format('ymd') . random_int(100000000000000000, 999999999999999999);
    }

    private function buildXml(Invoice $invoice, string $accessKey): string
    {
        $client = $invoice->client;
        $issuedAt = $invoice->issued_at->format('Y-m-d');
        $total = number_format((float) $invoice->total_value, 2, '.', '');

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<NFe>
    <infNFe>
        <ide>
            <cUF>{$client->nfe_uf}</cUF>
            <natOp>Venda</natOp>
            <serie>{$invoice->series}</serie>
            <nNF>{$invoice->number}</nNF>
            <dhEmi>{$issuedAt}T00:00:00-03:00</dhEmi>
            <tpAmb>{$client->nfe_environment}</tpAmb>
        </ide>
        <emit>
            <xNome>{$client->name}</xNome>
            <CNPJ>{$client->document}</CNPJ>
        </emit>
        <dest>
            <xNome>{$client->name}</xNome>
            <CNPJ>{$client->document}</CNPJ>
        </dest>
        <total>
            <ICMSTot>
                <vNF>{$total}</vNF>
            </ICMSTot>
        </total>
        <infAdic>Chave: {$accessKey}</infAdic>
    </infNFe>
</NFe>
XML;
    }
}
