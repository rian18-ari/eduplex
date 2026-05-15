<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'salaryable_id',
        'salaryable_type',
        'basic_salary',
        'allowance',
    ];

    public function salaryable()
    {
        return $this->morphTo();
    }
}
