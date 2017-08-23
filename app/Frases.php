<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Hashids;

class Frases extends Model
{
	use SoftDeletes;


    protected $table = 'frases';
    protected $fillable = ['user_id','frase','autor'];
    protected $appends = ['hash'];

    public function getHashAttribute(){
    	return Hashids::encode($this->attributes['id']);
    }

    public function user(){
    	return $this->hasOne('App\User','id','user_id');
    }
}
