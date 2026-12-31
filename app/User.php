<?php

namespace App;

use Carbon\Carbon;
use Hashids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Picqer\Barcode\BarcodeGeneratorHTML;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable, SoftDeletes;

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    /**
     * 
     */
    private $inverseNames = true;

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
        return self::normalizeChars(strtoupper($this->attributes['first_name'])) . " " . self::normalizeChars(strtoupper($this->attributes['last_name']));
    }

    public function getIdHashAttribute()
    {
        return Hashids::encode($this->attributes['id']);
    }

    public function getFirstNameAttribute(){
        return self::normalizeChars($this->attributes['first_name']);
    }

    public function getLastNameAttribute(){
        return self::normalizeChars($this->attributes['last_name']);
    }

    public function getDireccionAttribute(){
        return self::normalizeChars($this->attributes['direccion']);
    }

    public function getNombreCompletoAttribute()
    {
        $nombre   = is_null($this->attributes['first_name']) ? "" : self::normalizeChars($this->attributes['first_name']);
        $apellido = is_null($this->attributes['last_name']) ? "" : self::normalizeChars($this->attributes['last_name']);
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
            return $this->imageProfileDefault();
        }

        if(!file_exists("usuarios/$this->foto")){
            return $this->imageProfileDefault();
        }

        return "usuarios/$this->foto";
    }

    private function imageProfileDefault(){
        if($this->genero){
            return 'images/boy.png';
        }
        return 'images/girl.png';
    }

    public function getPhonesAttribute(){
        $phonesUser = array();
        if(!$this->telefonos){
            return $phonesUser;
        }
        $phones = explode(",", $this->telefonos);

        
        foreach($phones as $phone){
            // Cada persona escribe su teléfono: con e(), lo que no sea un número se muestra y no se ejecuta
            $replaceCharacterPhone = e(str_ireplace("-","",$phone));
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
        if($this->parents()->where('es_encargado',1)->first()){
            return $this->parents()->where('es_encargado',1)->first()->relationship;
        }
        return $this->parents()->first()->relationship;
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
        $this->attributes['first_name'] = self::normalizeChars(ucwords(mb_strtolower($value)));
    }

    public function setLastNameAttribute($value)
    {
        $this->attributes['last_name'] = self::normalizeChars(ucwords(mb_strtolower($value)));
    }

    public function setDireccionAttribute($value)
    {
        $this->attributes['direccion'] =  self::normalizeChars(ucfirst(mb_strtolower($value)));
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

    public function isSecretary(){
        return $this->role === 2;
    }

    public function tieneChats()
    {
        return config('movil.chat') && ($this->isStudent() || $this->isTeacher());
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

    public function isAssistant() {
        return $this->role === 7;
    }

    public function isAdminUser(){
        return ($this->isAdmin() || $this->isSecretary() || $this->isTeacher() || $this->isStudent() || $this->isAssistant());
    }

    //Es menor
    public function isYoung(){
        return $this->edad < 18;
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

    /**
     * Replace language-specific characters by ASCII-equivalents.
     * @param string $s
     * @return string
     */
    public static function normalizeChars($s) {
        $replace = array(
            'ъ'=>'-', 'Ь'=>'-', 'Ъ'=>'-', 'ь'=>'-',
            'Ă'=>'A', 'Ą'=>'A', 'À'=>'A', 'Ã'=>'A', 'Á'=>'A', 'Æ'=>'A', 'Â'=>'A', 'Å'=>'A', 'Ä'=>'Ae',
            'Þ'=>'B',
            'Ć'=>'C', 'ץ'=>'C', 'Ç'=>'C',
            'È'=>'E', 'Ę'=>'E', 'É'=>'E', 'Ë'=>'E', 'Ê'=>'E',
            'Ğ'=>'G',
            'İ'=>'I', 'Ï'=>'I', 'Î'=>'I', 'Í'=>'I', 'Ì'=>'I',
            'Ł'=>'L',
            'Ñ'=>'N', 'Ń'=>'N',
            'Ø'=>'O', 'Ó'=>'O', 'Ò'=>'O', 'Ô'=>'O', 'Õ'=>'O', 'Ö'=>'Oe',
            'Ş'=>'S', 'Ś'=>'S', 'Ș'=>'S', 'Š'=>'S',
            'Ț'=>'T',
            'Ù'=>'U', 'Û'=>'U', 'Ú'=>'U', 'Ü'=>'Ue',
            'Ý'=>'Y',
            'Ź'=>'Z', 'Ž'=>'Z', 'Ż'=>'Z',
            'â'=>'a', 'ǎ'=>'a', 'ą'=>'a', 'ă'=>'a', 'ã'=>'a', 'Ǎ'=>'a', 'а'=>'a', 'А'=>'a', 'å'=>'a', 'à'=>'a', 'א'=>'a', 'Ǻ'=>'a', 'Ā'=>'a', 'ǻ'=>'a', 'ā'=>'a', 'ä'=>'ae', 'æ'=>'ae', 'Ǽ'=>'ae', 'ǽ'=>'ae',
            'б'=>'b', 'ב'=>'b', 'Б'=>'b', 'þ'=>'b',
            'ĉ'=>'c', 'Ĉ'=>'c', 'Ċ'=>'c', 'ć'=>'c', 'ç'=>'c', 'ц'=>'c', 'צ'=>'c', 'ċ'=>'c', 'Ц'=>'c', 'Č'=>'c', 'č'=>'c', 'Ч'=>'ch', 'ч'=>'ch',
            'ד'=>'d', 'ď'=>'d', 'Đ'=>'d', 'Ď'=>'d', 'đ'=>'d', 'д'=>'d', 'Д'=>'D', 'ð'=>'d',
            'є'=>'e', 'ע'=>'e', 'е'=>'e', 'Е'=>'e', 'Ə'=>'e', 'ę'=>'e', 'ĕ'=>'e', 'ē'=>'e', 'Ē'=>'e', 'Ė'=>'e', 'ė'=>'e', 'ě'=>'e', 'Ě'=>'e', 'Є'=>'e', 'Ĕ'=>'e', 'ê'=>'e', 'ə'=>'e', 'è'=>'e', 'ë'=>'e',
            'ф'=>'f', 'ƒ'=>'f', 'Ф'=>'f',
            'ġ'=>'g', 'Ģ'=>'g', 'Ġ'=>'g', 'Ĝ'=>'g', 'Г'=>'g', 'г'=>'g', 'ĝ'=>'g', 'ğ'=>'g', 'ג'=>'g', 'Ґ'=>'g', 'ґ'=>'g', 'ģ'=>'g',
            'ח'=>'h', 'ħ'=>'h', 'Х'=>'h', 'Ħ'=>'h', 'Ĥ'=>'h', 'ĥ'=>'h', 'х'=>'h', 'ה'=>'h',
            'î'=>'i', 'ï'=>'i', 'ì'=>'i', 'į'=>'i', 'ĭ'=>'i', 'ı'=>'i', 'Ĭ'=>'i', 'И'=>'i', 'ĩ'=>'i', 'ǐ'=>'i', 'Ĩ'=>'i', 'Ǐ'=>'i', 'и'=>'i', 'Į'=>'i', 'י'=>'i', 'Ї'=>'i', 'Ī'=>'i', 'І'=>'i', 'ї'=>'i', 'і'=>'i', 'ī'=>'i', 'ĳ'=>'ij', 'Ĳ'=>'ij',
            'й'=>'j', 'Й'=>'j', 'Ĵ'=>'j', 'ĵ'=>'j', 'я'=>'ja', 'Я'=>'ja', 'Э'=>'je', 'э'=>'je', 'ё'=>'jo', 'Ё'=>'jo', 'ю'=>'ju', 'Ю'=>'ju',
            'ĸ'=>'k', 'כ'=>'k', 'Ķ'=>'k', 'К'=>'k', 'к'=>'k', 'ķ'=>'k', 'ך'=>'k',
            'Ŀ'=>'l', 'ŀ'=>'l', 'Л'=>'l', 'ł'=>'l', 'ļ'=>'l', 'ĺ'=>'l', 'Ĺ'=>'l', 'Ļ'=>'l', 'л'=>'l', 'Ľ'=>'l', 'ľ'=>'l', 'ל'=>'l',
            'מ'=>'m', 'М'=>'m', 'ם'=>'m', 'м'=>'m',
            'ñ'=>'n', 'н'=>'n', 'Ņ'=>'n', 'ן'=>'n', 'ŋ'=>'n', 'נ'=>'n', 'Н'=>'n', 'ń'=>'n', 'Ŋ'=>'n', 'ņ'=>'n', 'ŉ'=>'n', 'Ň'=>'n', 'ň'=>'n',
            'о'=>'o', 'О'=>'o', 'ő'=>'o', 'õ'=>'o', 'ô'=>'o', 'Ő'=>'o', 'ŏ'=>'o', 'Ŏ'=>'o', 'Ō'=>'o', 'ō'=>'o', 'ø'=>'o', 'ǿ'=>'o', 'ǒ'=>'o', 'ò'=>'o', 'Ǿ'=>'o', 'Ǒ'=>'o', 'ơ'=>'o', 'Ơ'=>'o', 'œ'=>'oe', 'Œ'=>'oe', 'ö'=>'oe',
            'פ'=>'p', 'ף'=>'p', 'п'=>'p', 'П'=>'p',
            'ק'=>'q',
            'ŕ'=>'r', 'ř'=>'r', 'Ř'=>'r', 'ŗ'=>'r', 'Ŗ'=>'r', 'ר'=>'r', 'Ŕ'=>'r', 'Р'=>'r', 'р'=>'r',
            'ș'=>'s', 'с'=>'s', 'Ŝ'=>'s', 'š'=>'s', 'ś'=>'s', 'ס'=>'s', 'ş'=>'s', 'С'=>'s', 'ŝ'=>'s', 'Щ'=>'sch', 'щ'=>'sch', 'ш'=>'sh', 'Ш'=>'sh', 'ß'=>'ss',
            'т'=>'t', 'ט'=>'t', 'ŧ'=>'t', 'ת'=>'t', 'ť'=>'t', 'ţ'=>'t', 'Ţ'=>'t', 'Т'=>'t', 'ț'=>'t', 'Ŧ'=>'t', 'Ť'=>'t', '™'=>'tm',
            'ū'=>'u', 'у'=>'u', 'Ũ'=>'u', 'ũ'=>'u', 'Ư'=>'u', 'ư'=>'u', 'Ū'=>'u', 'Ǔ'=>'u', 'ų'=>'u', 'Ų'=>'u', 'ŭ'=>'u', 'Ŭ'=>'u', 'Ů'=>'u', 'ů'=>'u', 'ű'=>'u', 'Ű'=>'u', 'Ǖ'=>'u', 'ǔ'=>'u', 'Ǜ'=>'u', 'ù'=>'u', 'û'=>'u', 'У'=>'u', 'ǚ'=>'u', 'ǜ'=>'u', 'Ǚ'=>'u', 'Ǘ'=>'u', 'ǖ'=>'u', 'ǘ'=>'u', 'ü'=>'ue',
            'в'=>'v', 'ו'=>'v', 'В'=>'v',
            'ש'=>'w', 'ŵ'=>'w', 'Ŵ'=>'w',
            'ы'=>'y', 'ŷ'=>'y', 'ý'=>'y', 'ÿ'=>'y', 'Ÿ'=>'y', 'Ŷ'=>'y',
            'Ы'=>'y', 'ž'=>'z', 'З'=>'z', 'з'=>'z', 'ź'=>'z', 'ז'=>'z', 'ż'=>'z', 'ſ'=>'z', 'Ж'=>'zh', 'ж'=>'zh'
        );
        return strtr($s, $replace);
    }

    public function assignedQuizzes()
    {
        return $this->hasMany(AssignedQuiz::class);
    }

    public function assignedTasks()
    {
        return $this->hasMany(AssignedTask::class);
    }

    public function docenteCursos() {
        return $this->hasMany(DocenteCursos::class);
    }

    public function inscriptions() {
        return $this->hasMany(FichaInscripciones::class, 'estudiante_id');
    }
}
