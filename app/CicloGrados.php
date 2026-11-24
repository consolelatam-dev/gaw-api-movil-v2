<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Auth;
use Illuminate\Support\Collection;
use Hashids;
use App\DocenteCursos;

class CicloGrados extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'ciclo_grados';

    protected $fillable = [
        'ciclo_id',
        'grado_id',
        'seccion_id',
        'limite_estudiantes',
        'cant_estudiantes',
        'estado'
    ];
    protected $appends = [
        'gradocompleto',
        'gradosinciclo',
        'id_hash'
    ];

    public static function fromCurrentCycle()
    {
        return CicloGrados::where('ciclo_id', Ciclos::currentCycle()->id);
    }

    public function getGradoCompletoAttribute()
    {
        if (!$this->ciclo() && !$this->grado() && !$this->seccion()) {
            return '';
        }
        return $this->grado->nombre . " " . $this->seccion->letra . " " . $this->grado->descripcion_nivel . " " . $this->ciclo->ciclo;
    }

    public function getGradoSinCicloAttribute()
    {
        if (!$this->ciclo() && !$this->grado() && !$this->seccion()) {
            return '';
        }
        return $this->grado->nombre . " " . $this->seccion->letra . " " . $this->grado->descripcion_nivel;
    }

    public function ciclo()
    {
        return $this->belongsTo('App\Ciclos');
    }
    public function grado()
    {
        return $this->belongsTo('App\Grados');
    }
    public function seccion()
    {
        return $this->belongsTo('App\Secciones');
    }

    public function docentecursos()
    {
        return $this->hasMany('App\DocenteCursos', 'ciclo_grado_id', 'id')->with('docente', 'curso');
    }

    public function docentecursospordocente()
    {
        return $this->hasMany('App\DocenteCursos', 'ciclo_grado_id', 'id')->where('user_id', Auth::user()->id)->with('docente', 'curso');
    }

    public function fichasActivas(){
        return $this->hasMany('App\FichaInscripciones', 'ciclo_grado_id', 'id')->whereEstado(1);
    }

    public function fichas()
    {
        return $this->hasMany('App\FichaInscripciones', 'ciclo_grado_id', 'id')->orderBy('created_at', 'DESC')->with('estudiante', 'registro', 'asistencias', 'faltas');
    }

    public function fichasimple()
    {
        return $this->hasMany('App\FichaInscripciones', 'ciclo_grado_id', 'id')->with('solo_estudiante', 'cargost');
    }

    public function fichasreportexciclo()
    {
        return $this->hasMany('App\FichaInscripciones', 'ciclo_grado_id', 'id')->with('solo_estudiante', 'estudiante', 'recibosrepeortesciclos');
    }


    public function reportenotasdocentecursos()
    {

        return $this->hasMany('App\DocenteCursos', 'ciclo_grado_id', 'id')->with('docente', 'curso');
    }

    public function reportenotasconsolidadosfichaestudiantes()
    {

        return $this->hasMany('App\FichaInscripciones', 'ciclo_grado_id', 'id')->with('notas', 'solo_estudiante');
    }

    public function cargosestudiante()
    {
        return $this->hasMany('App\FichaInscripciones', 'ciclo_grado_id', 'id')->with('cargost', 'estudiante');
    }
    public function graficascuadrodehonoralumnosdestacados()
    {
        return $this->hasMany('App\FichaInscripciones', 'ciclo_grado_id', 'id')->with('notasgraficascuadrodehonor', 'solo_estudiante');
    }

    public function notPlacesOnGroup()
    {
        return $this->cant_estudiantes >= $this->limite_estudiantes;
    }

    public function isEnabled()
    {
        return $this->estado;
    }

    public function addStudentOnClass()
    {
        $this->attributes['cant_estudiantes'] += 1;
    }

    public function scopeOrdenadoPorGrado($query)
    {
        if (!self::ordenPorNivelActivado()) {
            return $query;
        }

        return $query->select('ciclo_grados.*')
            ->join('grados as grado_orden', 'grado_orden.id', '=', 'ciclo_grados.grado_id')
            ->join('secciones as seccion_orden', 'seccion_orden.id', '=', 'ciclo_grados.seccion_id')
            ->orderBy('grado_orden.nivel')
            ->orderBy('grado_orden.id')
            ->orderBy('seccion_orden.letra');
    }

    private static function ordenPorNivelActivado()
    {
        $parametros = session('PARAMETROS');

        return isset($parametros['REPORTES_GRADOS_ORDENADOS_POR_NIVEL'])
            && $parametros['REPORTES_GRADOS_ORDENADOS_POR_NIVEL'] === "TRUE";
    }

    public static function groupByCiclo($ciclo)
    {
        $grados = new Collection();
        CicloGrados::whereCicloId($ciclo)->whereEstado(true)->ordenadoPorGrado()->each(function (CicloGrados $grado) use ($grados) {
            $grados->push([
                'id' => $grado->id_hash,
                'name' => $grado->gradocompleto
            ]);
        });

        return $grados;
    }

    public static function groupByCicloAndDocente($ciclo, $docente)
    {
        $grados = new Collection();

        CicloGrados::select(\DB::raw('ciclo_grados.*'))
            ->where('ciclo_id', $ciclo)
            ->join('docente_cursos', function ($join) use ($docente) {
                $join->on('docente_cursos.ciclo_grado_id', '=', 'ciclo_grados.id')
                    ->where('docente_cursos.user_id', $docente);
            })
            ->groupBy('ciclo_grados.id')
            ->each(function (CicloGrados $grado) use ($grados) {
                $grados->push([
                    'id' => $grado->id_hash,
                    'name' => $grado->gradocompleto
                ]);
            });
        return $grados;
    }

    public static function groupByNivel($nivel){
        $grados = new Collection();

        CicloGrados::whereEstado(true)->whereHas('grado', function($q) use ($nivel){
            $q->whereNivel($nivel)->whereActivo(true);
        })->ordenadoPorGrado()->each(function(CicloGrados $grado) use ($grados){
            $grados->push([
                'id' => $grado->id_hash,
                'name' => $grado->gradocompleto
            ]);
        });
        
        return $grados;
    }

    public static function groupByCicloAndNivel($ciclo, $nivel){
        $grados = new Collection();

        CicloGrados::whereCicloId($ciclo)->whereEstado(true)->whereHas('grado', function($q) use ($nivel){
            $q->whereNivel($nivel)->whereActivo(true);
        })->ordenadoPorGrado()->each(function(CicloGrados $grado) use ($grados){
            $grados->push([
                'id' => $grado->id_hash,
                'name' => $grado->gradocompleto
            ]);
        });
        
        return $grados;
    }

    public static function groupAllActive(){
        $grados = new Collection();

        CicloGrados::whereEstado(true)->whereHas('grado', function($query){
            $query->whereActivo(true);
        })->ordenadoPorGrado()->each(function(CicloGrados $grado) use ($grados){
            $grados->push([
                'id' => $grado->id_hash,
                'name' => $grado->gradocompleto
            ]);
        });
        
        return $grados;
    }

    //Appends 
    public function getIdHashAttribute(){
        return Hashids::encode($this->attributes['id']);
    }

    public function teacherCourses()
    {
        return $this->hasMany(DocenteCursos::class, 'ciclo_grado_id');
    }
}
