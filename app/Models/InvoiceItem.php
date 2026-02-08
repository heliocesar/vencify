<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\Auditable;

class InvoiceItem extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'invoice_id',
        'description',
        'ncm',
        'cfop',
        'cst',
        'ucom',
        'quantity',
        'unit_value',
        'total_value',
        'vbc',
        'picms',
        'vicms',
        'ppis',
        'vpis',
        'pcofins',
        'vcofins',
    ];

    protected $casts = [
        'quantity' => 'decimal:4',
        'unit_value' => 'decimal:4',
        'total_value' => 'decimal:2',
        'vbc' => 'decimal:2',
        'picms' => 'decimal:4',
        'vicms' => 'decimal:2',
        'ppis' => 'decimal:4',
        'vpis' => 'decimal:2',
        'pcofins' => 'decimal:4',
        'vcofins' => 'decimal:2',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
