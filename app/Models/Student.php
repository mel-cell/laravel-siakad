<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'nis',
        'department',
        'class_group',
    ];
    
    public function user(): BelongsTo
    {   
        return $this->belongsTo(User::class);
    }
}
