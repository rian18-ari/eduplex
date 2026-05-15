<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAttendance extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'user_id',
        'date',
        'clock_in',
        'clock_out',
        'lat_in',
        'long_in',
        'lat_out',
        'long_out',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
