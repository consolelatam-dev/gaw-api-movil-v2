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
        return $this->belongsTo(Topic::class);
    }

    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

    public function assigned()
    {
        return $this->hasMany(AssignedTask::class);
    }
}
