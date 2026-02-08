<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\Auditable;

class Client extends Model
{
    use Auditable;

    protected $casts = [
        'nfe_enabled' => 'boolean',
    ];

    protected $fillable = [
        'office_id',
        'name',
        'email',      // Novo
        'document',
        'whatsapp',
        'fee_value',  // Novo
        'due_day',    // Novo
        'is_active',  // Novo
        'notes',
        'nfe_uf',
        'nfe_environment',
        'nfe_provider',
        'nfe_series',
        'nfe_next_number',
        'nfe_enabled',
        'nfe_ie',
        'nfe_crt',
        'nfe_regime',
        'nfe_address',
        'nfe_number',
        'nfe_neighborhood',
        'nfe_city',
        'nfe_city_code',
        'nfe_zip',
        'nfe_phone',
    ];

    protected static function booted()
    {
        static::addGlobalScope('office', function ($builder) {
            if (auth()->check()) {
                $builder->where('office_id', auth()->user()->office_id);
            }
        });

        // Ao criar um novo cliente, injeta automaticamente o office_id do usuário logado
        static::creating(function ($client) {
            if (auth()->check()) {
                $client->office_id = auth()->user()->office_id;
            }
        });
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function deadlines()
    {
        return $this->hasMany(Deadline::class);
    }

    public function getFormattedDocumentAttribute()
    {
        $doc = $this->document;
        if (!$doc) return '-';

        if (strlen($doc) === 11) {
            return preg_replace("/(\d{3})(\d{3})(\d{3})(\d{2})/", "$1.$2.$3-$4", $doc);
        }

        if (strlen($doc) === 14) {
            return preg_replace("/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/", "$1.$2.$3/$4-$5", $doc);
        }

        return $doc;
    }

    // app/Models/Client.php
    public function documents()
    {
        return $this->hasMany(ClientDocument::class);
    }

    // app/Models/Client.php
    public function certificates()
    {
        return $this->hasMany(ClientCertificate::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
