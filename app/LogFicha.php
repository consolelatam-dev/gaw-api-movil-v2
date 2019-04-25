<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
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

    public function getCreatedAtAttribute(){
        return Carbon::parse($this->attributes['created_at'])->format('d-m-Y H:i:s');
    }

    public function user(){
        return $this->hasOne('App\User','id','user_id');
    }


}
