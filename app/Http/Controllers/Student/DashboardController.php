<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\StudentDashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(StudentDashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Display the student dashboard.
     */
    public function index(Request $request)
    {
        // For demonstration, we assume the user is a student and has a 'userable' profile.
        // In a real app, use Auth::user()->userable_id
        $studentId = Auth::user()->userable_id ?? $request->query('student_id');

        if (!$studentId) {
            return response()->json(['error' => 'Student profile not found.'], 404);
        }

        return response()->json([
            'today_schedule' => $this->dashboardService->getTodaySchedule($studentId),
            'materials' => $this->dashboardService->getMaterials($studentId),
            'pending_assignments' => $this->dashboardService->getPendingAssignments($studentId),
            'active_exams' => $this->dashboardService->getActiveExams($studentId),
            'grade_progress' => $this->dashboardService->getGradeProgress($studentId),
        ]);
    }

    /**
     * Download material file.
     */
    public function downloadMaterial($materialId)
    {
        // Implementation for downloading file from Storage
    }

    /**
     * Submit assignment.
     */
    public function submitAssignment(Request $request, $assignmentId)
    {
        // Logic to handle assignment submission
    }
}
