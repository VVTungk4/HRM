<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Salary;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        $workingEmployees = Employee::where('status', true)->count();
        $resignedEmployees = Employee::where('status', false)->count();

        $month = now()->month;
        $year  = now()->year;

        $salaries = Salary::where('month', $month)
            ->where('year', $year);

        $totalSalary = $salaries->sum('net_salary');
        $paidCount   = (clone $salaries)->where('paid_status', true)->count();
        $unpaidCount = (clone $salaries)->where('paid_status', false)->count();

        return view('dashboard', compact(
            'totalEmployees',
            'workingEmployees',
            'resignedEmployees',
            'totalSalary',
            'paidCount',
            'unpaidCount',
            'month',
            'year'
        ));
    }
}
