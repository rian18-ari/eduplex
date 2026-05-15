<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassController extends Controller
{
    public function index()
    {
        $teacher = Auth::user()->userable;
        
        if (!$teacher) {
            return redirect()->back()->with('error', 'Teacher profile not found.');
        }

        $schedules = Schedule::where('teacher_id', $teacher->id)
            ->with(['class', 'subject'])
            ->get();

        $classes = SchoolClass::all();
        $subjects = Subject::all();

        return view('teacher.classes.index', compact('schedules', 'classes', 'subjects'));
    }

    public function storeSubject(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:subjects,code',
        ]);

        Subject::create($request->all());

        return redirect()->back()->with('success', 'Subject created successfully.');
    }

    public function storeSchedule(Request $request)
    {
        $teacher = Auth::user()->userable;

        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        Schedule::create(array_merge($request->all(), ['teacher_id' => $teacher->id]));

        return redirect()->back()->with('success', 'Schedule created successfully.');
    }

    public function attendance($scheduleId)
    {
        $schedule = Schedule::with(['class.students.user', 'subject'])->findOrFail($scheduleId);
        $date = now()->format('Y-m-d');
        
        $existingAttendances = Attendance::where('schedule_id', $scheduleId)
            ->where('date', $date)
            ->get()
            ->keyBy('student_id');

        return view('teacher.classes.attendance', compact('schedule', 'date', 'existingAttendances'));
    }

    public function storeAttendance(Request $request, $scheduleId)
    {
        $request->validate([
            'attendances' => 'required|array',
            'attendances.*.status' => 'required|in:Hadir,Izin,Sakit,Alfa',
        ]);

        $date = now()->format('Y-m-d');

        foreach ($request->attendances as $studentId => $data) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'schedule_id' => $scheduleId,
                    'date' => $date,
                ],
                [
                    'status' => $data['status'],
                    'notes' => $data['notes'] ?? null,
                ]
            );
        }

        return redirect()->route('classes')->with('success', 'Attendance saved successfully.');
    }
}
