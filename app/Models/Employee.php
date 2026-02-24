<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'employee_code',
        'full_name',
        'birthday',
        'email',
        'phone',
        'role',
        'status',
        'start_date',
        'basic_salary',
        'bank_name',
        'bank_account',
    ];

    protected $casts = [
        'status' => 'boolean',
        'start_date' => 'date',
        'birthday' => 'date',
    ];

    public function salaries()
    {
        return $this->hasMany(Salary::class);
    }
}
