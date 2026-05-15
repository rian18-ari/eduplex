<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Schedule;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        $student = Auth::user()->userable;

        if (!$student) {
            return redirect()->back()->with('error', 'Student profile not found.');
        }

        // Get subjects from student's class schedule
        $schedules = Schedule::where('class_id', $student->class_id)
            ->with(['subject', 'teacher.user'])
            ->get();

        $subjectIds = $schedules->pluck('subject_id')->unique();
        
        $materials = Material::whereIn('subject_id', $subjectIds)
            ->with(['subject', 'teacher.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.courses.index', compact('schedules', 'materials'));
    }
}
