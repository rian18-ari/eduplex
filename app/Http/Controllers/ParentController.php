<?php

namespace App\Http\Controllers;

use App\Services\ParentDashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParentController extends Controller
{
    protected $parentService;

    public function __construct(ParentDashboardService $parentService)
    {
        $this->parentService = $parentService;
    }

    public function dashboard()
    {
        $user = Auth::user();
        $parent = $user->userable;

        if (!$parent) {
            return redirect()->route('dashboard')->with('error', 'Profil orang tua tidak ditemukan.');
        }

        $summaries = [];
        foreach ($parent->students as $student) {
            $summaries[] = $this->parentService->getStudentSummary($student->id);
        }

        return view('parent.dashboard', compact('summaries'));
    }
}
