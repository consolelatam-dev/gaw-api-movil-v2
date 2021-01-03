<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use SoftDeletes;
    protected $guarded = [];


    public function teacherCourse()
    {
        return $this->belongsTo('App\DocenteCursos');
    }

    public function topics()
    {
        return $this->hasMany(Topic::class);
    }
}
