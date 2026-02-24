<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $fillable = [
        'employee_id',
        'month',
        'year',
        'working_days',
        'basic_salary',
        'bonus',
        'deduction',
        'net_salary',
        'paid_status',
    ];

    protected $casts = [
        'paid_status' => 'boolean',
    ];


    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
