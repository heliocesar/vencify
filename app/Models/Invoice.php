<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\Auditable;

class Invoice extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'client_id',
        'number',
        'series',
        'access_key',
        'status',
        'issued_at',
        'total_value',
        'xml_path',
        'pdf_path',
        'sent_at',
        'notes',
        'nfe_environment',
        'nfe_uf',
        'nfe_protocol',
        'nfe_last_error',
        'recipient_name',
        'recipient_document',
        'recipient_ie',
        'recipient_email',
        'recipient_phone',
        'recipient_address',
        'recipient_number',
        'recipient_neighborhood',
        'recipient_city',
        'recipient_city_code',
        'recipient_state',
        'recipient_zip',
        'freight_mode',
        'carrier_name',
        'carrier_document',
        'carrier_ie',
        'carrier_address',
        'carrier_city',
        'carrier_state',
        'carrier_plate',
        'carrier_plate_uf',
        'carrier_rntc',
        'volume_qty',
        'volume_species',
        'volume_brand',
        'volume_number',
        'volume_weight',
        'payments_json',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'sent_at' => 'datetime',
        'total_value' => 'decimal:2',
        'payments_json' => 'array',
        'volume_weight' => 'decimal:3',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
