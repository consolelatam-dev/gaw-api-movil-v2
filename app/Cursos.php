<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cursos extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'cursos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = ucwords(mb_strtolower($value));
    }

    public function setDescripcionAttribute($value)
    {
        $this->attributes['descripcion'] = ucfirst(mb_strtolower($value));
    }
}
