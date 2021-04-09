<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssignedQuiz extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $casts = [
        'delivered_at' => 'string'
    ];

    protected $appends = [
        'score'
    ];

    public function getScoreAttribute()
    {
        $openAnswers = $this->openQuestionAnswers()->sum('score');
        $multiChoiceAnswers = $this->multiAnswerQuestionAnswers->sum('score');
        return $openAnswers + $multiChoiceAnswers;
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function openQuestionAnswers()
    {
        return $this->hasMany(OpenQuestionAnswer::class);
    }

    public function closedQuestionAnswers()
    {
        return $this->hasMany(ClosedQuestionAnswer::class);
    }

    public function multiAnswerQuestionAnswers()
    {
        return $this->hasMany(MultiAnswerQuestionAnswer::class);
    }
}
