<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    use HasFactory;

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
