<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'statement',
        'is_completed',
        'task_date',
        'sort_order',
        'user_id',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'task_date' => 'date',
    ];
}
