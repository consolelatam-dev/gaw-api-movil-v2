<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Grados extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'grados';

    protected $fillable = [
        'nombre',
        'descripcion',
        'nivel',
        'activo',
        'acepta_menores',
        'es_semestral',
        'min_cursos_perder',
        'cantidad_ingreso_notas',
    ];

    protected $appends = [
        'descripcion_nivel',
    ];

    public function getEsSemestralAttribute(){
        return $this->attributes['es_semestral'] ? true : false;
    }

    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = ucfirst($value);
    }

    public function getDescripcionNivelAttribute()
    {
        if ($this->attributes['nivel'] == 1) {
            return "Pre Primaria";
        } else if ($this->attributes['nivel'] == 2) {
            return "Primaria";
        } else if ($this->attributes['nivel'] == 3) {
            return "Basico Matutino";
        } else if ($this->attributes['nivel'] == 4) {
            return "Basico Vespertino";
        } else if ($this->attributes['nivel'] == 5) {
            return "Diversificado Matutino";
        } else if ($this->attributes['nivel'] == 6) {
            return "Divesificado Vespertino";
        } else if ($this->attributes['nivel'] == 7) {
            return "Basico normal Fin de semana";
        } else if ($this->attributes['nivel'] == 8) {
            return "Diversificado normal Fin de semana";
        } else if ($this->attributes['nivel'] == 9) {
            return "Basico Por Madurez Fin de Semana";
        } else if ($this->attributes['nivel'] == 10) {
            return "Diversificado Por Madurez Fin de semana";
        } else if ($this->attributes['nivel'] == 11) {
            return "Diversificado Jornada Doble";
        } else if ($this->attributes['nivel'] == 12) {
            return "Magisterio Bilingüe Jornada Doble";
        }

    }

    public function setdescripcionAttribute($value)
    {
        $this->attributes['descripcion'] = ucfirst(mb_strtolower($value));
    }

    public function acceptedYoung(){
        return $this->acepta_menores;
    }

    public function cicloGrado()
    {
        return $this->hasMany(CicloGrados::class, 'grado_id');
    }
}
