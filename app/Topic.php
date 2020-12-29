<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Topic extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function unit()
    {
        return $this->belongsTo('App\Unit', 'id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}
