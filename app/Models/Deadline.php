<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use App\Models\Traits\Auditable;

class Deadline extends Model
{
    use HasFactory, Auditable;

    protected $fillable = ['client_id', 'type', 'due_date', 'status', 'notes', 'file_path', 'is_recurring', 'user_id'];
    protected $casts = [
        'due_date' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function responsible()
    {
        return $this->belongsTo(User::class, 'user_id');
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
