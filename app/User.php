<?php

namespace App;

use Carbon\Carbon;
use Hashids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Picqer\Barcode\BarcodeGeneratorHTML;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    /**
     * 
     */
    private $inverseNames = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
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
        'nombre_completo',
        'idhash',
        'sexo',
        'path_profile',
        'phones',
        'bar_code',
        'full_address',
        'short_name'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    //Accesors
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
        if($this->inverseNames){
            return $apellido . " " . $nombre;
        }  
        return $nombre . " " . $apellido;
    }

    public function getSexoAttribute(){
        if($this->genero){
            return 'Masculino';
        }

        return 'Femenino';
    }

    public function getPathProfileAttribute(){
        if(!$this->foto){
            if($this->genero){
                return 'images/boy.png';
            }
            return 'images/girl.png';
        }

        return "usuarios/$this->foto";
    }

    public function getPhonesAttribute(){
        if(!$this->telefonos){
            return array();
        }
        $phones = explode(",", $this->telefonos);

        $phonesUser = array();
        foreach($phones as $phone){
            $replaceCharacterPhone = str_ireplace("-","",$phone);
            $item = [
                'phone' => '<a href="tel:'. $replaceCharacterPhone.'">'.$replaceCharacterPhone.'</a>'
            ];
            array_push($phonesUser, $item);
        }
        return $phonesUser;
    }

    public function getFullAddressAttribute(){
        if(!$this->direccion){
            return '';
        }

        if(!$this->municipio){
            return '';
        }

        return $this->direccion.", ".$this->municipio->descripcion.", ".$this->municipio->departamento->nombre.", ".$this->municipio->departamento->pais->descripcion;
    }

    public function getShortNameAttribute(){
        $name = ucfirst($this->first_name);
        $surname = ucfirst($this->last_name);
        return $name[0].strtok($surname, " ");
    }

    //Relationship
    public function municipio(){
        return $this->belongsTo('App\Municipios');
    }

    public function parents(){
        return $this->hasMany('App\UserParents','user_id','id')->with('parent');
    }

    public function students(){
        return $this->hasMany('App\UserParents','parent_id','id')->with('student');
    }

    public function manager(){
        if(!$this->isStudent()){
            return null;
        }

        if(!$this->parents()){
            return null;
        }

        if(!$this->parents()->first()){
            return null;
        }

        if($this->parents()->where('es_encargado',1)->first()){
            return $this->parents()->where('es_encargado',1)->first()->parent;
        }

        return $this->parents()->first()->parent;
    }

    public function descriptionRelationship(){
        if(!$this->manager()){
            return null;
        }
        return $this->parents()->where('es_encargado',1)->first()->relationship;
    }

    public function mother(){
        if(!$this->isStudent()){
            return null;
        }

        if(!$this->parents()){
            return null;
        }

        if($this->parents()->where('parentesco', 2)->first()){
            return $this->parents()->where('parentesco',2)->first()->parent;
        }
        return null;
    }

    public function father(){
        if(!$this->isStudent()){
            return null;
        }

        if(!$this->parents()){
            return null;
        }

        if($this->parents()->where('parentesco', 1)->first()){
            return $this->parents()->where('parentesco', 1)->first()->parent;
        }
        return null;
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

    public function generarCarnetUsuario()
    {
        $fecha = Carbon::now()->format('Ymd');
        $this->attributes['carnet'] = $fecha . str_pad((User::where('role', '<', '6')->withTrashed()->count() + 1), 5, "0", STR_PAD_LEFT);
    }

    //search user by id from parameter uuid encripted by library hashids
    public static function getUserByUuid($uuid){
        $id = Hashids::decode($uuid)[0];
        return User::find($id);
    }

    //Roles
    public function isAdmin(){
        return $this->role === 1;
    }

    public function isSecratary(){
        return $this->role === 2;
    }

    public function isTeacher(){
        return $this->role === 3;
    }

    public function isDoorman(){
        return $this->role === 4;
    }

    public function isStudent(){
        return $this->role === 5;
    }

    public function isParent(){
        return $this->role === 6;
    }

    //Es menor
    public function isYoung(){
        return $this->edad <= 18;
    }

    //barcode for user by carnet
    public function getBarCodeAttribute(){
        if($this->carnet){
            $gen = new BarcodeGeneratorHTML();
            $code = $this->carnet;
            $typeCode = $gen::TYPE_CODE_128;
            return $gen->getBarcode($code, $typeCode);
        }
        
        return '';
        
    }

    //Getters

    //Setters

    public function setInverseNames($inverseNames){
        $this->inverseNames = $inverseNames;
    }
}
