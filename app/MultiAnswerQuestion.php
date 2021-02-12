<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MultiAnswerQuestion extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $casts = [
        'is_right' => 'boolean'
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options()
    {
        return $this->hasMany(MultiAnswerOption::class);
    }
}
