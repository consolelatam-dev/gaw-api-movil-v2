<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FaltaSanciones extends Model
{
    protected $table    = 'falta_sanciones';
    protected $fillable = [
        'falta_id',
        'tipo_falta_id',
    ];

    public function tipofalta()
    {
        return $this->hasOne('App\TipoFaltas', 'id', 'tipo_falta_id');
    }
}
