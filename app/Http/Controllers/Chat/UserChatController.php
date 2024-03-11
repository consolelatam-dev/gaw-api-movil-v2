<?php

namespace App\Http\Controllers\Chat;

use App\Helpers\FileUploadHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Message;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserChatController extends Controller
{
    private $message;
    private $result;
    private $records;
    private $statusCode;
    
    public function loggedInUserChat($id)
    {
        try {
            if(is_numeric($id) && $id == (int)$id) {
                $user = User::find($id);
                $loggedInUser = $this->getUserChatInformation($user);
            } else {
                throw new \Exception("Parametros incorrectos");
            }

            if(!$loggedInUser){
                throw new \Exception("No existe el user");
            }
            $this->result = true;
            $this->message = 'user conectado';
            $this->records = $loggedInUser;
            $this->statusCode = 200;
        } catch (\Exception $th) {
            $this->result = false;
            $this->message = env('APP_DEBUG')
                ? $th->getMessage()
                : 'Por el momento no es posible acceder al sistema.';
            $this->statusCode = 400;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function getUserChatInformation($user)
    {
        if ($user->isStudent()) {
            $result = DB::table('users as u')
                ->select(
                    'u.id',
                    'u.first_name',
                    'u.last_name',
                    'u.role',
                    'cg.ciclo_id',
                    'cg.grado_id',
                    'cg.seccion_id',
                    'c.id as curso_id'
                )
                ->join('ficha_inscripciones as fi', 'fi.estudiante_id', '=', 'u.id')
                ->join('notas as n', 'n.ficha_inscripcion_id', '=', 'fi.id')
                ->join('docente_cursos as dc', 'dc.id', '=', 'n.docente_curso_id')
                ->join('cursos as c', 'c.id', '=', 'dc.curso_id')
                ->join('ciclo_grados as cg', 'cg.id', '=', 'fi.ciclo_grado_id')
                ->join('ciclos as c2', 'c2.id', '=', 'cg.ciclo_id')
                ->whereRaw('c2.ciclo = YEAR(NOW())')
                ->where('u.id', $user->id)
                ->get();
                $uniqueId = $result->pluck('id')->unique();
                $uniqueFirstName = $result->pluck('first_name')->unique();
                $uniqueLastName = $result->pluck('last_name')->unique();
                $uniqueRole = $result->pluck('role')->unique();
                $uniqueCicloId = $result->pluck('ciclo_id')->unique();
                $uniqueGradoId = $result->pluck('grado_id')->unique()->flatten();
                $uniqueSeccionId = $result->pluck('seccion_id')->unique();
                $uniqueCursoId = $result->pluck('curso_id')->unique();
                
                $uniqueId = $uniqueId->count() > 1 ? $uniqueId : $uniqueId[0];
                $uniqueFirstName = $uniqueFirstName->count() > 1 ? $uniqueFirstName : $uniqueFirstName[0];
                $uniqueLastName = $uniqueLastName->count() > 1 ? $uniqueLastName : $uniqueLastName[0];
                $uniqueRole = $uniqueRole->count() > 1 ? $uniqueRole : $uniqueRole[0];

                $ciclos = [];
                if ($uniqueCicloId->count() > 1) {
                    foreach ($uniqueCicloId as $key => $value) {
                        $ciclos[] = $value;
                    }
                } else {
                    $ciclos[] = $uniqueCicloId[0];
                }
    
                $grados = [];
                if ($uniqueGradoId->count() > 1) {
                    foreach ($uniqueGradoId as $key => $value) {
                        $grados[] = $value;
                    }
                } else {
                    $grados[] = $uniqueGradoId[0];
                }
    
                $secciones = [];
                if ($uniqueSeccionId->count() > 1) {
                    foreach ($uniqueSeccionId as $key => $value) {
                        $secciones[] = $value;
                    }
                } else {
                    $secciones[] = $uniqueSeccionId[0];
                }
    
                $cursos = [];
                if ($uniqueCursoId->count() > 1) {
                    foreach ($uniqueCursoId as $key => $value) {
                        $cursos[] = $value;
                    }
                } else {
                    $cursos[] = $uniqueCursoId[0];
                }
    
                $uniqueRegister = $result->unique('id')[0];
                $uniqueRegister->id = $uniqueId;
                $uniqueRegister->first_name = $uniqueFirstName;
                $uniqueRegister->last_name = $uniqueLastName;
                $uniqueRegister->role = $uniqueRole;
                $uniqueRegister->ciclo_id = $ciclos;
                $uniqueRegister->grado_id = $grados;
                $uniqueRegister->seccion_id = $secciones;
                $uniqueRegister->curso_id = $cursos;

                return $uniqueRegister;
        }

        if ($user->isTeacher()) {
            $result = DB::table('users as u')
                ->select(
                    'u.id',
                    'u.first_name',
                    'u.last_name',
                    'u.role',
                    'cg.ciclo_id',
                    'cg.grado_id',
                    'cg.seccion_id',
                    'c.id as curso_id'
                )
                ->join('docente_cursos as dc', 'dc.user_id', '=', 'u.id')
                ->join('cursos as c', 'c.id', '=', 'dc.curso_id')
                ->join('ciclo_grados as cg', 'cg.id', '=', 'dc.ciclo_grado_id')
                ->join('ciclos as c2', 'c2.id', '=', 'cg.ciclo_id')
                ->whereRaw('c2.ciclo = YEAR(NOW())')
                                ->where('u.id', $user->id)
                ->get();

            $uniqueId = $result->pluck('id')->unique();
            $uniqueFirstName = $result->pluck('first_name')->unique();
            $uniqueLastName = $result->pluck('last_name')->unique();
            $uniqueRole = $result->pluck('role')->unique();
            $uniqueCicloId = $result->pluck('ciclo_id')->unique();
            $uniqueGradoId = $result->pluck('grado_id')->unique()->flatten();
            $uniqueSeccionId = $result->pluck('seccion_id')->unique();
            $uniqueCursoId = $result->pluck('curso_id')->unique();
            
            $uniqueId = $uniqueId->count() > 1 ? $uniqueId : $uniqueId[0];
            $uniqueFirstName = $uniqueFirstName->count() > 1 ? $uniqueFirstName : $uniqueFirstName[0];
            $uniqueLastName = $uniqueLastName->count() > 1 ? $uniqueLastName : $uniqueLastName[0];
            $uniqueRole = $uniqueRole->count() > 1 ? $uniqueRole : $uniqueRole[0];

            $ciclos = [];
            if ($uniqueCicloId->count() > 1) {
                foreach ($uniqueCicloId as $key => $value) {
                    $ciclos[] = $value;
                }
            } else {
                $ciclos[] = $uniqueCicloId[0];
            }

            $grados = [];
            if ($uniqueGradoId->count() > 1) {
                foreach ($uniqueGradoId as $key => $value) {
                    $grados[] = $value;
                }
            } else {
                $grados[] = $uniqueGradoId[0];
            }

            $secciones = [];
            if ($uniqueSeccionId->count() > 1) {
                foreach ($uniqueSeccionId as $key => $value) {
                    $secciones[] = $value;
                }
            } else {
                $secciones[] = $uniqueSeccionId[0];
            }

            $cursos = [];
            if ($uniqueCursoId->count() > 1) {
                foreach ($uniqueCursoId as $key => $value) {
                    $cursos[] = $value;
                }
            } else {
                $cursos[] = $uniqueCursoId[0];
            }

            $uniqueRegister = $result->unique('id')[0];
            $uniqueRegister->id = $uniqueId;
            $uniqueRegister->first_name = $uniqueFirstName;
            $uniqueRegister->last_name = $uniqueLastName;
            $uniqueRegister->role = $uniqueRole;
            $uniqueRegister->ciclo_id = $ciclos;
            $uniqueRegister->grado_id = $grados;
            $uniqueRegister->seccion_id = $secciones;
            $uniqueRegister->curso_id = $cursos;

            return $uniqueRegister;
        }
    }

    public function chatUserContactList(Request $request) {
        try {
            // Obtiene los estudiantes que comparten ciclo, grado, seccion y c
            $fistQuery = DB::table('users as u')
                ->select(
                    'u.id',
                    'u.first_name',
                    'u.last_name',
                    'u.role',
                    'u.online',
                    'u.token_device',
                    'g.nombre as grade',
                    's.letra as section'
                )
                ->join('ficha_inscripciones as fi', 'fi.estudiante_id', '=', 'u.id')
                ->join('notas as n', 'n.ficha_inscripcion_id', '=', 'fi.id')
                ->join('docente_cursos as dc', 'dc.id', '=', 'n.docente_curso_id')
                ->join('cursos as c', 'c.id', '=', 'dc.curso_id')
                ->join('ciclo_grados as cg', 'cg.id', '=', 'fi.ciclo_grado_id')
                ->join('grados as g', 'g.id', '=', 'cg.grado_id')
                ->join('secciones as s', 's.id', '=', 'cg.seccion_id')
                ->where('cg.ciclo_id', $request->cicloId)
                ->whereIn('cg.grado_id', $request->gradoId)
                ->whereIn('cg.seccion_id', $request->seccionId)
                ->whereIn('c.id', $request->cursoId)
                ->where('u.id', '!=', $request->id);

            // Obtiene los catedraticos que comparten ciclo, grado, seccion y cursos y concatena a los estudiantes
            $userContactsList = DB::table('users as u')
                ->select(
                    'u.id',
                    'u.first_name',
                    'u.last_name',
                    'u.role',
                    'u.online',
                    'u.token_device',
                    'g.nombre as grade',
                    's.letra as section'
                )
                ->join('docente_cursos as dc', 'dc.user_id', '=', 'u.id')
                ->join('cursos as c', 'c.id', '=', 'dc.curso_id')
                ->join('ciclo_grados as cg', 'cg.id', '=', 'dc.ciclo_grado_id')
                ->join('grados as g', 'g.id', '=', 'cg.grado_id')
                ->join('secciones as s', 's.id', '=', 'cg.seccion_id')
                ->where('cg.ciclo_id', $request->cicloId)
                ->whereIn('cg.grado_id', $request->gradoId)
                ->whereIn('cg.seccion_id', $request->seccionId)
                ->whereIn('c.id', $request->cursoId)
                ->where('u.id', '!=', $request->id)
                ->union($fistQuery)
                ->get();

            if (!$userContactsList) {
                throw new \Exception('Error al obtener el listado de contactos');
            }

            $this->result = true;
            $this->message = 'listado de contactos';
            $this->records = $userContactsList;
            $this->statusCode = 200;
            
        } catch (\Exception $th) {
            $this->result = false;
            $this->message = env('APP_DEBUG')
                ? $th->getMessage()
                : 'Por el momento no es posible acceder al sistema.';
            $this->statusCode = 400;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function userChatStatus(Request $request) {
        try {
            $this->validate($request, [
                'id' => 'required|int',
                'online' => 'required|Boolean'
            ]);

            $user = User::find($request->id);
            $user->online = $request->online;
            $updatedUser = $user->save();

            if (!$updatedUser) {
                throw new \Exception('Ha ocurrido un error al actualizar el estado del usuario');
            }

            $this->result = true;
            $this->message = 'Estado del usuario actualizado';
            $this->records = ['id' => $user->id, 'online' => $user->online];
            $this->statusCode = 200;
            
        } catch (\Exception $th) {
            $this->result = false;
            $this->message = env('APP_DEBUG')
                ? $th->getMessage()
                : 'Ha ocurrido un error.';
            $this->statusCode = 400;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function uploadChatImage(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'from' => 'required|numeric',
                'to' => 'required|numeric',
                'upload_image' => 'required|file|mimes:jpeg,png,bmp,gif'
            ]);

            if($validator->fails()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Parametros incorrectos';
                $this->records    = [];
                return;
            }

            $from = (int) $request->input('from');
            $to = (int) $request->input('to');
            $image = $request->file('upload_image');
            $fileUploadHandler = new FileUploadHandler();

            if($image->getSize() > $fileUploadHandler->maxFileSize()) {
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'El tamaño máximo permitido para un archivo es de 10MB';
                $this->records    = [];
                return;
            }

            $partialDirectory = env('FILE_DIRECTORY') . '/' . env('CHAT_DIRECTORY');
            $partialDirectory .= '/' . $from . '-' . $to;
            $uploadedFile = $fileUploadHandler->upload($partialDirectory, $image);

            if(!$uploadedFile) {
                $this->statusCode = 400;
                $this->result = false;
                $this->message = 'Ha ocurrido un error al subir la imagen, inténtelo más tarde';
                $this->records = [];
                return;
            }

            $uploadedFilePath = $fileUploadHandler->uploadedFilePath();
            $fullImagePath = env('DO_SPACES_ENDPOINT_CDN') . '/' . $uploadedFilePath;

            DB::beginTransaction();
            $newMessage = new Message();
            $newMessage->fill(['from' => $from, 'to' => $to, 'content' => $fullImagePath, 'type' => 'image']);
            $savedMessage = $newMessage->save();

            if(!$savedMessage) {
                DB::rollback();
                $this->statusCode = 400;
                $this->result     = false;
                $this->message    = 'Ha ocurrido un error al almacenar la imagen.';
                $this->records    = [];
            }
            
            DB::commit();
            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'Imagen enviada correctamente.';
            $this->records    = $newMessage;
        } catch (\Exception $e) {
            DB::rollback();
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

    // METODOS DE LA PARTE MOVIL UTILIZADOS POR LA WEB
    public function loggedInUserChatWeb(Request $request)
    {
        try {
            $id = Auth::user()->id;
            
            if(is_numeric($id) && $id == (int)$id) {
                $user = User::find($id);
                $loggedInUser = $this->getUserChatInformation($user);
            } else {
                throw new \Exception("Parametros incorrectos");
            }

            if(!$loggedInUser){
                throw new \Exception("No existe el user");
            }

            $this->result = true;
            $this->message = 'user conectado';
            $this->records = $loggedInUser;
            $this->statusCode = 200;
        } catch (\Exception $th) {
            $this->result = false;
            $this->message = env('APP_DEBUG')
                ? $th->getMessage()
                : 'Por el momento no es posible acceder al sistema.';
            $this->statusCode = 400;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }
}
