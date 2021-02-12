<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClosedQuestion extends Model
{
    use SoftDeletes;

    protected $guarded = [];
    protected $casts = [
        'strict' => 'boolean'
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}
