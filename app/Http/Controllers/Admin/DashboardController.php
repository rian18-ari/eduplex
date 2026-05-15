<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminDashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $adminService;

    public function __construct(AdminDashboardService $adminService)
    {
        $this->adminService = $adminService;
    }

    /**
     * Show the admin dashboard data.
     */
    public function index()
    {
        return view('admin.dashboard', [
            'growth' => $this->adminService->getStudentGrowth(),
            'graduation' => $this->adminService->getGraduationStats(),
            'cashflow' => $this->adminService->getCashflowStats(),
            'attendance' => $this->adminService->getAttendancePerformance(),
        ]);
    }

    /**
     * API for chart data (useful for real-time updates).
     */
    public function getChartData()
    {
        return response()->json([
            'growth' => $this->adminService->getStudentGrowth(),
            'graduation' => $this->adminService->getGraduationStats(),
            'cashflow' => $this->adminService->getCashflowStats(),
            'attendance' => $this->adminService->getAttendancePerformance(),
        ]);
    }
}
