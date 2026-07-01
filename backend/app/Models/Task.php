<?php

namespace App\Models;

use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'priority',
        'category',
        'deadline',
        'completed',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date:Y-m-d',
            'completed' => 'boolean',
            'priority' => 'integer',
        ];
    }
}
