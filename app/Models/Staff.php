<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'staff';

    protected $fillable = ['employee_id', 'department'];

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }
}
