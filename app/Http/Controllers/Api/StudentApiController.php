<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StudentDashboardService;
use App\Services\LMSService;
use Illuminate\Http\Request;

class StudentApiController extends Controller
{
    protected $dashboardService;
    protected $lmsService;

    public function __construct(StudentDashboardService $dashboardService, LMSService $lmsService)
    {
        $this->dashboardService = $dashboardService;
        $this->lmsService = $lmsService;
    }

    public function dashboard(Request $request)
    {
        $studentId = $request->user()->userable_id;
        
        return response()->json([
            'today_schedule' => $this->dashboardService->getTodaySchedule($studentId),
            'pending_assignments' => $this->dashboardService->getPendingAssignments($studentId),
            'active_exams' => $this->dashboardService->getActiveExams($studentId),
        ]);
    }

    public function materials(Request $request)
    {
        return response()->json($this->dashboardService->getMaterials($request->user()->userable_id));
    }

    public function grades(Request $request)
    {
        return response()->json($this->dashboardService->getGradeProgress($request->user()->userable_id));
    }
}
