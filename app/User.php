<?php

namespace App;

use Carbon\Carbon;
use Hashids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'municipio_id',
        'first_name',
        'last_name',
        'email',
        'password',
        'fecha_nacimiento',
        'telefonos',
        'direccion',
        'cui',
        'no_igss',
        'carnet',
        'foto',
        'genero',
        'religion',
        'datos_varios',
        'role',
        'token',
        'disciplina_tempt',
    ];

    protected $appends = [
        'edad',
        'nombrecompleto',
        'idhash',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function setCarnetAttribute($value)
    {
        $this->attributes['carnet'] = empty($this->attributes['carnet']) ? null : strtoupper($value);
    }

    public function getCajeroAttribute()
    {
        return strtoupper($this->attributes['first_name']) . " " . strtoupper($this->attributes['last_name']);
    }

    public function getIdHashAttribute()
    {
        return Hashids::encode($this->attributes['id']);
    }

    public function getNombreCompletoAttribute()
    {
        $nombre   = is_null($this->attributes['first_name']) ? "" : mb_strtoupper($this->attributes['first_name']);
        $apellido = is_null($this->attributes['last_name']) ? "" : mb_strtoupper($this->attributes['last_name']);
        return $apellido . " " . $nombre;
    }

    public function hijos()
    {
        return $this->hasmany('App\User', 'user_id', 'id');
    }

    public function encargado()
    {
        return $this->hasOne('App\User', 'id', 'user_id');
    }

    public function fichas()
    {
        return $this->hasMany('App\FichaInscripciones', 'estudiante_id', 'id')->with('ciclo_grado', 'cargos', 'gradoa');
    }

    public function getEdadAttribute()
    {
        if (empty($this->attributes['fecha_nacimiento'])) {
            return 0;
        } else {
            return Carbon::parse($this->attributes['fecha_nacimiento'])->age;
        }

    }

    public function ficha_cargos()
    {
        return $this->hasMany('App\FichaInscripciones', 'estudiante_id', 'id')->with('cargos_pagar', 'grado');
    }

    public function caja()
    {
        return $this->hasOne('App\Cajas', 'user_id', 'id')->whereRaw('sesion_activa > 0 AND estado = 1')->with('sesion');
    }

    public function fichas_estudiante()
    {
        return $this->hasMany('App\FichaInscripciones', 'estudiante_id', 'id')->with('grado', 'cargos');
    }

    public function cajas_usuario()
    {
        return $this->hasOne('App\Cajas', 'user_id', 'id');
    }

    public function historialfichasestudiante()
    {
        return $this->hasMany('App\FichaInscripciones', 'estudiante_id', 'id')->with('ciclogrado_reporte', 'notas');
    }

    public function reportefichasextendidasporusuario()
    {
        return $this->hasMany('App\FichaInscripciones', 'user_id', 'id');
    }

    public function setFirstNameAttribute($value)
    {
        $this->attributes['first_name'] = ucwords(mb_strtolower($value));
    }

    public function setLastNameAttribute($value)
    {
        $this->attributes['last_name'] = ucwords(mb_strtolower($value));
    }

    public function setDireccionAttribute($value)
    {
        $this->attributes['direccion'] = ucfirst(mb_strtolower($value));
    }

    public function routeNotificationForNexmo()
    {
        return "50244792274"; //$this->telefonos;
    }
}
