<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = ['title','priority','due_date','is_done'];
    protected $casts = [
        'due_date' => 'date',
        'is_done' => 'boolean',
    ];
}
