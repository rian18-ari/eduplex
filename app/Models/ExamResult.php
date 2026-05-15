<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'exam_id',
        'student_id',
        'score',
        'finished_at',
    ];
}
