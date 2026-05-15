<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TeacherService;
use App\Services\LMSService;
use Illuminate\Http\Request;

class TeacherApiController extends Controller
{
    protected $teacherService;
    protected $lmsService;

    public function __construct(TeacherService $teacherService, LMSService $lmsService)
    {
        $this->teacherService = $teacherService;
        $this->lmsService = $lmsService;
    }

    public function inputGrades(Request $request)
    {
        $request->validate(['grades' => 'required|array']);
        $this->teacherService->bulkInputGrades($request->grades);
        return response()->json(['message' => 'Nilai berhasil diupdate.']);
    }

    public function inputAttendance(Request $request)
    {
        $request->validate(['attendance' => 'required|array']);
        $this->teacherService->bulkAttendance($request->attendance);
        return response()->json(['message' => 'Absensi berhasil diupdate.']);
    }

    public function createMaterial(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|uuid',
            'title' => 'required|string',
            'file' => 'required|file',
        ]);

        $material = $this->lmsService->uploadMaterial(
            $request->only('subject_id', 'title', 'description'),
            $request->file('file')
        );

        return response()->json($material);
    }
}
