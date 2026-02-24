<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_code' => 'required|unique:employees,employee_code',
            'full_name' => 'required',
            'email' => 'required|email|unique:employees,email',
            'role' => 'required',
            'status' => 'required',
            'basic_salary' => 'required|numeric|min:0',
        ]);

        $birthday = $request->birthday
            ? Carbon::createFromFormat('d/m/Y', $request->birthday)->format('Y-m-d')
            : null;

        $startDate = $request->start_date
            ? Carbon::createFromFormat('d/m/Y', $request->start_date)->format('Y-m-d')
            : null;

        Employee::create([
            'employee_code' => $request->employee_code,
            'full_name' => $request->full_name,
            'birthday' => $birthday,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'status' => $request->status,
            'start_date' => $startDate,
            'basic_salary' => $request->basic_salary,
            'bank_name' => $request->bank_name,
            'bank_account' => $request->bank_account,
        ]);

        return redirect()->route('employees.index');
    }

    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'employee_code' => 'required|unique:employees,employee_code,' . $employee->id,
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'full_name' => 'required',
            'role' => 'required',
            'status' => 'required',
            'basic_salary' => 'required|numeric|min:0',
        ]);

        if ($request->birthday) {
            $request->merge([
                'birthday' => Carbon::createFromFormat('d/m/Y', $request->birthday)->format('Y-m-d')
            ]);
        }

        if ($request->start_date) {
            $request->merge([
                'start_date' => Carbon::createFromFormat('d/m/Y', $request->start_date)->format('Y-m-d')
            ]);
        }

        $employee->update($request->all());

        return redirect()->route('employees.index');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index');
    }
}
