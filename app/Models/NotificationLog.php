<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\Auditable;

class NotificationLog extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'deadline_id',
        'channel',
        'sent_at',
    ];
    

    public function deadline()
    {
        return $this->belongsTo(Deadline::class);
    }
}
