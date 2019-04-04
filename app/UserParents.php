<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserParents extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'user_parents';

    protected $fillable = [
        'user_id',
        'parent_id',
        'parentesco',
        'es_encargado',
        'observaciones',
    ];

    protected $primaryKey = 'user_id, parent_id';

    public $incrementing = false;

    public function students(){
        return $this->hasMany('App\User','id','user_id');
    }

    public function parents(){
        return $this->hasMany('App\User','id','parent_id');
    }

    public function encargado(){
        return $this->hasOne('App\User','id','parent_id')->where('es_encargado');
    }
}
