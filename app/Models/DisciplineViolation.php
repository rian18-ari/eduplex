<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisciplineViolation extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = ['student_id', 'point', 'reason', 'date', 'reported_by'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
