<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Deadline extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'type', 'due_date', 'status', 'notes', 'file_path', 'is_recurring'];
    protected $casts = [
        'due_date' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function logs()
    {
        return $this->hasMany(NotificationLog::class);
    }

    public function attachments()
    {
        return $this->hasMany(DeadlineAttachment::class);
    }
}
