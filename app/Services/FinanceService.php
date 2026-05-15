<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Student;
use App\Models\TuitionFee;
use App\Models\Teacher;
use App\Models\Staff;
use App\Models\Salary;
use App\Models\Payroll;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FinanceService
{
    /**
     * Generate monthly SPP invoices for all active students.
     */
    public function generateMonthlyInvoices(string $month, string $tuitionFeeId)
    {
        $tuitionFee = TuitionFee::findOrFail($tuitionFeeId);
        $students = Student::all(); // In real app, filter by active status

        return DB::transaction(function () use ($students, $tuitionFee, $month) {
            $generatedCount = 0;
            foreach ($students as $student) {
                // Check if invoice already exists
                $exists = Invoice::where('student_id', $student->id)
                    ->where('tuition_fee_id', $tuitionFee->id)
                    ->where('month', $month)
                    ->exists();

                if (!$exists) {
                    Invoice::create([
                        'number' => 'INV-' . strtoupper(uniqid()),
                        'student_id' => $student->id,
                        'tuition_fee_id' => $tuitionFee->id,
                        'due_date' => Carbon::parse($month)->endOfMonth(),
                        'amount' => $tuitionFee->amount,
                        'status' => 'Unpaid',
                        'month' => $month,
                    ]);
                    $generatedCount++;
                }
            }
            return $generatedCount;
        });
    }

    /**
     * Record a payment and update invoice status.
     */
    public function recordPayment(array $data)
    {
        return DB::transaction(function () use ($data) {
            $payment = Payment::create([
                'invoice_id' => $data['invoice_id'],
                'amount' => $data['amount'],
                'payment_date' => $data['payment_date'] ?? now(),
                'payment_method' => $data['payment_method'],
                'reference_number' => $data['reference_number'] ?? null,
            ]);

            $invoice = Invoice::findOrFail($data['invoice_id']);
            $totalPaid = $invoice->payments()->sum('amount');

            if ($totalPaid >= $invoice->amount) {
                $invoice->update(['status' => 'Paid']);
            } elseif ($totalPaid > 0) {
                $invoice->update(['status' => 'Partial']);
            }

            return $payment;
        });
    }

    /**
     * Generate monthly payroll for all employees.
     */
    public function generatePayroll(string $month)
    {
        $salaries = Salary::all();

        return DB::transaction(function () use ($salaries, $month) {
            $generatedCount = 0;
            foreach ($salaries as $salary) {
                $exists = Payroll::where('payrollable_id', $salary->salaryable_id)
                    ->where('payrollable_type', $salary->salaryable_type)
                    ->where('month', $month)
                    ->exists();

                if (!$exists) {
                    Payroll::create([
                        'payrollable_id' => $salary->salaryable_id,
                        'payrollable_type' => $salary->salaryable_type,
                        'month' => $month,
                        'basic_salary' => $salary->basic_salary,
                        'allowance' => $salary->allowance,
                        'deduction' => 0, // Logic for deduction can be added
                        'net_salary' => $salary->basic_salary + $salary->allowance,
                        'status' => 'Pending',
                    ]);
                    $generatedCount++;
                }
            }
            return $generatedCount;
        });
    }
}
