<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ParentDashboardService;
use Illuminate\Http\Request;

class ParentApiController extends Controller
{
    protected $parentService;

    public function __construct(ParentDashboardService $parentService)
    {
        $this->parentService = $parentService;
    }

    public function childSummary(Request $request, $studentId)
    {
        // Add logic to verify if $studentId is actually the child of the auth parent
        return response()->json($this->parentService->getStudentSummary($studentId));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'student_id' => 'required|uuid',
            'content' => 'required|string',
        ]);

        $message = $this->parentService->sendMessageToTeacher(
            $request->user()->id,
            $request->student_id,
            $request->content
        );

        return response()->json($message);
    }
}
