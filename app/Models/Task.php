<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Task extends Model
{
    protected $fillable = [
        'title',
        'status',
        'details',
        'deadline'
    ];

    // returns the User instance this task belongs to 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
