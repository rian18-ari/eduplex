<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'nisn',
        'gender',
        'birth_place',
        'birth_date',
        'address',
        'status',
    ];
}
