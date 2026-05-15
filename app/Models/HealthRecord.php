<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthRecord extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'student_id',
        'blood_type',
        'allergies',
        'chronic_diseases',
        'height',
        'weight',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
