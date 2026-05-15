<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UksVisit extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = ['student_id', 'visit_time', 'complaint', 'treatment'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function medicines()
    {
        return $this->belongsToMany(Medicine::class, 'uks_visit_medicine')
                    ->withPivot('quantity');
    }
}
