<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Schedule;
use App\Models\Material;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Grade;
use App\Models\Submission;
use Carbon\Carbon;

class StudentDashboardService
{
    /**
     * Get student's schedule for today.
     */
    public function getTodaySchedule(string $studentId)
    {
        $student = Student::findOrFail($studentId);
        $today = Carbon::now()->format('l'); // Monday, Tuesday, etc.

        return Schedule::where('class_id', $student->class_id)
            ->where('day', $today)
            ->with(['subject', 'teacher.user'])
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Get learning materials available for the student's class.
     */
    public function getMaterials(string $studentId)
    {
        $student = Student::findOrFail($studentId);
        
        // Materials are typically linked to subjects. 
        // We fetch materials for subjects taught in the student's class.
        $subjectIds = Schedule::where('class_id', $student->class_id)
            ->pluck('subject_id');

        return Material::whereIn('subject_id', $subjectIds)
            ->with(['subject', 'teacher.user'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get assignments that are still active and not yet submitted.
     */
    public function getPendingAssignments(string $studentId)
    {
        $student = Student::findOrFail($studentId);
        
        return Assignment::where('class_id', $student->class_id)
            ->where('deadline', '>', now())
            ->whereDoesntHave('submissions', function ($query) use ($studentId) {
                $query->where('student_id', $studentId);
            })
            ->with('subject')
            ->get();
    }

    /**
     * Get exams available for the student.
     */
    public function getActiveExams(string $studentId)
    {
        $student = Student::findOrFail($studentId);
        
        $subjectIds = Schedule::where('class_id', $student->class_id)
            ->pluck('subject_id');

        return Exam::whereIn('subject_id', $subjectIds)
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->whereDoesntHave('results', function ($query) use ($studentId) {
                $query->where('student_id', $studentId);
            })
            ->with('subject')
            ->get();
    }

    /**
     * Get real-time grade progress across all subjects.
     */
    public function getGradeProgress(string $studentId)
    {
        return Grade::where('student_id', $studentId)
            ->with('subject')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('subject.name');
    }
}
