<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AssignedTask extends Model
{
    protected $guarded = [];
    protected $casts = [
        'delivered_at' => 'string'
    ];
    
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
