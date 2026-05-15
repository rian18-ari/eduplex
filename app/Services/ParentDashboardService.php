<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Invoice;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ParentDashboardService
{
    /**
     * Get summary data for a student (for parent view).
     */
    public function getStudentSummary(string $studentId)
    {
        $student = Student::with(['class.academicYear'])->findOrFail($studentId);

        return [
            'student' => $student,
            'attendance_stats' => $this->getAttendanceStats($studentId),
            'grades' => $this->getGradeHistory($studentId),
            'unpaid_invoices' => $this->getUnpaidInvoices($studentId),
        ];
    }

    /**
     * Calculate attendance statistics.
     */
    protected function getAttendanceStats(string $studentId)
    {
        return Attendance::where('student_id', $studentId)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');
    }

    /**
     * Get grade history for report card view.
     */
    protected function getGradeHistory(string $studentId)
    {
        return Grade::where('student_id', $studentId)
            ->with('subject')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get outstanding invoices.
     */
    protected function getUnpaidInvoices(string $studentId)
    {
        return Invoice::where('student_id', $studentId)
            ->whereIn('status', ['Unpaid', 'Partial'])
            ->with('tuitionFee')
            ->get();
    }

    /**
     * Send message to Class Teacher (Wali Kelas).
     */
    public function sendMessageToTeacher(string $parentId, string $studentId, string $content)
    {
        $student = Student::with('class.teacher.user')->findOrFail($studentId);
        
        $teacherUser = $student->class->teacher->user ?? null;

        if (!$teacherUser) {
            throw new \Exception("Wali kelas tidak ditemukan untuk kelas ini.");
        }
        
        return Message::create([
            'sender_id' => $parentId,
            'receiver_id' => $teacherUser->id,
            'content' => $content,
        ]);
    }
}
