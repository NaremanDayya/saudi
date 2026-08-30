<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone_number',
        'employee_id',
        'company_id',
        'start_time',
        'end_time',
        'date_of_birth',
        'contract_image',
        'national_id',
        'phone',
        'iban',
        'gender',
        'education_level',
        'start_date',
        'salary',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class)
            ->withPivot('selected_choice')
            ->withTimestamps();
    }
}
