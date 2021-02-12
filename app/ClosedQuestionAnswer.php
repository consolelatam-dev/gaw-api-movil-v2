<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ClosedQuestionAnswer extends Model
{
    protected $guarded = [];
    protected $casts = [
        'was_correct' => 'boolean'
    ];

    public function closedQuestion()
    {
        return $this->belongsTo(ClosedQuestion::class);
    }

    public function solvedQuiz()
    {
        return $this->belongsTo(SolvedQuiz::class);
    }
}
