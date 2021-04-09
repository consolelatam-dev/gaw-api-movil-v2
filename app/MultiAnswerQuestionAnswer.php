<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MultiAnswerQuestionAnswer extends Model
{
    protected $guarded = [];
    protected $casts = [
        'was_correct' => 'boolean'
    ];
    protected $appends = [
        'score'
    ];

    public function getScoreAttribute()
    {
        if ($this->was_correct) {
            return $this->multiAnswerQuestion->value;
        } else {
            return 0;
        }
    }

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
