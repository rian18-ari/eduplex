<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Payment;
use App\Models\Payroll;
use App\Models\Attendance;
use App\Models\EmployeeAttendance;
use Illuminate\Support\Facades\DB;

class AdminDashboardService
{
    /**
     * Get student growth statistics per year.
     */
    public function getStudentGrowth()
    {
        return Student::select(DB::raw('YEAR(created_at) as year'), DB::raw('count(*) as count'))
            ->groupBy('year')
            ->orderBy('year')
            ->get();
    }

    /**
     * Get graduation ratio.
     */
    public function getGraduationStats()
    {
        return Student::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();
    }

    /**
     * Get financial cashflow (Income vs Expenses).
     */
    public function getCashflowStats()
    {
        $income = Payment::select(DB::raw('SUBSTRING(payment_date, 1, 7) as month'), DB::raw('SUM(amount) as total_income'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $expenses = Payroll::select('month', DB::raw('SUM(net_salary) as total_expense'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return [
            'income' => $income,
            'expenses' => $expenses
        ];
    }

    /**
     * Get attendance performance for students and teachers.
     */
    public function getAttendancePerformance()
    {
        $studentAttendance = Attendance::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $teacherAttendance = EmployeeAttendance::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return [
            'students' => $studentAttendance,
            'teachers' => $teacherAttendance
        ];
    }
}
