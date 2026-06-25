<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'exercise_id',
        'earned_points',
        'total_points',
        'percentage',
        'answers_json',
    ];

    protected $casts = [
        'answers_json' => 'array',
        'percentage'   => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }
}
