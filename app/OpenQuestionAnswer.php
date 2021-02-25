<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OpenQuestionAnswer extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function openQuestion()
    {
        return $this->belongsTo(OpenQuestion::class);
    }

    public function assignedQuiz()
    {
        return $this->belongsTo(AssignedQuiz::class);
    }
}
