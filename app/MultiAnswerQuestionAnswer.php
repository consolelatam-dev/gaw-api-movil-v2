<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MultiAnswerQuestionAnswer extends Model
{
    protected $guarded = [];
    protected $casts = [
        'was_correct' => 'boolean'
    ];

    public function multiAnswerQuestion()
    {
        return $this->belongsTo(MultiAnswerQuestion::class);
    }

    public function multiAnswerOption()
    {
        return $this->belongsTo(MultiAnswerOption::class);
    }

    public function assignedQuiz()
    {
        return $this->belongsTo(AssignedQuiz::class);
    }
}
