<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'exercise_id',
        'text',
        'points',
    ];

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
