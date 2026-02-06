<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\Auditable;

class Office extends Model
{
    use HasFactory, Auditable;

    // Adicione 'plan_type', 'expires_at', 'is_active' e 'last_payment_at' aqui
    protected $fillable = [
        'name',
        'currency',
        'email',
        'whatsapp',
        'plan_type',
        'plan_price',
        'expires_at',
        'is_active',
        'last_payment_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_payment_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
