<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TeacherService
{
    /**
     * Bulk input grades for a class and subject.
     */
    public function bulkInputGrades(array $gradesData)
    {
        return DB::transaction(function () use ($gradesData) {
            foreach ($gradesData as $data) {
                Grade::updateOrCreate(
                    [
                        'student_id' => $data['student_id'],
                        'subject_id' => $data['subject_id'],
                        'academic_year_id' => $data['academic_year_id'],
                        'type' => $data['type'],
                    ],
                    ['score' => $data['score'], 'comments' => $data['comments'] ?? null]
                );
            }
        });
    }

    /**
     * Bulk attendance management for a class.
     */
    public function bulkAttendance(array $attendanceData)
    {
        return DB::transaction(function () use ($attendanceData) {
            foreach ($attendanceData as $data) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $data['student_id'],
                        'schedule_id' => $data['schedule_id'],
                        'date' => $data['date'],
                    ],
                    ['status' => $data['status'], 'notes' => $data['notes'] ?? null]
                );
            }
        });
    }

    /**
     * Generate randomized questions for a student from an exam pool.
     */
    public function generateExamQuestions(string $examId)
    {
        $exam = Exam::with('questions.options')->findOrFail($examId);
        
        return $exam->questions->shuffle()->map(function ($question) {
            return [
                'id' => $question->id,
                'text' => $question->question_text,
                'options' => $question->options->shuffle(),
            ];
        });
    }

    /**
     * Generate Semester Report Card PDF.
     */
    public function generateReportCard(string $studentId, string $academicYearId)
    {
        $student = Student::with(['class', 'user'])->findOrFail($studentId);
        $grades = Grade::where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->with('subject')
            ->get();

        $pdf = Pdf::loadView('reports.report-card', [
            'student' => $student,
            'grades' => $grades,
            'date' => now()->format('d F Y'),
        ]);

        return $pdf;
    }
}
