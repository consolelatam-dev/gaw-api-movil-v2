<?php

namespace App;
use Hashids;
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
        'afecta_promedio'
    ];

    protected $appends = [
        'id_hash'
    ];

    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = ucwords(mb_strtolower($value));
    }

    public function setDescripcionAttribute($value)
    {
        $this->attributes['descripcion'] = ucfirst(mb_strtolower($value));
    }

    //Accessors 
    public function getIdHashAttribute(){
        return Hashids::encode($this->attributes['id']);
    }
}
