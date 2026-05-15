<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'nisn',
        'gender',
        'birth_place',
        'birth_date',
        'address',
        'class_id',
    ];

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function parents()
    {
        return $this->belongsToMany(SchoolParent::class, 'parent_student', 'student_id', 'parent_id');
    }
}
