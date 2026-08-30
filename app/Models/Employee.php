<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone_number',
        'employee_id',
        'company_id',
    ];

    protected $with = ['company'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'employee_tasks')
            ->withPivot('selected_choice')
            ->withTimestamps();
    }

    public function workTimes()
    {
        return $this->hasMany(WorkTime::class);
    }
}
