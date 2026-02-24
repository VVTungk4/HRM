<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use App\Models\Employee;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year ?? now()->year;

        $salaries = Salary::with('employee')
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        return view('salaries.index', compact('salaries', 'month', 'year'));
    }

    public function create()
    {
        $month = now()->month;
        $year  = now()->year;

        // Chỉ cho thêm lương THÁNG HIỆN TẠI
        $employees = Employee::whereDoesntHave('salaries', function ($q) use ($month, $year) {
            $q->where('month', $month)
                ->where('year', $year);
        })->get();

        return view('salaries.create', compact('employees', 'month', 'year'));
    }




    public function store(Request $request)
    {
        $request->validate([
            'employee_id'  => 'required',
            'month'        => 'required',
            'year'         => 'required',
            'working_days' => 'required|numeric|min:0|max:26',
            'bonus'        => 'nullable|numeric|min:0',
        ]);

        $employee = Employee::findOrFail($request->employee_id);

        $basic = $employee->basic_salary;
        $deduction = $basic - ($basic / 26 * $request->working_days);
        $bonus = $request->bonus ?? 0;
        $net = $basic - $deduction + $bonus;

        Salary::create([
            'employee_id'  => $employee->id,
            'month'        => $request->month,
            'year'         => $request->year,
            'working_days' => $request->working_days,
            'basic_salary' => $basic,
            'bonus'        => $bonus,
            'deduction'    => $deduction,
            'net_salary'   => $net,
            'paid_status' => $request->paid_status ?? 0,

        ]);

        return redirect()->route('salaries.index', [
            'month' => $request->month,
            'year'  => $request->year
        ]);
    }

    public function edit(Salary $salary)
    {
        return view('salaries.edit', compact('salary'));
    }

    public function update(Request $request, $id)
    {
        $salary = Salary::findOrFail($id);

        $request->validate([
            'working_days' => 'required|numeric|min:0|max:26',
            'bonus'        => 'nullable|numeric|min:0',
            'paid_status'  => 'required|boolean',
        ]);

        $basicSalary = $salary->basic_salary;
        $workingDays = $request->working_days;

        // khấu trừ = lương cb - (lương cb / 26 * ngày công)
        $deduction = $basicSalary - ($basicSalary / 26 * $workingDays);

        $netSalary = $basicSalary - $deduction + ($request->bonus ?? 0);

        $salary->update([
            'working_days' => $workingDays,
            'bonus'        => $request->bonus ?? 0,
            'deduction'    => $deduction,
            'net_salary'   => $netSalary,
            'paid_status'  => $request->paid_status,
        ]);


        return redirect()
            ->route('salaries.index', [
                'month' => $salary->month,
                'year'  => $salary->year,
            ])
            ->with('success', 'Cập nhật bảng lương thành công');
    }
}
