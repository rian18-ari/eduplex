<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'subject_id',
        'teacher_id',
        'class_id',
        'title',
        'description',
        'deadline',
        'file_path',
    ];

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
