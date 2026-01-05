<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeadlineAttachment extends Model
{
    use HasFactory;

    protected $fillable = ['deadline_id', 'file_path', 'original_name'];
}
