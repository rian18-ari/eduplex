<?php

use App\Models\Assignment;
use App\Models\Schedule;
use App\Models\Subject;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Auth Routes (Web UI)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/register/ppdb', [App\Http\Controllers\PPDBController::class, 'showRegistrationForm'])->name('ppdb.register');
Route::post('/register/ppdb', [App\Http\Controllers\PPDBController::class, 'store']);

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        $subjects = Subject::limit(3)->get();
        $schedules = Schedule::with('subject')->limit(3)->get();
        $assignments = Assignment::with('subject')->limit(3)->get();
        
        // Dynamic Calendar Data
        $exams = \App\Models\Exam::with('subject')->where('start_time', '>=', now())->orderBy('start_time')->limit(5)->get();
        $events = []; // You can add a SchoolEvent model later, for now let's use exams as events

        $invoices = [];
        if ($user->role == 'siswa' && $user->userable_id) {
            $invoices = \App\Models\Invoice::where('student_id', $user->userable_id)
                ->orderBy('month', 'desc')
                ->limit(5)
                ->get();
        }

        return view('pages.dashboard', compact('subjects', 'schedules', 'assignments', 'invoices', 'exams'));
    })->name('dashboard');

    Route::get('/courses', [App\Http\Controllers\Student\CourseController::class, 'index'])->name('courses');
    Route::get('/classes', [App\Http\Controllers\Teacher\ClassController::class, 'index'])->name('classes');
    Route::post('/classes/subject', [App\Http\Controllers\Teacher\ClassController::class, 'storeSubject'])->name('classes.storeSubject');
    Route::post('/classes/schedule', [App\Http\Controllers\Teacher\ClassController::class, 'storeSchedule'])->name('classes.storeSchedule');
    Route::get('/classes/{schedule}/attendance', [App\Http\Controllers\Teacher\ClassController::class, 'attendance'])->name('classes.attendance');
    Route::post('/classes/{schedule}/attendance', [App\Http\Controllers\Teacher\ClassController::class, 'storeAttendance'])->name('classes.storeAttendance');
    // Message Routes
    Route::get('/messages', [App\Http\Controllers\MessageController::class, 'index'])->name('messages');
    Route::post('/messages', [App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');

    // Parent Routes
    Route::get('/parent/dashboard', [App\Http\Controllers\ParentController::class, 'dashboard'])->name('parent.dashboard');

    // PPDB Routes
    Route::get('/ppdb', [App\Http\Controllers\PPDBController::class, 'index'])->name('ppdb.index');
    Route::post('/ppdb/{id}/accept', [App\Http\Controllers\PPDBController::class, 'accept'])->name('ppdb.accept');

    // Finance Routes
    Route::get('/finance', [App\Http\Controllers\FinanceController::class, 'index'])->name('finance.index');
    Route::post('/finance/generate-spp', [App\Http\Controllers\FinanceController::class, 'generateSpp'])->name('finance.generateSpp');

    // Dormitory Routes
    Route::get('/dormitory', [App\Http\Controllers\DormitoryController::class, 'index'])->name('dormitory.index');
    Route::post('/dormitory/violation', [App\Http\Controllers\DormitoryController::class, 'storeViolation'])->name('dormitory.storeViolation');
    Route::post('/dormitory/permit', [App\Http\Controllers\DormitoryController::class, 'storePermit'])->name('dormitory.storePermit');
    Route::post('/dormitory/permit/{id}/approve', [App\Http\Controllers\DormitoryController::class, 'approvePermit'])->name('dormitory.approvePermit');

    // UKS Routes
    Route::get('/uks', [App\Http\Controllers\UksController::class, 'index'])->name('uks.index');
    Route::post('/uks/record', [App\Http\Controllers\UksController::class, 'storeRecord'])->name('uks.storeRecord');
    Route::post('/uks/visit', [App\Http\Controllers\UksController::class, 'storeVisit'])->name('uks.storeVisit');

    // HRD Routes
    Route::get('/hrd', [App\Http\Controllers\HRDController::class, 'index'])->name('hrd.index');
    Route::post('/hrd/salary', [App\Http\Controllers\HRDController::class, 'storeSalary'])->name('hrd.storeSalary');
    Route::post('/hrd/payroll', [App\Http\Controllers\HRDController::class, 'generatePayroll'])->name('hrd.generatePayroll');

    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
    
    // Admin Routes
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/api/charts', [AdminDashboardController::class, 'getChartData']);
    });
});
