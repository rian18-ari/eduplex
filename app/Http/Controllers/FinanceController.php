<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Student;
use App\Models\TuitionFee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FinanceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('student.user', 'tuitionFee')->orderBy('created_at', 'desc')->get();
        $tuitionFees = TuitionFee::all();
        return view('finance.index', compact('invoices', 'tuitionFees'));
    }

    public function generateSpp(Request $request)
    {
        $request->validate([
            'tuition_fee_id' => 'required|exists:tuition_fees,id',
            'month' => 'required|string', // Format: 2026-05
        ]);

        $tuition = TuitionFee::findOrFail($request->tuition_fee_id);
        $students = Student::where('status', 'Active')->get();

        $count = 0;
        foreach ($students as $student) {
            // Check if invoice already exists
            $exists = Invoice::where('student_id', $student->id)
                ->where('tuition_fee_id', $tuition->id)
                ->where('month', $request->month)
                ->exists();

            if (!$exists) {
                Invoice::create([
                    'number' => 'INV-' . strtoupper(Str::random(8)),
                    'student_id' => $student->id,
                    'tuition_fee_id' => $tuition->id,
                    'amount' => $tuition->amount,
                    'due_date' => now()->addDays(10),
                    'month' => $request->month,
                    'status' => 'Unpaid',
                ]);
                $count++;
            }
        }

        return redirect()->back()->with('success', "$count tagihan SPP berhasil dibuat.");
    }
}
