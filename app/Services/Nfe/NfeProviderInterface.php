<?php

namespace App\Services\Nfe;

use App\Models\Invoice;

interface NfeProviderInterface
{
    /**
     * Emite a NF-e e retorna dados básicos.
     * @return array{access_key: string, xml: string, protocol?: string}
     */
    public function issue(Invoice $invoice): array;
}
