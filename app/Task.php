<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $casts = [
        'accept_delays' => 'boolean'
    ];

    public function topic()
    {
        return $this->belongsTo('App\Topic');
    }

    public function comments()
    {
        return $this->hasMany('App\TaskComment');
    }

    public function submitted()
    {
        return $this->hasMany(SubmittedTask::class);
    }
}
