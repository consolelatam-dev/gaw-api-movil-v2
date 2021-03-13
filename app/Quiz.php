<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quiz extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $casts = [
        'random_questions' => 'boolean',
        'show_rating' => 'boolean'
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function assigned()
    {
        return $this->hasMany(AssignedQuiz::class);
    }

    public function multiAnswerQuestions()
    {
        return $this->hasMany(MultiAnswerQuestion::class);
    }

    public function openQuestions()
    {
        return $this->hasMany(OpenQuestion::class);
    }

    public function closedQuestions()
    {
        return $this->hasMany(ClosedQuestion::class);
    }
}
