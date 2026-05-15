<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'payrollable_id',
        'payrollable_type',
        'month',
        'basic_salary',
        'allowance',
        'deduction',
        'net_salary',
        'status',
        'paid_at',
    ];

    public function payrollable()
    {
        return $this->morphTo();
    }
}
