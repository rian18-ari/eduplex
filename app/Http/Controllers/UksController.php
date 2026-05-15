<?php

namespace App\Http\Controllers;

use App\Models\HealthRecord;
use App\Models\Student;
use App\Models\UksVisit;
use Illuminate\Http\Request;

class UksController extends Controller
{
    public function index()
    {
        $healthRecords = HealthRecord::with('student.user')->get();
        $visits = UksVisit::with('student.user')->orderBy('visit_time', 'desc')->get();
        $students = Student::with('user')->get();

        return view('uks.index', compact('healthRecords', 'visits', 'students'));
    }

    public function storeRecord(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id|unique:health_records,student_id',
            'blood_type' => 'nullable|string|max:5',
            'height' => 'nullable|numeric',
            'weight' => 'nullable|numeric',
        ]);

        HealthRecord::create($request->all());

        return redirect()->back()->with('success', 'Data kesehatan berhasil disimpan.');
    }

    public function storeVisit(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'complaint' => 'required|string',
            'treatment' => 'required|string',
            'visit_time' => 'required|date',
        ]);

        UksVisit::create($request->all());

        return redirect()->back()->with('success', 'Kunjungan UKS berhasil dicatat.');
    }
}
