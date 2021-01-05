<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MultiAnswerQuestionAnswer extends Model
{
    protected $guarded = [];

    public function multiAnswerQuestion()
    {
        return $this->belongsTo(MultiAnswerQuestion::class);
    }

    public function multiAnswerOption()
    {
        return $this->belongsTo(MultiAnswerOption::class);
    }

    public function solvedQuiz()
    {
        return $this->belongsTo(SolvedQuiz::class);
    }
}
