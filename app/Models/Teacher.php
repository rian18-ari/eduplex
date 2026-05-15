<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'nip',
        'specialization',
        'address',
    ];

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }
}
