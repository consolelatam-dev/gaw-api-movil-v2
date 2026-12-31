<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Topic extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function courseUnit()
    {
        return $this->belongsTo(CourseUnit::class);
    }
}
