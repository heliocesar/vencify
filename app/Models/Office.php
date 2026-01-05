<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    use HasFactory;

    // Adicione 'plan_type', 'expires_at', 'is_active' e 'last_payment_at' aqui
    protected $fillable = [
        'name',
        'currency',
        'email',
        'whatsapp',
        'plan_type',
        'expires_at',
        'is_active',
        'last_payment_at' // <-- Verifique se todos têm aspas e vírgulas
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
