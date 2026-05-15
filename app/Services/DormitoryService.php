<?php

namespace App\Services;

use App\Models\DormRoom;
use App\Models\DormResident;
use App\Models\DisciplineViolation;
use App\Models\TahfidzRecord;
use App\Models\DormPermit;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DormitoryService
{
    /**
     * Assign a student to a dorm room.
     */
    public function assignToRoom(string $studentId, string $roomId)
    {
        $room = DormRoom::findOrFail($roomId);
        $student = Student::findOrFail($studentId);

        // Check gender compatibility
        if ($student->gender !== $room->gender_target) {
            throw ValidationException::withMessages([
                'dorm_room_id' => "Kamar ini khusus untuk santri " . ($room->gender_target === 'L' ? 'Putra' : 'Putri') . "."
            ]);
        }

        // Check capacity
        $currentResidents = DormResident::where('dorm_room_id', $roomId)
            ->whereNull('left_at')
            ->count();

        if ($currentResidents >= $room->capacity) {
            throw ValidationException::withMessages([
                'dorm_room_id' => "Kamar sudah penuh."
            ]);
        }

        return DB::transaction(function () use ($studentId, $roomId) {
            // Check out from old room if any
            DormResident::where('student_id', $studentId)
                ->whereNull('left_at')
                ->update(['left_at' => now()->toDateString()]);

            return DormResident::create([
                'student_id' => $studentId,
                'dorm_room_id' => $roomId,
                'joined_at' => now()->toDateString(),
            ]);
        });
    }

    /**
     * Record a discipline violation.
     */
    public function recordViolation(array $data)
    {
        return DisciplineViolation::create($data);
    }

    /**
     * Record tahfidz progress.
     */
    public function recordTahfidz(array $data)
    {
        return TahfidzRecord::create($data);
    }

    /**
     * Create a dorm permit (izin keluar).
     */
    public function createPermit(array $data)
    {
        return DormPermit::create($data);
    }

    /**
     * Record student return from permit.
     */
    public function recordReturn(string $permitId)
    {
        $permit = DormPermit::findOrFail($permitId);
        $permit->update([
            'in_time' => now(),
            'status' => 'Returned',
        ]);
        return $permit;
    }
}
