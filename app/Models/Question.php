<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'exam_id',
        'question_text',
        'type',
    ];

    public function options()
    {
        return $this->hasMany(Option::class);
    }
}
