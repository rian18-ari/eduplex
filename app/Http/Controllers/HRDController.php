<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Salary;
use App\Models\Teacher;
use Illuminate\Http\Request;

class HRDController extends Controller
{
    public function index()
    {
        $salaries = Salary::with('salaryable')->get();
        $payrolls = Payroll::with('payrollable')->orderBy('month', 'desc')->get();
        $teachers = Teacher::with('user')->get();

        return view('hrd.index', compact('salaries', 'payrolls', 'teachers'));
    }

    public function storeSalary(Request $request)
    {
        $request->validate([
            'salaryable_id' => 'required|uuid',
            'salaryable_type' => 'required|string',
            'basic_salary' => 'required|numeric',
            'allowance' => 'required|numeric',
        ]);

        Salary::updateOrCreate(
            ['salaryable_id' => $request->salaryable_id, 'salaryable_type' => $request->salaryable_type],
            $request->only(['basic_salary', 'allowance'])
        );

        return redirect()->back()->with('success', 'Data gaji berhasil disimpan.');
    }

    public function generatePayroll(Request $request)
    {
        $request->validate([
            'month' => 'required|string',
        ]);

        $salaries = Salary::all();
        $count = 0;

        foreach ($salaries as $salary) {
            $exists = Payroll::where('payrollable_id', $salary->salaryable_id)
                ->where('payrollable_type', $salary->salaryable_type)
                ->where('month', $request->month)
                ->exists();

            if (!$exists) {
                Payroll::create([
                    'payrollable_id' => $salary->salaryable_id,
                    'payrollable_type' => $salary->salaryable_type,
                    'month' => $request->month,
                    'basic_salary' => $salary->basic_salary,
                    'allowance' => $salary->allowance,
                    'deduction' => 0,
                    'net_salary' => $salary->basic_salary + $salary->allowance,
                    'status' => 'Pending',
                ]);
                $count++;
            }
        }

        return redirect()->back()->with('success', "$count slip gaji berhasil dibuat.");
    }
}
