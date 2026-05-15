<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DormRoom extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = ['name', 'capacity', 'gender_target'];

    public function residents()
    {
        return $this->hasMany(DormResident::class);
    }
}
