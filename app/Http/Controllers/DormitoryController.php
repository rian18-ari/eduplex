<?php

namespace App\Http\Controllers;

use App\Models\DisciplineViolation;
use App\Models\DormPermit;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DormitoryController extends Controller
{
    public function index()
    {
        $violations = DisciplineViolation::with('student.user')->orderBy('date', 'desc')->get();
        $permits = DormPermit::with('student.user', 'approvedBy')->orderBy('out_time', 'desc')->get();
        $students = Student::with('user')->get();

        return view('dormitory.index', compact('violations', 'permits', 'students'));
    }

    public function storeViolation(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'point' => 'required|integer',
            'reason' => 'required|string',
            'date' => 'required|date',
        ]);

        DisciplineViolation::create(array_merge($request->all(), [
            'reported_by' => Auth::id()
        ]));

        return redirect()->back()->with('success', 'Poin pelanggaran berhasil dicatat.');
    }

    public function storePermit(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'out_time' => 'required|date',
            'reason' => 'required|string',
        ]);

        DormPermit::create(array_merge($request->all(), [
            'status' => 'Pending'
        ]));

        return redirect()->back()->with('success', 'Permohonan izin berhasil diajukan.');
    }

    public function approvePermit($id)
    {
        $permit = DormPermit::findOrFail($id);
        $permit->update([
            'status' => 'Approved',
            'approved_by' => Auth::id()
        ]);

        return redirect()->back()->with('success', 'Izin berhasil disetujui.');
    }
}
