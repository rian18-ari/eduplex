<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DormResident extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = ['student_id', 'dorm_room_id', 'joined_at', 'left_at'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function room()
    {
        return $this->belongsTo(DormRoom::class, 'dorm_room_id');
    }
}
