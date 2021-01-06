<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ClosedQuestionAnswer extends Model
{
    protected $guarded = [];

    public function closedQuestion()
    {
        return $this->belongsTo(ClosedQuestion::class);
    }

    public function solvedQuiz()
    {
        return $this->belongsTo(SolvedQuiz::class);
    }
}
