<?php

namespace App\Services;

use App\Models\Schedule;
use Illuminate\Validation\ValidationException;

class AcademicService
{
    /**
     * Create a schedule with collision check.
     */
    public function createSchedule(array $data)
    {
        $this->checkCollision($data);

        return Schedule::create($data);
    }

    /**
     * Check for teacher or class collisions.
     */
    protected function checkCollision(array $data, $ignoreId = null)
    {
        $query = Schedule::where('day', $data['day'])
            ->where(function ($q) use ($data) {
                $q->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                  ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
                  ->orWhere(function ($sub) use ($data) {
                      $sub->where('start_time', '<=', $data['start_time'])
                          ->where('end_time', '>=', $data['end_time']);
                  });
            });

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        // Check Teacher collision
        $teacherCollision = (clone $query)->where('teacher_id', $data['teacher_id'])->exists();
        if ($teacherCollision) {
            throw ValidationException::withMessages(['teacher_id' => 'Guru sudah memiliki jadwal di waktu tersebut.']);
        }

        // Check Class collision
        $classCollision = (clone $query)->where('class_id', $data['class_id'])->exists();
        if ($classCollision) {
            throw ValidationException::withMessages(['class_id' => 'Kelas sudah memiliki jadwal di waktu tersebut.']);
        }
    }
}
