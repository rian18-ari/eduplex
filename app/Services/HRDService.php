<?php

namespace App\Services;

use App\Models\Leave;
use App\Models\EmployeeAttendance;
use App\Models\PerformanceEvaluation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HRDService
{
    // School Geolocation (Center Point)
    protected $schoolLat = -6.200000; // Example: Jakarta
    protected $schoolLong = 106.816666;
    protected $maxRadiusMeters = 100;

    /**
     * Submit a leave application.
     */
    public function applyLeave(array $data)
    {
        return Leave::create($data);
    }

    /**
     * Clock in with geolocation check.
     */
    public function clockIn(string $userId, float $lat, float $long)
    {
        $distance = $this->calculateDistance($this->schoolLat, $this->schoolLong, $lat, $long);

        if ($distance > $this->maxRadiusMeters) {
            throw ValidationException::withMessages([
                'location' => "Anda berada di luar radius absensi ({$distance}m)."
            ]);
        }

        return EmployeeAttendance::updateOrCreate(
            ['user_id' => $userId, 'date' => now()->toDateString()],
            [
                'clock_in' => now()->toTimeString(),
                'lat_in' => $lat,
                'long_in' => $long,
                'status' => now()->hour > 8 ? 'Terlambat' : 'Hadir' // Example: 08:00 cutoff
            ]
        );
    }

    /**
     * Clock out.
     */
    public function clockOut(string $userId, float $lat, float $long)
    {
        $attendance = EmployeeAttendance::where('user_id', $userId)
            ->where('date', now()->toDateString())
            ->firstOrFail();

        $attendance->update([
            'clock_out' => now()->toTimeString(),
            'lat_out' => $lat,
            'long_out' => $long,
        ]);

        return $attendance;
    }

    /**
     * Record annual performance evaluation.
     */
    public function evaluatePerformance(array $data)
    {
        return PerformanceEvaluation::updateOrCreate(
            ['user_id' => $data['user_id'], 'year' => $data['year']],
            $data
        );
    }

    /**
     * Helper: Haversine distance formula in meters.
     */
    protected function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // in meters

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c);
    }
}
