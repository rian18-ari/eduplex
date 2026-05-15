<?php

namespace App\Services;

use App\Models\HealthRecord;
use App\Models\Medicine;
use App\Models\UksVisit;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UksService
{
    /**
     * Record a student health record.
     */
    public function recordHealth(array $data)
    {
        return HealthRecord::updateOrCreate(
            ['student_id' => $data['student_id']],
            $data
        );
    }

    /**
     * Update medicine stock.
     */
    public function updateMedicineStock(string $medicineId, int $quantity)
    {
        $medicine = Medicine::findOrFail($medicineId);
        $medicine->increment('stock', $quantity);
        return $medicine;
    }

    /**
     * Log a student visit to UKS.
     */
    public function recordVisit(array $data, array $medicines = [])
    {
        return DB::transaction(function () use ($data, $medicines) {
            $visit = UksVisit::create([
                'student_id' => $data['student_id'],
                'visit_time' => $data['visit_time'] ?? now(),
                'complaint' => $data['complaint'],
                'treatment' => $data['treatment'] ?? null,
            ]);

            foreach ($medicines as $med) {
                $medicine = Medicine::findOrFail($med['medicine_id']);
                
                if ($medicine->stock < $med['quantity']) {
                    throw ValidationException::withMessages([
                        'medicine' => "Stok obat {$medicine->name} tidak mencukupi."
                    ]);
                }

                $medicine->decrement('stock', $med['quantity']);
                $visit->medicines()->attach($med['medicine_id'], ['quantity' => $med['quantity']]);
            }

            return $visit;
        });
    }

    /**
     * Get student health summary.
     */
    public function getStudentHealthSummary(string $studentId)
    {
        return [
            'record' => HealthRecord::where('student_id', $studentId)->first(),
            'visits' => UksVisit::where('student_id', $studentId)->with('medicines')->orderBy('visit_time', 'desc')->get()
        ];
    }
}
