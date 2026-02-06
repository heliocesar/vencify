<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\Traits\Auditable;

class ClientCertificate extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'client_id',
        'name',
        'type',
        'expires_at',
        'password',
        'file_path',
        'last_alert_viewed_at'
    ];

    // Cast para garantir que o campo seja tratado como data
    protected $casts = [
        'expires_at' => 'date',
        'last_alert_viewed_at' => 'datetime', // Use datetime para salvar data e hora
    ];

    /**
     * Relação com o Cliente
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Acessório para verificar se está vencido
     */
    public function getIsExpiredAttribute()
    {
        return $this->expires_at->isPast();
    }

    /**
     * Acessório para contar quantos dias faltam para vencer
     */
    public function getDaysUntilExpirationAttribute()
    {
        if ($this->is_expired) return 0;

        return now()->diffInDays($this->expires_at);
    }

    /**
     * Define a cor do status baseado na urgência
     */
    public function getStatusColorAttribute()
    {
        $days = $this->days_until_expiration;

        if ($this->is_expired) return 'red';
        if ($days <= 15) return 'orange';
        if ($days <= 45) return 'yellow';

        return 'green';
    }
}
