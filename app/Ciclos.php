<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Ciclos extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'ciclos';

    protected $fillable = [
    	'id',
    	'ciclo',
    	'activo'
    ];

    public static function currentCycle()
    {
      return Ciclos::where('ciclo', Carbon::now()->format('Y'))->first();
    }

    public function gradosreporte(){
      return $this->hasMany("App\CicloGrados",'ciclo_id','id')->with('ciclo','grado','seccion','fichasreportexciclo');
    }
}
