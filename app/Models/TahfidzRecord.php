<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahfidzRecord extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'student_id',
        'surah_name',
        'verse_start',
        'verse_end',
        'status',
        'date',
        'teacher_id',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
