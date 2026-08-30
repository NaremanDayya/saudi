<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'choices',
    ];

    protected $casts = [
        'choices' => 'array',
    ];

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_tasks')
            ->withPivot('selected_choice')
            ->withTimestamps();
    }
}
