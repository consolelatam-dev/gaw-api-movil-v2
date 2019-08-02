<?php

namespace App\Http\Controllers;

use App\Http\Requests\SolicitudCredencialesAsignarUsuarioRequest;
use App\Http\Requests\SolicitudCredencialesRequest;
use App\Mail\SolicitudCredenciales as EmailSolictudCredencial;
use App\SolicitudCredenciales;
use App\User;
use Carbon\Carbon;
use Datatables;
use Hashids;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Mail;
use ReCaptcha\ReCaptcha;

class SolicitudCredencialesController extends Controller
{
    private $result     = false;
    private $message    = "";
    private $records    = array();
    private $statusCode = 200;

    public function show($idsolicitud)
    {
        try {

            $id                 = Hashids::decode($idsolicitud)[0];
            $consultarSolicitud = SolicitudCredenciales::find($id);

            if ($consultarSolicitud) {
                $this->result     = true;
                $this->message    = "Su solicitud fue entregada en admistración exitosamente";
                $this->records    = $consultarSolicitud;
                $this->statusCode = 200;
            } else {
                \DB::rollback();
                $this->result     = false;
                $this->message    = "No se pudo crear su solicitud";
                $this->statusCode = 200;
            }
        } catch (Exception $e) {
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
            $this->statusCode = 200;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];

            return response()->json($response, $this->statusCode);
        }
    }

    public function getSolicitudes(Request $request)
    {

        //\DB::statement(\DB::raw('set @rownum=0'));
        $solicitud = SolicitudCredenciales::with('usuarioasignado', 'usuarioresolvio')->where('estado', $request->estado)->orderBy('id', 'asc')->get();

        $datatables = Datatables::of($solicitud)
            ->addColumn('tipo_usuario', function ($tipo) {
                return ($tipo->tipousuario == 1 ? "Estudiante" : "Encargado");
            })
            ->addColumn('nombre_completo', function ($nombre) {
                return $nombre->first_name . " " . $nombre->last_name;
            })
            ->addColumn('usuarioresolvio', function ($usuario) {

                return (!empty($usuario->usuarioresolvio) ? $usuario->usuarioresolvio->nombre_completo : "N/T");
            })
            ->addColumn('usuarioasignado', function ($usuario) {
                return (!empty($usuario->usuarioasignado) ? $usuario->usuarioasignado->nombre_completo : "N/T");
            })
            ->addColumn('action', function ($tipo) {
                $uuid        = Hashids::encode($tipo->id);
                $seguimiento = '';
                switch ($tipo->estado) {
                    case 1:
                        $seguimiento = '<a class="btn btn-success push-5-r push-10 btn-dar_seguimiento"  title="Dar seguimiento a solicitud"  data-idregistro="' . $uuid . '"><i class="fa fa-send"></i></a>';
                        break;
                    case 3:
                        $seguimiento = '<a class="btn btn-info push-5-r push-10 btn-dar_seguimiento" title="Volver a dar segumiento a solicitud" data-idregistro="' . $uuid . '"><i class="fa fa-send"></a></a>';
                        break;
                    case 4:
                        $seguimiento = '<a class="btn btn-warning push-5-r push-5 btn-ver-segumiento" title="Ver seguimiento solicitud" data-idregistro="' . $uuid . '"><i class="fa fa-list"></i></a>';
                        break;
                }
                return $seguimiento;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
        }
        return $datatables->make(true);
    }

    public function CrearSolicitud(SolicitudCredencialesRequest $request)
    {
        try {
            \DB::beginTransaction();
            $codigo = strtoupper(str_random(4));

            $fn   = ucfirst($request->first_name);
            $ln   = ucfirst($request->last_name);
            $mesc = Carbon::now()->format('m');
            $diac = Carbon::now()->format('d');

            $response = $request->input('g-recaptcha-response');
            $remoteip = $_SERVER['REMOTE_ADDR'];
            $secret   = env('RECAPTCHA_SECRET');

            $recaptcha = new ReCaptcha($secret);
            $resp      = $recaptcha->verify($response, $remoteip);
            if ($resp->isSuccess()) {
                $codigo_solicitud = $fn[0] . "" . $mesc . "" . $codigo . "" . $ln[0] . "" . $diac;

                $data = [
                    'codigo' => $codigo_solicitud,
                ];

                $nuevasolicitud = SolicitudCredenciales::create([
                    'estado'             => 0,
                    'codigo_solicitud'   => $codigo_solicitud,
                    'tipousuario'        => $request->tipousuario,
                    'first_name'         => $request->first_name,
                    'last_name'          => $request->last_name,
                    'email'              => $request->email_solicitud,
                    'fecha_nacimiento'   => Carbon::createFromFormat('d-m-Y', $request->fecha_nacimiento)->format('Y-m-d'),
                    'telefonos'          => $request->telefonos,
                    'identificacion'     => $request->identificacion,
                    'estado'             => 1,
                    'comentario_usuario' => $request->comentario_usuario,
                    'comentario_admin'   => $request->comentario_admin,
                ]);

                if ($nuevasolicitud) {
                    \DB::commit();
                    $this->result     = true;
                    $this->message    = "Su solicitud fue entregada en admistración exitosamente";
                    $this->records    = $nuevasolicitud;
                    $this->statusCode = 200;
                } else {
                    \DB::rollback();
                    $this->result     = false;
                    $this->message    = "No se pudo crear su solicitud";
                    $this->statusCode = 200;
                }
            } else {
                \DB::rollback();
                $this->result     = false;
                $this->message    = "El captcha es incorrecto !";
                $this->statusCode = 200;
            }

            /*Mail::to($usuario->email, $request->first_name)
            ->send(new CajaEmail($data));*/
            //$fecha_nacimiento = empty($request->fecha_nacimiento) ? $registro->fecha_nacimiento : Carbon::createFromFormat('d-m-Y', $request->fecha_nacimiento)->format('Y-m-d');
        } catch (Exception $e) {
            \DB::rollback();
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
            $this->statusCode = 200;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];

            return response()->json($response, $this->statusCode);
        }
    }

    public function editarSolicitud(SolicitudCredencialesRequest $request, $idsolicitud)
    {
        try {
            \DB::beginTransaction();

            $id        = Hashids::decode($idsolicitud)[0];
            $solicitud = SolicitudCredenciales::find($id);
            if ($solicitud) {
                $fecha_nacimiento = empty($request->fecha_nacimiento) ? $solicitud->fecha_nacimiento : Carbon::createFromFormat('d-m-Y', $request->fecha_nacimiento)->format('Y-m-d');
                $updateSolicitud  = $solicitud->update([
                    'tipousuario'        => $request->tipousuario,
                    'first_name'         => $request->first_name,
                    'last_name'          => $request->last_name,
                    'email'              => $request->email,
                    'telefonos'          => $request->telefonos,
                    'estado'             => 3,
                    'fecha_nacimiento'   => $fecha_nacimiento,
                    'comentario_usuario' => $request->comentario_usuario,
                ]);
                if ($updateSolicitud) {
                    \DB::commit();
                    $this->result     = true;
                    $this->message    = "Sus datos se modificaron correctamente !";
                    $this->records    = $solicitud;
                    $this->statusCode = 200;
                } else {
                    \DB::rollback();
                    $this->result     = false;
                    $this->message    = "No se pudieron modificar sus datos ";
                    $this->statusCode = 200;
                }
            } else {
                \DB::rollback();
                $this->result     = false;
                $this->message    = "No existe la solicitud";
                $this->records    = $solicitud;
                $this->statusCode = 200;
            }
        } catch (Exception $e) {
            \DB::rollback();
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
            $this->statusCode = 200;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];

            return response()->json($response, $this->statusCode);
        }
    }

    public function asignarPasswordAUsuarioSolicito(SolicitudCredencialesAsignarUsuarioRequest $request)
    {
        try {
            \DB::beginTransaction();
            $solicitudCredencialConsulta = SolicitudCredenciales::where('codigo_solicitud', $request->codigo_solicitud)->first();

            if ($solicitudCredencialConsulta) {
                $user = User::find($solicitudCredencialConsulta->usuario_asignado);

                if (!empty($user)) {
                    if (!empty($user->password)) {
                        $updatedUser = $user->update([
                            'password' => \Hash::make($request->password),
                        ]);

                        if ($updatedUser) {
                            $solicitudCredencialConsulta->update([
                                'estado' => 5,
                            ]);
                            \DB::commit();
                            $this->result     = true;
                            $this->message    = "Se asigno correctamente su usuario " . $user->nombre_completo;
                            $this->statusCode = 200;
                        } else {
                            \DB::rollback();
                            $this->result     = false;
                            $this->message    = "No se pudo asignar la contraseña";
                            $this->statusCode = 200;
                        }
                    } else {
                        \DB::rollback();
                        $this->result     = false;
                        $this->message    = "El usuario ya tiene asignado una contraseña. Si usted no la asigno comuniquese con administración";
                        $this->statusCode = 200;
                    }
                } else {
                    \DB::rollback();
                    $this->result     = false;
                    $this->message    = "No existe el usuario";
                    $this->statusCode = 200;
                }
            } else {
                \DB::rollback();
                $this->result     = false;
                $this->message    = "No se encontro ninguna solicitud";
                $this->statusCode = 200;
            }

        } catch (Exception $e) {
            \DB::rollback();
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
            $this->statusCode = 200;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];

            return response()->json($response, $this->statusCode);
        }

    }

    public function resolverSolicitud(Request $request)
    {
        try {
            \DB::beginTransaction();

            $id                = Hashids::decode($request->idsolicitud)[0];
            $idusuarioasignar  = Hashids::decode($request->idusuarioasignar)[0];
            $idusuarioresolvio = $request->user()->id;
            $solicitud         = SolicitudCredenciales::find($id);
            if ($solicitud) {
                switch ($request->estadosolicitud) {
                    case 2:
                        $updateSolicitud = $solicitud->update([
                            'usuario_resolvio' => $idusuarioresolvio,
                            'estado'           => 2,
                            'comentario_admin' => (!empty($request->comentario_admin) ? $request->comentario_admin : "Por favor especifique más detalles en su comentario , nombre de un hijo, etc . " . $solicitud->first_name),
                        ]);
                        if ($updateSolicitud) {
                            \DB::commit();
                            $this->result     = true;
                            $this->message    = "Se informo un comentario al usuario";
                            $this->statusCode = 200;
                        } else {
                            \DB::rollback();
                            $this->result     = false;
                            $this->message    = "No se pudo comentar al usuario";
                            $this->statusCode = 200;
                        }

                        break;
                    case 4:
                        $updateSolicitud = $solicitud->update([
                            'usuario_asignado' => $idusuarioasignar,
                            'usuario_resolvio' => $idusuarioresolvio,
                            'estado'           => 3,
                            'comentario_admin' => (!empty($request->comentario_admin) ? $request->comentario_admin : "Se le dio un usuario correctamente " . $solicitud->first_name),
                        ]);

                        if ($updateSolicitud) {
                            \DB::commit();
                            $usuario = User::find($solicitud->usuario_asignado);
                            Mail::to($usuario->email, $usuario->nombre_completo)
                                ->send(new EmailSolictudCredencial($solicitud->codigo_solicitud));

                            $this->result     = true;
                            $this->message    = "Se asigno el usuario exitosamente";
                            $this->statusCode = 200;
                        } else {
                            \DB::rollback();
                            $this->result     = false;
                            $this->message    = "No se pudo asignar el usuario";
                            $this->statusCode = 200;
                        }
                        /* Mail::to($usuario->email, $usuario->first_name)
                        ->send(new CajaEmail($data));*/
                        break;
                    case 6:
                        $updateSolicitud = $solicitud->update([
                            'usuario_resolvio' => $idusuarioresolvio,
                            'estado'           => 4,
                            'comentario_admin' => (!empty($request->comentario_admin) ? $request->comentario_admin : "Estimado " . $solicitud->first_name . "Lamentamos informarle que su solicitud fue rechazada."),
                        ]);

                        if ($updateSolicitud) {
                            \DB::commit();
                            $this->result     = true;
                            $this->message    = "Se anulo la solicitud exitosamente";
                            $this->statusCode = 200;
                        } else {
                            \DB::rollback();
                            $this->result     = false;
                            $this->message    = "No se pudo anular la solicitud";
                            $this->statusCode = 200;
                        }
                        break;
                }

            } else {
                \DB::rollback();
                $this->result     = false;
                $this->message    = "No existe la solicitud";
                $this->statusCode = 200;
            }

        } catch (Exception $e) {
            \DB::rollback();
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
            $this->statusCode = 200;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];

            return response()->json($response, $this->statusCode);
        }

    }

    public function BuscarCoincidenciasEnUsuarios(Request $request, $idhash)
    {
        try {
            $id                 = Hashids::decode($idhash)[0];
            $consultarSolicitud = SolicitudCredenciales::find($id);

            $rolbusqueda = (($consultarSolicitud->tipousuario == 1) ? 5 : 6);

            $buscarUsuarios = User::whereRaw('(first_name  = ? OR last_name = ? OR  telefonos = ? OR cui = ?  OR carnet = ?  OR email = ? ) AND role = ?', [$consultarSolicitud->first_name, $consultarSolicitud->last_name, $consultarSolicitud->telefonos, $consultarSolicitud->identificacion, $consultarSolicitud->identificacion, $consultarSolicitud->email, $rolbusqueda])->orderBy('first_name', 'asc')->take(10)->get();

            $arr_return = $this->PaginarColecciones($request, collect($buscarUsuarios)->toArray());
            if (count($arr_return) > 0) {
                $this->result     = true;
                $this->message    = "Su solicitud fue entregada en admistración exitosamente";
                $this->records    = $arr_return;
                $this->statusCode = 200;
            } else {
                $this->result     = false;
                $this->message    = "No se pudo crear su solicitud";
                $this->statusCode = 200;
            }
        } catch (Exception $e) {
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
            $this->statusCode = 200;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];

            return response()->json($response, $this->statusCode);
        }
    }

    public function buscarEstudiantesXFiltros(Request $request)
    {
        try {
            $rolbusqueda = (($request->tipousuario == 1) ? 5 : 6);
            $busqueda    = array();
            switch ($request->tipobusqueda) {
                case 1:
                    $busqueda = User::whereRaw('(cui = ?  OR carnet = ?) AND role = ?', [$request->busqueda, $request->busqueda, $rolbusqueda])->get();
                    //$busqueda = User::where('cui',$request->busqueda)->where('role',$rolbusqueda)->orWhere('carnet',$request->busqueda)->get();
                    break;
                case 2:
                    $busqueda = User::where('email', $request->busqueda)->where('role', $rolbusqueda)->get();
                    break;
                case 3:
                    $busqueda = User::where(\DB::raw("CONCAT(last_name,' ',first_name)"), "LIKE", "%" . $request->busqueda . "%")->where('role', $rolbusqueda)->get();
                    break;
            }

            $arr_return = $this->PaginarColecciones($request, collect($busqueda)->toArray());
            if (count($arr_return) > 0) {
                $this->result     = true;
                $this->message    = "Usuarios encontrados con exito  !";
                $this->records    = $arr_return;
                $this->statusCode = 200;
            } else {
                $this->result  = false;
                $this->message = "No se encontro ningún resultado en la busqueda!";
            }
        } catch (Exception $e) {
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
            $this->statusCode = 200;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];

            return response()->json($response, $this->statusCode);
        }
    }

    public function PaginarColecciones($request, $colleccion)
    {
        $page    = (!empty($request['page']) ? $request['page'] : 1);
        $perPage = 10; //numero de pagina
        $offset  = ($page * $perPage) - $perPage;

        return new LengthAwarePaginator(
            array_slice($colleccion, $offset, $perPage, true),
            count($colleccion),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }

    public function consultarProcesoSolicitud(Request $request)
    {
        try {
            $solicitud = SolicitudCredenciales::where('email', $request->email)->first();
            if ($solicitud) {
                switch ($solicitud->estado) {
                    case 1:
                        $this->records = [
                            'estado' => $solicitud->estado,
                        ];
                        break;
                    case 2:
                        $this->records = [
                            'id'                 => $solicitud->idhash,
                            'tipousuario'        => $solicitud->tipousuario,
                            'first_name'         => $solicitud->first_name,
                            'last_name'          => $solicitud->last_name,
                            'email'              => $solicitud->email,
                            'fecha_nacimiento'   => Carbon::createFromFormat('Y-m-d', $solicitud->fecha_nacimiento)->format('d-m-Y'),
                            'telefonos'          => $solicitud->telefonos,
                            'identificacion'     => $solicitud->identificacion,
                            'estado'             => $solicitud->estado,
                            'comentario_usuario' => $solicitud->comentario_usuario,
                            'comentario_admin'   => $solicitud->comentario_admin,
                        ];
                        break;
                    case 3:
                        $this->records = [
                            'estado' => $solicitud->estado,
                        ];
                        break;
                    case 4:
                        $this->records = [
                            'estado'           => $solicitud->estado,
                            'email'            => $solicitud->email,
                            'comentario_admin' => $solicitud->comentario_admin,
                        ];
                        break;
                    case 5:
                        $this->records = [
                            'estado'           => $solicitud->estado,
                            'comentario_admin' => $solicitud->comentario_admin,
                        ];
                        break;
                    case 6:
                        $this->records = [
                            'estado'           => $solicitud->estado,
                            'comentario_admin' => $solicitud->comentario_admin,
                        ];
                        break;
                }

                $this->result     = true;
                $this->message    = "Se consulto correctamente el estado de la solicitud";
                $this->statusCode = 200;
            } else {
                $this->result     = false;
                $this->message    = "No se consulto el estado de la solicitud";
                $this->statusCode = 200;
            }
        } catch (Exception $e) {
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
            $this->statusCode = 200;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];

            return response()->json($response, $this->statusCode);
        }

    }

}
