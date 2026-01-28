<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Asistencias;
use App\User;
use App\Ciclos;
use App\FichaInscripciones;
use Carbon\Carbon;
use Validator;

class AsistenciasController extends Controller
{
    private $statusCode;
    private $result;
    private $message;
    private $records;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $typeAssistance = $request->input("typeAssistance");
            $currentDate = Carbon::now()->format('Y-m-d');
            $assists = Asistencias::whereDate("fechahora", $currentDate)
                ->where("estado", $typeAssistance)
                ->get();

            if(count($assists) <= 0) {
                $this->statusCode = 200;
                $this->result     = true;
                $this->message    = "Listado de asistencias vacio";
                $this->records    = [];
                return;
            }

            $assistanceInClientFormat = [];
            $formattedAttendance = [
                "carnet" => "",
                "datetime" => "",
                "reason" => "",
                "typeAssistance" => "",
            ];

            foreach ($assists as $attendance) {
                if($attendance->user_id) {
                    $user = User::where("id", $attendance->user_id)->get()[0];

                    $formattedAttendance["carnet"] = $user->carnet;
                    $formattedAttendance["datetime"] = Carbon::createFromFormat('Y-m-d H:i:s', $attendance->fechahora)->format('d/m/Y H:i:s');
                    $formattedAttendance["reason"] = $attendance->observaciones;
                    $formattedAttendance["typeAssistance"] = ucfirst(strtolower($attendance->getDetail()));
                } else if($attendance->ficha_inscripcion_id) {
                    $ficha = FichaInscripciones::where("id", $attendance->ficha_inscripcion_id)->get()[0];
                    $user = User::where("id", $ficha->estudiante_id)->get()[0];

                    $formattedAttendance["carnet"] = $user->carnet;
                    $formattedAttendance["datetime"] = Carbon::createFromFormat('Y-m-d H:i:s', $attendance->fechahora)->format('d/m/Y H:i:s');
                    $formattedAttendance["reason"] = $attendance->observaciones;
                    $formattedAttendance["typeAssistance"] = ucfirst(strtolower($attendance->getDetail()));
                }

                array_push($assistanceInClientFormat, $formattedAttendance);
            }
            
            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = "Listado de asistencias";
            $this->records    = $assistanceInClientFormat;
        } catch (\Exception $e) {
            $this->statusCode = 400;
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->records    = [];
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode); 
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'carnet' => 'required|string',
                'registrationDatetime' => ['required', function($attribute, $value, $fail) {
                    try {
                        $attributeDatetime = Carbon::createFromFormat('d/m/Y H:i:s', $value);
                        if($attributeDatetime->format('d/m/Y H:i:s') !== $value) {
                            $fail($attribute . ' no tiene formato de fecha válido');
                        }
                    } catch (\Exception $e) {
                        $fail($attribute . ' no tiene formato de fecha válido');
                    }
                }],
                'typeAssistance' => 'required|numeric',
                'reason' => 'nullable|string|max:255'
            ]);

            if($validator->fails()) {
                $this->statusCode = 404;
                $this->result = false;
                $this->message = "Parametros incorrectos";
                $this->records = $validator->errors(); 
                return;
            }

            $userLoggedIn = Auth::user();
            if(!$userLoggedIn->isTeacher() && !$userLoggedIn->isAssistant()) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = "No esta autorizado para realizar asistencias [Debe ser auxiliar]";
                $this->records    = [];
                return;
            }

            $currentCycle = Ciclos::currentCycle();
            if(!$currentCycle) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = "No existe ciclo activo";
                $this->records    = [];
                return;
            }

            $carnet = $request->input("carnet");
            $registrationDatetime = $request->input("registrationDatetime");
            $typeAssistance = $request->input("typeAssistance");
            $reason = $request->input("reason");

            $carnet = trim($carnet);
            $userCheck = User::where('carnet', $carnet)->first();
            $savedUser = false;

            if(!$userCheck) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = "El carnet ingresado no es válido";
                $this->records    = [];
                return;
            }

            if($userCheck->isStudent()) {
                $cicloId = $currentCycle->id;
                $ficha = FichaInscripciones::with(['gradoa' => function($query) use ($cicloId) {
                    $query->where('ciclo_id', $cicloId);
                }])->whereHas('gradoa', function($query) use ($cicloId) {
                    $query->where('ciclo_id', $cicloId);
                })->whereRaw('estudiante_id = ? AND estado = 1', $userCheck->id)->first();

                $date = Carbon::createFromFormat('d/m/Y H:i:s', $registrationDatetime);
                $duplicateAssistence = true;

                if($ficha) {
                    
                    $exists = Asistencias::whereFichaInscripcionId($ficha->id)
                        ->whereDate('fechahora', $date->toDateString())
                        ->exists();
                    if($exists){
                        $this->statusCode = 200;
                        $this->result     = false;
                        $this->message    = "Cuenta con asistencia del día ".$date->toDateString();
                        $this->records    = [
                            "assistance_already_registered" => true
                        ];
                        return;
                    }
                    
                    $asistencia                       = new Asistencias();
                    $asistencia->ficha_inscripcion_id = $ficha->id;
                    $asistencia->observaciones        = !empty($reason) ? $reason : "Marcaje exitoso";
                    $asistencia->estado               = !empty($typeAssistance) ? $typeAssistance : 1;
                    $asistencia->fechahora            = Carbon::createFromFormat('d/m/Y H:i:s', $registrationDatetime)->toDateTimeString();
                    $savedUser = $asistencia->save();
                } 
            } else if($userCheck->isAdmin() || $userCheck->isSecretary() || $userCheck->isTeacher()) {

                $exists = Asistencias::whereUserId($userCheck->id)
                    ->whereDate('fechahora', $date->toDateString())
                    ->exists();
                if($exists){
                    $this->statusCode = 200;
                    $this->result     = false;
                    $this->message    = "Cuenta con asistencia del día ".$date->toDateString();
                    $this->records    = [
                        "assistance_already_registered" => true
                    ];
                    return;
                }

                $asistencia             = new Asistencias();
                $asistencia->user_id    = $userCheck->id;
                $asistencia->observaciones = !empty($reason) ? $reason : "Marcaje exitoso";
                $asistencia->estado     = !empty($typeAssistance) ? $typeAssistance : 1;
                $asistencia->fechahora  = Carbon::createFromFormat('d/m/Y H:i:s', $registrationDatetime)->toDateTimeString();
                $savedUser = $asistencia->save();
            }

            if(!$savedUser) {
                $this->statusCode = 404;
                $this->result     = false;
                $this->message    = "Ha ocurrido un error al registrar la asistencia, inténtalo de nuevo";
                $this->records    = [];
                return;
            }

            $formattedRegisteredUser = [
                "fullName" => $userCheck->first_name . " " . $userCheck->last_name,
                "gender" => $userCheck->genero,
                "imagePath" => $userCheck->path_profile,
            ];
            
            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = "Asistencia registrada exitosamente";
            $this->records    = $formattedRegisteredUser;
        } catch (\Exception $e) {
            $this->statusCode = 400;
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->records    = [];
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode); 
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function take($id)
    {
        return view('attendance', [
            'carnet' => $id
        ]);
    }
}
