<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolParent extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'parents';

    protected $fillable = ['phone', 'address'];

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'parent_student', 'parent_id', 'student_id');
    }
}
