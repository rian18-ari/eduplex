<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'number',
        'student_id',
        'tuition_fee_id',
        'due_date',
        'amount',
        'status',
        'month',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function tuitionFee()
    {
        return $this->belongsTo(TuitionFee::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
