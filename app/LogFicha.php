<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogFicha extends Model
{
    use SoftDeletes;

    protected $date = ['deleted_at'];

    protected $table = 'log_ficha';

    protected $fillable = [
        'ficha_inscripcion_id',
        'user_id',
        'description',
        'file',
        'system'
    ];

    public function user(){
        return $this->hasOne('App\User','id','user_id');
    }
}
