<?php

namespace App\Http\Controllers;

use App\FichaInscripciones;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\UserRequestStore;
use App\Http\Requests\UserRequestStoreAdmin;
use App\Http\Requests\UserRequestStoreParent;
use App\Http\Requests\UserRequestStoreStudent;
use App\Http\Requests\UserRequestUpdate;
use App\Http\Requests\DeleteParentFromStudentRequest;
use App\Http\Requests\AssocStudentFromParentsRequest;
use App\Mail\SolicitarPassword as SolicitarPassword;
use App\repositories\RecuperacionesRepository;
use App\User;
use Auth;
use Carbon\Carbon;
use Datatables;
use Hashids;
use Illuminate\Http\Request;
use Mail;
use App\UserParents;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private $message    = '';
    private $result     = false;
    private $records    = array();
    private $statusCode = 500;
    private $RecuperacionesRepository;

    public function __construct(RecuperacionesRepository $recuperaciones)
    {
        $this->RecuperacionesRepository = $recuperaciones;
    }

    public function index()
    {
        try
        {
            $registros = User::all();
            if ($registros->isEmpty()) {
                $this->message    = 'No existen registros.';
                $this->result     = false;
                $this->statusCode = 200;
            } else {
                $this->records    = $registros;
                $this->message    = 'Consulta satisfactoria.';
                $this->result     = true;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function show($id)
    {
        try
        {
            $registro = User::with('hijos', 'encargado', 'fichas')->find(Hashids::decode($id))[0];
            if (!$registro) {
                $this->message    = 'No existe registro.';
                $this->result     = false;
                $this->statusCode = 200;
            } else {
                $registro->fecha_nacimiento = Carbon::createFromFormat('Y-m-d', $registro->fecha_nacimiento)->format('d-m-Y');
                $this->records              = $registro;
                $this->message              = 'Consulta satisfactoria.';
                $this->result               = true;
                $this->statusCode           = 200;
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequestStore $request)
    {
        try
        {
            \DB::beginTransaction();

            $subio  = false;
            $nombre = '';

            if (!(empty($request->foto))) {
                $temp    = $request->foto;
                $destino = public_path() . '/usuarios';
                $nombre  = str_random(6) . $temp->getClientOriginalName();
                $subio   = $temp->move($destino, $nombre);
            }

            $nuevoRegistro = new User();
            $nuevoRegistro->fill($request->all());
            $nuevoRegistro->password         = \Hash::make($request->password);
            $nuevoRegistro->fecha_nacimiento = Carbon::createFromFormat('d-m-Y', $request->fecha_nacimiento)->format('Y-m-d');
            $nuevoRegistro->foto             = $subio ? $nombre : $nombre;
            $nuevoRegistro->save();

            if (!$nuevoRegistro) {
                throw new \Exception("No fue posible almacenar el registro.");
            } else {
                \DB::commit();
                $this->records    = $nuevoRegistro;
                $this->message    = 'El registro se almaceno correctamente.';
                $this->result     = true;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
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
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserRequestUpdate $request, $id)
    {
        try
        {
            \DB::beginTransaction();

            $registro = User::find(Hashids::decode($id))[0];

            if ($registro) {
                $subio  = false;
                $nombre = '';

                if (!(empty($request->foto))) {
                    $temp    = $request->foto;
                    $destino = public_path() . '/usuarios';
                    $nombre  = str_random(6) . $temp->getClientOriginalName();
                    $subio   = $temp->move($destino, $nombre);

                    $foto = 'usuarios/' . $registro->foto;
                    if (is_file($foto)) {
                        unlink($foto);
                    }

                }

                $fecha_nacimiento = empty($request->fecha_nacimiento) ? $registro->fecha_nacimiento : Carbon::createFromFormat('d-m-Y', $request->fecha_nacimiento)->format('Y-m-d');

                $registro->municipio_id = $request->input('municipio_id', $registro->municipio_id);
                $registro->user_id      = $request->input('user_id', $registro->user_id);
                $registro->first_name   = $request->input('first_name', $registro->first_name);
                $registro->last_name    = $request->input('last_name', $registro->last_name);
                $registro->email        = empty($request->email) ? (unset) $request->email : (!empty($request->email) ? $request->email : $registro->email);
                if ($request->has('password') && $request->password != "") {
                    $registro->password = \Hash::make($request->password);
                }

                $registro->fecha_nacimiento = $fecha_nacimiento;
                $registro->telefonos        = $request->input('telefonos', $registro->telefonos);
                $registro->direccion        = $request->input('direccion', $registro->direccion);
                $registro->cui              = $request->input('cui', $registro->cui);
                $registro->no_igss          = $request->input('no_igss', $registro->no_igss);
                $registro->foto             = $subio ? $nombre : $registro->foto;
                $registro->genero           = $request->input('genero', $registro->genero);
                $registro->religion         = $request->input('religion', $registro->religion);
                $registro->datos_varios     = $request->input('datos_varios', $registro->datos_varios);
                $registro->role             = $request->input('role', $registro->role);
                $registro->disciplina_tempt = (empty($request->input('disciplina_tempt')) ? 0 : 1);
                $registro->carnet           = $request->input('carnet', $registro->carnet);
                $registro->save();

                if (!$registro) {
                    throw new \Exception("No fue posible editar el registro.");
                } else {
                    \DB::commit();
                    $this->records    = $registro;
                    $this->message    = 'El registro se edito correctamente.';
                    $this->result     = true;
                    $this->statusCode = 200;
                }
            } else {
                \DB::rollback();
                $this->statusCode = 422;
                $this->message    = 'No existe el registro consultado';
                $this->result     = false;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function destroy($id)
    {
        try
        {

            $idusuario = Hashids::decode($id)[0];
            \DB::beginTransaction();

            $registro = User::find($idusuario);
            if ($registro->role == 1 || $registro->role == 2) {
                //administradores y secretarias
                $consregistrado = User::with('cajas_usuario', 'reportefichasextendidasporusuario')->find($idusuario);
                if (empty($consregistrado->cajas_usuario) && count($consregistrado->reportefichasextendidasporusuario) <= 0) {
                    $foto = 'usuarios/' . $consregistrado->foto;
                    if (is_file($foto)) {
                        unlink($foto);
                    }

                    $consregistrado->delete();
                    \DB::commit();
                    $this->message    = 'Usuario eliminado  correctamente.';
                    $this->result     = true;
                    $this->statusCode = 200;
                } else {
                    \DB::rollback();
                    $this->message    = 'El usuario no se puede eliminar. Puede que haya registrado estudiantes o posee una caja.';
                    $this->result     = false;
                    $this->statusCode = 200;
                }
            } else if ($registro->role == 3) {
                //docentes..
                $consregistrado = User::find($idusuario); //falta definirle roles
                $consregistrado->delete();
                \DB::commit();
                $this->message    = 'Usuario eliminado  correctamente.';
                $this->result     = true;
                $this->statusCode = 200;

            } else if ($registro->role == 5) {
                $consregistrado = User::with('fichas')->find($idusuario);
                if (count($consregistrado->fichas) <= 0) {
                    $foto = 'usuarios/' . $consregistrado->foto;
                    if (is_file($foto)) {
                        unlink($foto);
                    }

                    $consregistrado->delete();
                    \DB::commit();
                    $this->message    = 'Estudiante eliminado  correctamente.';
                    $this->result     = true;
                    $this->statusCode = 200;
                } else {
                    \DB::rollback();
                    $this->message    = 'El Estudiante no se puede eliminar. Puede que ya este ingcrito en el sistema.';
                    $this->result     = false;
                    $this->statusCode = 200;
                }
            } else if ($registro->role == 6) {
                $consregistrado = User::where('user_id', $registro->id)->get();
                if ($consregistrado->count() <= 0) {

                    $foto = 'usuarios/' . $registro->foto;
                    if (is_file($foto)) {
                        unlink($foto);
                    }

                    $registro->delete();
                    \DB::commit();
                    $this->message    = 'Encargado  eliminado  correctamente.';
                    $this->result     = true;
                    $this->statusCode = 200;
                } else {
                    \DB::rollback();
                    $this->message    = 'El encargado no se puede eliminar. Puede que ya haya alumnos registrados con su usuario.';
                    $this->result     = false;
                    $this->statusCode = 200;
                }

            }

            /*if(!$registro)
        {
        \DB::rollback();
        $this->message = 'No existe registro.';
        $this->result = false;
        $this->statusCode = 422;
        }
        else
        {
        $foto = 'usuarios/'.$registro->foto;
        if(is_file($foto))
        unlink($foto);

        $registro->delete();
        \DB::commit();
        $this->message = 'Registro eliminado correctamente.';
        $this->result = true;
        $this->statusCode = 200;
        }*/
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 404;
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeUserSystem(UserRequestStoreAdmin $request)
    {
        try
        {
            \DB::beginTransaction();

            $subio  = false;
            $nombre = '';

            if (!(empty($request->foto))) {
                $temp    = $request->foto;
                $destino = public_path() . '/usuarios';
                $nombre  = str_random(6) . $temp->getClientOriginalName();
                $subio   = $temp->move($destino, $nombre);
            }

            $nuevoRegistro = new User();
            $nuevoRegistro->fill($request->all());
            if ($request->has('password') && $request->password != "") {
                $nuevoRegistro->password = \Hash::make($request->password);
            }

            $nuevoRegistro->fecha_nacimiento = Carbon::createFromFormat('d-m-Y', $request->fecha_nacimiento)->format('Y-m-d');
            $nuevoRegistro->foto             = $subio ? $nombre : $nombre;
            $nuevoRegistro->generarCarnetUsuario();
            $nuevoRegistro->save();

            if (!$nuevoRegistro) {
                throw new \Exception("No fue posible almacenar el registro.");
            } else {
                \DB::commit();
                $this->records    = $nuevoRegistro;
                $this->message    = 'El registro se almaceno correctamente.';
                $this->result     = true;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function storeUserStudent(UserRequestStoreStudent $request)
    {
        try
        {
            \DB::beginTransaction();
            $nuevoRegistro = new User();
            $nuevoRegistro->fill($request->all());
            $nuevoRegistro->email            = (empty($request->email) || $request->email == "") ? null : $request->email;
            $nuevoRegistro->fecha_nacimiento = Carbon::createFromFormat('d-m-Y', $request->fecha_nacimiento)->format('Y-m-d');
            $nuevoRegistro->generarCarnetUsuario();
            $nuevoRegistro->role             = 5;
            $nuevoRegistro->save();

            if (!$nuevoRegistro) {
                throw new \Exception("No fue posible almacenar el registro.");
            } else {
                \DB::commit();
                $this->records    = $nuevoRegistro;
                $this->message    = 'El registro se almaceno correctamente.';
                $this->result     = true;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function storeUserParent(UserRequestStoreParent $request)
    {
        try
        {
            \DB::beginTransaction();

            $fecha_nacimiento = empty($request->fecha_nacimiento) ? '1969-12-01' : Carbon::createFromFormat('d-m-Y', $request->fecha_nacimiento)->format('Y-m-d');

            $nuevoRegistro = new User();
            $nuevoRegistro->fill($request->all());
            $nuevoRegistro->email            = (empty($request->email) || $request->email == "") ? null : $request->email;
            $nuevoRegistro->fecha_nacimiento = $fecha_nacimiento;
            $nuevoRegistro->role             = 6;
            $nuevoRegistro->save();

            if (!$nuevoRegistro) {
                throw new \Exception("No fue posible almacenar el registro.");
            } else {
                \DB::commit();
                $this->records    = $nuevoRegistro;
                $this->message    = 'El registro se almaceno correctamente.';
                $this->result     = true;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function actualizarInformacionPorusuarios(Request $request, $id)
    {
        try {
            \DB::beginTransaction();
            $user             = User::find(Hashids::decode($id)[0]);
            $fecha_nacimiento = empty($request->fecha_nacimiento) ? $user->fecha_nacimiento : Carbon::createFromFormat('d-m-Y', $request->fecha_nacimiento)->format('Y-m-d');
            if ($user) {
                $subio = false;
                $foto  = "";
                if (!is_null($request->foto)) {

                    if (!empty($user->foto)) {
                        if (file_exists(public_path() . "/usuarios/" . $user->foto)) {
                            unlink(public_path() . "/usuarios/" . $user->foto);
                        }
                    }

                    $temp    = $request->foto;
                    $destino = public_path() . '/usuarios';
                    $foto    = str_random(6) . $temp->getClientOriginalName();
                    $subio   = $temp->move($destino, $foto);
                }
                $actualizado = $user->update([
                    'municipio_id'     => $request->input('municipio_id', $user->municipio_id),
                    'user_id'          => $request->input('user_id', $user->user_id),
                    'first_name'       => $request->input('first_name', $user->first_name),
                    'last_name'        => $request->input('last_name', $user->last_name),
                    'email'            => empty($request->email) ? (unset) $request->email : (!empty($request->email) ? $request->email : $user->email),
                    'fecha_nacimiento' => empty($request->fecha_nacimiento) ? $user->fecha_nacimiento : $fecha_nacimiento,
                    'telefonos'        => $request->input('telefonos', $user->telefonos),
                    'direccion'        => $request->input('direccion', $user->direccion),
                    'cui'              => $request->input('cui', $user->genero),
                    'no_iggs'          => $request->input('no_iggs', $user->no_iggs),
                    'foto'             => $subio ? $foto : $user->foto,
                    'genero'           => $request->input('genero', $user->genero),
                    'disciplina_tempt' => $request->input('disciplina_tempt', $user->disciplina_tempt),
                    /* 'carnet'           => (($user->role < 6) && (is_null($user->carnet) || empty($user->carnet) || $user->carnet == '')) ? $this->generarCarnetUsuario() : $user->carnet, */
                ]);
                if ($actualizado) {
                    \DB::commit();
                    $this->result     = true;
                    $this->message    = "Su información se actualizo correctamente";
                    $this->records    = $user;
                    $this->statusCode = 200;
                } else {
                    \DB::rollback();
                    $this->result     = false;
                    $this->message    = "No se pudo actualizar su información";
                    $this->statusCode = 200;
                }
            } else {
                \DB::rollback();
                $this->result     = false;
                $this->message    = "No existe el usuario";
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->result  = false;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : "Ocurrio un error !";
        } finally {
            return response()->json(array('result' => $this->result,
                'message'                              => $this->message,
                'records'                              => $this->records,
            ), $this->statusCode);

        }
    }

    public function loginAdmin(LoginRequest $request)
    {
        try
        {
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                $cajero = User::where('role', '<', 3)->with('caja')->find(Auth::user()->id);

                if (!empty($cajero->caja)) {
                    if (session()->exists('cajero')) {
                        session()->forget('cajero');
                    }
                    $request->session()->put('cajero', $cajero);
                }

                /*$url = 'http://192.168.1.4:8080/gawadmin/public/accesocliente';
                //$url = 'http://gaw.xecasoft.com/test';

                $parametros = array(
                'url' => $request->url,
                'email' => Auth::user()->email
                );

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $parametros);
                $result = curl_exec($ch);
                curl_close($ch);

                $result_arr = json_decode($result, true);
                $resultado = $result_arr['message'];

                dd($resultado);
                $json = file_get_contents($url);
                $array = json_decode($json, true);

                if(!$url_gaw)
                {
                \Log::info("Ocurrio un error guardando el acceso del del cliente al sistema @ " . \Carbon\Carbon::now());
                }
                else
                {

                }*/

                $this->statusCode = 200;
                $this->records    = Auth::user();
                $this->message    = 'Autenticado exitosamente';
                $this->result     = true;
            } else {
                $this->statusCode = 200;
                $this->message    = 'Datos incorrectos';
                $this->result     = false;
            }
        } catch (\Exception $e) {
            $this->statusCode = 200;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->result     = false;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function logoutAdmin()
    {
        Auth::logout();
        session()->flush();
        return \Redirect::to("/");
    }

    public function usuariosXrol($rol)
    {
        try
        {
            $usuarios = User::where('role', '=', $rol)->get();
            if ($usuarios->count() > 0) {
                $this->statusCode = 200;
                $this->message    = "Se realizo exitosamente la consulta";
                $this->result     = true;
                $this->records    = $usuarios;
            } else {
                throw new \Exception("No se realizo la consulta");

            }
        } catch (\Exception $e) {
            $this->statusCode = 200;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->result     = false;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function getAdmin(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        $users = User::select(
            \DB::raw("@rownum  := @rownum  + 1 AS rownum,CONCAT(users.last_name,' ', users.first_name) as nombrecompleto"),
            'id',
            'first_name',
            'last_name',
            'telefonos',
            'email',
            'direccion'
        )
            ->where('role', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        $datatables = Datatables::of($users)
            ->addColumn('nombrecompleto', function ($admin) {
                return $admin->nombrecompleto;
            })
            ->addColumn('action', function ($admin) {
                $uuid     = Hashids::encode($admin->id);
                $editar   = '<a class="btn btn-info push-5-r push-10 btn-editar" href="#modal-editar" data-toggle="modal" data-idregistro="' . $uuid . '"><i class="fa fa-pencil"></i></a>';
                $eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar" href="#modal-eliminar" data-toggle="modal" data-idregistro="' . $uuid . '"><i class="fa fa-times"></i></a>';
                return $editar . " " . $eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);

            $datatables->filterColumn('nombrecompleto', 'whereRaw', "CONCAT(users.last_name,' ', users.first_name) LIKE ?", ["%{$keyword}%"]);
        }
        return $datatables->make(true);

    }
    public function getEstudiantes(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        $users = User::select(
            \DB::raw("@rownum := @rownum + 1 AS rownum,CONCAT(users.last_name,' ', users.first_name) as nombrecompleto"),
            'id',
            'first_name',
            'last_name',
            'telefonos',
            'email',
            'direccion'
        )->where('role', '=', 5)
            ->orderBy('created_at', 'DESC');

        $datatables = Datatables::of($users)
            ->addColumn('nombrecompleto', function ($admin) {
                return $admin->nombrecompleto;
            })
            ->addColumn('telefonos', function ($users) {
                return str_replace(',', '<br />', $users->telefonos);
            })
            ->addColumn('action', function ($admin) {
                $uuid     = Hashids::encode($admin->id);
                $editar   = '<a class="btn btn-info push-5-r push-10 btn-editar"  data-idregistro="' . $uuid . '"><i class="fa fa-pencil"></i></a>';
                $eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar" href="#modal-eliminar" data-toggle="modal" data-idregistro="' . $uuid . '"><i class="fa fa-times"></i></a>';
                return $editar . " " . $eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
            $datatables->filterColumn('nombrecompleto', 'whereRaw', "CONCAT(users.last_name,' ', users.first_name) LIKE ?", ["%{$keyword}%"]);
        }
        return $datatables->make(true);
    }

    public function getEstudiantesInscripcion(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        $users = User::select(
            \DB::raw("@rownum := @rownum + 1 AS rownum, CONCAT(users.last_name,' ', users.first_name) as nombrecompleto"),
            'id',
            'first_name',
            'last_name',
            'telefonos',
            'email',
            'direccion'
        )->where('role', '=', 5)->orderBy('created_at', 'desc');

        $datatables = Datatables::of($users)
            ->addColumn('nombrecompleto', function ($admin) {
                return $admin->nombrecompleto;
            })
            ->addColumn('telefonos', function ($admin) {
                return str_replace(',', '<br />', $admin->telefonos);
            })
            ->addColumn('action', function ($admin) {
                $uuid             = Hashids::encode($admin->id);
                $botoninscripcion = '<a class="btn btn-warning push-5-r push-10 btn-inscribir js-tooltip"  data-idregistro="' . $uuid . '" data-toggle="tooltip" data-placement="top" title="Inscribir al estudiante"  data-original-title="Inscribir al alumno"><i class="si si-book-open"></i></a>';
                //$editar = '<a class="btn btn-info push-5-r push-10 btn-editar"  data-idregistro="'.$uuid.'"><i class="fa fa-pencil"></i></a>';
                //$eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar" href="#modal-eliminar" data-toggle="modal" data-idregistro="'.$uuid.'"><i class="fa fa-times"></i></a>';
                return $botoninscripcion; //." ".$editar." ".$eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
            $datatables->filterColumn('nombrecompleto', 'whereRaw', "CONCAT(users.last_name,' ', users.first_name) LIKE ?", ["%{$keyword}%"]);
        }
        return $datatables->make(true);
    }

    public function getEncargados(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        $users = User::select(
            \DB::raw("@rownum := @rownum + 1 AS rownum , CONCAT(users.last_name,' ', users.first_name) as nombrecompleto"),
            'id',
            'first_name',
            'last_name',
            'telefonos',
            'email',
            'direccion'
        )->where('role', 6)->orderBy('created_at', 'desc');

        $datatables = Datatables::of($users)
            ->addColumn('nombrecompleto', function ($users) {
                return $users->nombrecompleto;
            })
            ->addColumn('telefonos', function ($users) {
                return str_replace(',', '<br />', $users->telefonos);
            })
            ->addColumn('action', function ($admin) {
                $uuid     = Hashids::encode($admin->id);
                $editar   = '<a class="btn btn-info push-5-r push-10 btn-editar"  data-idregistro="' . $uuid . '"><i class="fa fa-pencil"></i></a>';
                $eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar"  data-idregistro="' . $uuid . '"><i class="fa fa-times"></i></a>';
                return $editar . " " . $eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
            $datatables->filterColumn('nombrecompleto', 'whereRaw', "CONCAT(users.last_name,' ', users.first_name) LIKE ?", ["%{$keyword}%"]);
        }
        return $datatables->make(true);
    }

    public function getEncargadosInscripcion(Request $request)
    {
        try{
            $search = $request->search;
            $searchEmpty = (($request->search_empty == 0 && $request->has("search_empty")) && $search == '') ? false : true;
            $limit = $request->limit ?: 10;
            $order = $request->order ?: 'DESC';

            $query = User::whereRaw('role = 6 AND (first_name LIKE ? OR last_name LIKE ? OR cui = ? OR telefonos LIKE ?)', ['%'.$search.'%', '%'.$search.'%', $search, '%'.$search.'%'
            ])->orderBy('created_at', $order )
            ->take($limit)
            ->get();
            
            if($query->count() > 0 && $searchEmpty){
                $records = array();
                foreach($query as $key => $value){
                    $cui = $value->cui ?: 'NT';
                    array_push($records, array(
                        'id'                => $value->idhash,
                        'nombrecompleto'    => $value->nombrecompleto,
                        'telefonos'         => str_replace(',', '<br/>', $value->telefonos),
                        'cui'               => $cui,
                        'gender'            => $value->genero,
                        'chooseManager'     => '<label class="css-input css-checkbox css-checkbox-lg css-checkbox-success"><input type="checkbox" class="parent-selected" data-uuid="'.$value->idhash.'" data-name="'.$value->nombrecompleto.'" data-phone="'.$value->telefonos.'" data-cui="'.$cui.'" data-gender="'.$value->genero.'"><span></span><label>',
                        'btnEdit'          => '<a class="btn btn-info push-5-r push-10 btn-edit-parent"   data-uuid="' .$value->idhash.'"><i class="fa fa-pencil"></i></a>'
                    ));
                }
                $this->records    = $records;
                $this->message    = 'Busqueda satisfactoria.';
                $this->result     = true;
                $this->statusCode = 200;
            } else {
                $this->records    = array();
                $this->message    = 'El encargado buscado no existe';
                $this->result     = false;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function getSecretarias(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        $users = User::select(
            \DB::raw("@rownum  := @rownum  + 1 AS rownum,CONCAT(users.last_name,' ', users.first_name) as nombrecompleto"),
            'id',
            'first_name',
            'last_name',
            'telefonos',
            'email',
            'direccion'
        )
            ->where('role', 2)
            ->orderBy('created_at', 'desc')
            ->get();

        $datatables = Datatables::of($users)
            ->addColumn('nombrecompleto', function ($users) {
                return $users->nombrecompleto;
            })
            ->addColumn('action', function ($admin) {
                $uuid     = Hashids::encode($admin->id);
                $editar   = '<a class="btn btn-info push-5-r push-10 btn-editar"   data-idregistro="' . $uuid . '"><i class="fa fa-pencil"></i></a>';
                $eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar" href="#modal-eliminar" data-toggle="modal" data-idregistro="' . $uuid . '"><i class="fa fa-times"></i></a>';
                return $editar . " " . $eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
            $datatables->filterColumn('nombrecompleto', 'whereRaw', "CONCAT(users.last_name,' ', users.first_name) LIKE ?", ["%{$keyword}%"]);
        }
        return $datatables->make(true);
    }
    public function getProfesores(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        $users = User::select(
            \DB::raw("@rownum  := @rownum  + 1 AS rownum,CONCAT(users.last_name,' ', users.first_name) as nombrecompleto"),
            'id',
            'first_name',
            'last_name',
            'telefonos',
            'email',
            'direccion'
        )
            ->where('role', '=', 3)->orderBy('created_at', 'desc')->get();

        $datatables = Datatables::of($users)
            ->addColumn('nombrecompleto', function ($users) {
                return $users->nombrecompleto;
            })
            ->addColumn('action', function ($admin) {
                $uuid     = Hashids::encode($admin->id);
                $editar   = '<a class="btn btn-info push-5-r push-10 btn-editar"   data-idregistro="' . $uuid . '"><i class="fa fa-pencil"></i></a>';
                $eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar" href="#modal-eliminar" data-toggle="modal" data-idregistro="' . $uuid . '"><i class="fa fa-times"></i></a>';
                return $editar . " " . $eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
            $datatables->filterColumn('nombrecompleto', 'whereRaw', "CONCAT(users.last_name,' ', users.first_name) LIKE ?", ["%{$keyword}%"]);
        }
        return $datatables->make(true);
    }

    public function getAdminYSecretariasSinCajas(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        $adminsysecretarias = User::with('cajas_usuario')->where('role', 1)->orWhere('role', 2)->get();

        $arrayadminysecre = array();

        foreach ($adminsysecretarias as $key => $value) {
            if (is_null($value->cajas_usuario)) {
                array_push($arrayadminysecre, $value);
            }

        }
        $datatables = Datatables::of(collect($arrayadminysecre))
            ->addColumn('nombrecompleto', function ($users) {
                return $users->nombrecompleto; //$users->first_name . " ".$users->last_name;
            })
            ->addColumn('puesto', function ($users) {
                $puesto = '';
                if ($users->role == 1) {
                    $puesto = '<h3><label class="label label-info">Administrador</label></h3>';
                } else {
                    $puesto = '<h3><label class="label label-info">Secretaria</label></h3>';
                }

                return $puesto;
            })
            ->addColumn('acciones', function ($users) {
                $uuid             = Hashids::encode($users->id);
                $botonasignarcaja = '<a class="btn btn-success push-5-r push-10 btn-asignarcajausuario"  data-user_id="' . $uuid . '"><i class="fa fa-send"></i></a>';
                return $botonasignarcaja;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
        }
        return $datatables->make(true);

    }

    public function filtroInscripcionEstudiante(Request $request)
    {
        $filtro_estudiante = User::whereRaw('first_name LIKE ? OR last_name LIKE ? AND role = 5', ["%" . $request->consulta . "%", "%" . $request->consulta . "%"])->get();

        return $filtro_estudiante;
    }

    public function datosEstudiante($id)
    {
        try
        {
            $registro = User::with('parents', 'historialfichasestudiante')->find(Hashids::decode($id))[0];
            if (!$registro) {
                $this->message    = 'No existe registro.';
                $this->result     = false;
                $this->statusCode = 200;
            } else {

                $array_historialEstudiante = array();

                if (count($registro->historialfichasestudiante) > 0) {
                    foreach ($registro->historialfichasestudiante as $key => $value) {
                        $tieneRecuperacion          = false;
                        $array_datosRecuperacioenes = array();
                        $existeRecuperacion         = $this->RecuperacionesRepository->CursosPerdidosPorEstudiante($value->id);

                        if (count($existeRecuperacion) > 0) {
                            $recuperaciones          = $existeRecuperacion[0];
                            $tieneRecuperacion       = true;
                            $ganoMinimoCursosAPerder = (($recuperaciones['cantidad_notasperdidas'] > $value->ciclogrado_reporte->grado->min_cursos_perder) ? false : true);

                            $array_datosRecuperacioenes = [
                                'gano_min_cursos_a_perder' => $ganoMinimoCursosAPerder,
                                'cantidad_notasperdidas'   => $recuperaciones['cantidad_notasperdidas'],
                                'cursos_recuperacion'      => $recuperaciones['notas'],
                            ];
                        }

                        array_push($array_historialEstudiante, array(
                            'id'                 => Hashids::encode($value->id),
                            'es_becado'          => $value->es_becado,
                            'grado'              => $value->ciclogrado_reporte->gradocompleto,
                            'min_cursos_perder'  => $value->ciclogrado_reporte->grado->min_cursos_perder,
                            'estado'             => $value->estado,
                            'tiene_recuperacion' => $tieneRecuperacion,
                            'datos_recuperacion' => $array_datosRecuperacioenes,

                        ));
                    }
                }

                $parents = array(); 
                foreach($registro->parents as $parent){
                    $item = [
                        'uuid'              => $parent->parent->idhash,
                        'name'              => $parent->parent->nombrecompleto,
                        'cui'               => $parent->parent->cui,
                        'phones'            => $parent->parent->phones,
                        'relationship'      => $parent->relationship,
                        'is_manager'        => $parent->es_encargado,
                        'detail'            => $parent->observaciones,
                        'btn_edit_parent'   => '<a class="btn btn-info push-5-r push-10 btn-edit-parent btn-sm" data-uuid="' .$parent->parent->idhash.'" title="Editar datos del familiar"><i class="fa fa-pencil"></i></a>',
                        'btn_delete_parent'   => '<a class="btn btn-danger push-5-r push-10 btn-delete-parent btn-sm" href="#modal-delete-parent-from-student" data-toggle="modal" data-uuid="' .$parent->parent->idhash.'" data-uuid-student="' .$registro->idhash.'" title="Eliminar familiar"><i class="fa fa-trash"></i></a>'
                    ];
                    array_push($parents, $item);
                }
                $array_datosEstudiante = array(
                    'id'                        => $registro->idhash,
                    'municipio_id'              => $registro->municipio_id,
                    'carnet'                    => (!empty($registro->carnet) ? $registro->carnet : 'N/D'),
                    'bar_code'                  => $registro->bar_code,
                    'nombre_completo'           => $registro->nombrecompleto,
                    'direccion'                 => $registro->direccion ?: $registro->direccion,
                    'full_address'              => $registro->full_address,
                    'edad'                      => (!empty($registro->edad) ? $registro->edad : 'N/D'),
                    'email'                     => (!empty($registro->email) ? '<a href="mailto:'.$registro->email.'">'.$registro->email."</a>" : 'N/D'),
                    'phones'                 => $registro->phones,
                    'genero'                    => $registro->sexo,
                    'foto'                      => $registro->path_profile,
                    'parents'                   => $parents,
                    'historialfichasestudiante' => $array_historialEstudiante,
                );
              
                $this->records    = $array_datosEstudiante;
                $this->message    = 'Consulta satisfactoria.';
                $this->result     = true;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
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

    public function studentWithParents($id)
    {
        try
        {
            $id       = Hashids::decode($id)[0];
            $registro = User::with('parents')->find($id);
            if (!$registro) {
                $this->message    = 'No existe registro.';
                $this->result     = false;
                $this->statusCode = 200;
            } else {
                $registro->fecha_nacimiento = Carbon::createFromFormat('Y-m-d', $registro->fecha_nacimiento)->format('d-m-Y');
                $this->records              = $registro;
                $this->message              = 'Consulta satisfactoria.';
                $this->result               = true;
                $this->statusCode           = 200;
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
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

    public function ConsultarUsuariosQueInscribieron()
    {
        try
        {
            $usuarios = array();
            $consulta = User::with('reportefichasextendidasporusuario')
                ->where('role', '<=', 2)
                ->get();

            if (count($consulta) > 0) {
                foreach ($consulta as $key => $value) {
                    if (!empty($value->reportefichasextendidasporusuario) && count($value->reportefichasextendidasporusuario) > 0) {
                        array_push($usuarios, array(
                            'id'     => Hashids::encode($value->id),
                            'nombre' => $value->first_name . " " . $value->last_name,
                        ));
                    }
                }
            }
            if (count($usuarios) > 0) {
                $this->result     = true;
                $this->message    = "Se consultaron correctamente las inscripciones.";
                $this->records    = $usuarios;
                $this->statusCode = 200;
            } else {
                $this->result     = false;
                $this->message    = "No existen usuarios con recibos.";
                $this->statusCode = 200;
            }

        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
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

    public function ConsultarEstudiantesQueTienenFichas()
    {
        try
        {

            $estudiantes = array();
            $usuarios    = User::select(\DB::raw('users.*'))
                ->join('ficha_inscripciones', 'ficha_inscripciones.estudiante_id', '=', 'users.id')
                ->groupBy('users.id')
                ->orderBy('ficha_inscripciones.created_at', 'DESC')
                ->get();

            if ($usuarios->count() > 0) {
                foreach ($usuarios as $key => $value) {
                    array_push($estudiantes, array(
                        'id'      => Hashids::encode($value->id),
                        'nombres' => $value->first_name . " " . $value->last_name,
                    ));
                }
            }

            if (count($estudiantes) > 0) {
                $this->result     = true;
                $this->message    = "Se consultaron correctamente las inscripciones.";
                $this->records    = $estudiantes;
                $this->statusCode = 200;
            } else {
                $this->result     = false;
                $this->message    = "No existen estudiantes.";
                $this->statusCode = 200;
            }

        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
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

    public function cambiarPassword(Request $request)
    {
        try
        {

            if (Auth::attempt(['email' => Auth::user()->email, 'password' => $request->passwordviejo])) {
                $usuario = User::find(Auth::user()->id);

                $usuario->password = \Hash::make($request->passwordnuevo);
                $usuario->save();

                $this->statusCode = 200;
                $this->message    = 'Se edito correctamente el password';
                $this->result     = true;
                Auth::logout();
                session()->flush();
                return \Redirect::to("/");
            } else {
                throw new \Exception("Password actual incorrecto.");
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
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

    public function EditarDatosUsuario(Request $request)
    {
        try
        {
            \DB::beginTransaction();
            $user = User::find($request->user()->id);

            if ($user) {
                $foto = "";
                if (!is_null($request->foto)) {

                    if (!empty($user->foto)) {
                        unlink(public_path() . "/usuarios/" . $user->foto);
                    }

                    $temp    = $request->foto;
                    $destino = public_path() . '/usuarios';
                    $foto    = str_random(6) . $temp->getClientOriginalName();
                    $subio   = $temp->move($destino, $foto);
                }

                $actualizado = $user->update([
                    'first_name' => $request->input("first_name", $user->first_name),
                    'last_name'  => $request->input("last_name", $user->last_name),
                    'email'      => $request->input("email", $user->email),
                    'telefonos'  => $request->input("telefonos", $user->telefonos),
                    'direccion'  => $request->input("direccion", $user->direccion),
                    'foto'       => (empty($foto) || $foto == "" ? $user->foto : $foto),
                ]);

                if ($actualizado) {
                    \DB::commit();
                    $this->result     = true;
                    $this->message    = "Su información se actualizo correctamente";
                    $this->records    = $user;
                    $this->statusCode = 200;
                } else {
                    \DB::rollback();
                    $this->result     = false;
                    $this->message    = "No se pudo actualizar su información";
                    $this->statusCode = 200;
                }
            } else {
                \DB::rollback();
                $this->result     = false;
                $this->message    = "No existe el usuario";
                $this->statusCode = 200;
            }

        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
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

    public function solicitarPassword(Request $request)
    {
        try
        {
            if ($request->email_recuperacion) {
                $existe_usuario = User::where('email', $request->email_recuperacion)->first();

                if ($existe_usuario) {
                    $password = str_random(6);

                    Mail::to($existe_usuario->email, $existe_usuario->first_name . " " . $existe_usuario->last_name)
                        ->send(new SolicitarPassword($password));

                    $existe_usuario->password = \Hash::make($password);
                    $existe_usuario->save();
                    \DB::commit();
                    $this->message    = "El nuevo password generado ha sido enviadoa a su correo.";
                    $this->result     = true;
                    $this->statusCode = 200;
                } else {
                    $this->message    = "El correo no esta registrado en el sistema.";
                    $this->result     = false;
                    $this->statusCode = 200;
                }
            } else {
                $this->message    = "El correo es obligatorio.";
                $this->result     = false;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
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

    public function consultarInformacionUsuarioCompleto($id)
    {
        try
        {
            $registro = User::with('hijos', 'encargado')->find(Hashids::decode($id))[0];
            if (!$registro) {
                $this->message    = 'No existe registro.';
                $this->result     = false;
                $this->statusCode = 200;
            } else {
                $hijos     = array();
                $fichas    = array();
                $encargado = array();

                if (!empty($registro->hijos) && count($registro->hijos) > 0) {
                    foreach ($registro->hijos as $key => $value) {
                        array_push($hijos, array(
                            'id'        => $value->idhash,
                            'nombre'    => $value->nombrecompleto,
                            'edad'      => $value->edad,
                            'direccion' => (!empty($value->direccion) ? $value->direccion : 'N/D'),
                            'email'     => (!empty($value->email) ? $value->email : 'N/D'),
                            'telefonos' => (!empty($value->telefonos) ? $value->telefonos : 'N/D'),
                        ));
                    }
                }

                if (!empty($registro->encargado) && count($registro->encargado) > 0) {
                    $encargado = array(
                        'id'        => $registro->encargado->idhash,
                        'nombre'    => $registro->encargado->nombrecompleto,
                        'edad'      => $registro->encargado->edad,
                        'direccion' => (!empty($registro->encargado->direccion) ? $registro->encargado->direccion : 'N/D'),
                        'email'     => (!empty($registro->encargado->email) ? $registro->encargado->email : 'N/D'),
                        'telefonos' => (!empty($registro->encargado->telefonos) ? $registro->encargado->telefonos : 'N/D'),
                    );
                }

                $cosnultarfichas = FichaInscripciones::with('gradoa')->where('estudiante_id', $registro->id)->get();

                if (count($cosnultarfichas) > 0) {
                    foreach ($cosnultarfichas as $key => $value) {
                        array_push($fichas, array(
                            'grado' => $value->gradoa->gradocompleto,
                        ));
                    }
                }

                $usuario = array(
                    'id'        => $registro->idhash,
                    'role'      => $registro->role,
                    'nombre'    => $registro->nombrecompleto,
                    'edad'      => $registro->edad,
                    'direccion' => (!empty($registro->direccion) ? $registro->direccion : 'N/D'),
                    'email'     => (!empty($registro->email) ? $registro->email : 'N/D'),
                    'telefonos' => (!empty($registro->telefonos) ? $registro->telefonos : 'N/D'),
                    'hijos'     => $hijos,
                    'fichas'    => $fichas,
                    'encargado' => $encargado,
                );

                $this->result     = true;
                $this->message    = "Se consulto exitosamente el usuario";
                $this->records    = $usuario;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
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

    public function parentWithStudents($id)
    {
        try
        {
            $registro = User::with('students')->find(Hashids::decode($id))[0];
            if (!$registro) {
                $this->message    = 'No existe registro.';
                $this->result     = false;
                $this->statusCode = 200;
            } else {
                $registro->fecha_nacimiento = Carbon::createFromFormat('Y-m-d', $registro->fecha_nacimiento)->format('d-m-Y');
                $this->records              = $registro;
                $this->message              = 'Consulta satisfactoria.';
                $this->result               = true;
                $this->statusCode           = 200;
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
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

    public function deleteParentFromStudent(DeleteParentFromStudentRequest $request)
    {
        try
        {
            $idStudent = Hashids::decode($request->student)[0];
            $idParent = Hashids::decode($request->parent)[0];

            $delete = \DB::delete('DELETE FROM user_parents where user_id='.$idStudent.' AND parent_id='.$idParent);
            
            if($delete){
                $this->message              = 'Familiar eliminado correctamente del estudiante.';
                $this->result               = true;
                $this->statusCode           = 200;
            } else {
                $this->message    = 'No existe registro.';
                $this->result     = false;
                $this->statusCode = 200;
            }

            
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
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

    public function assocStudentFromParents(AssocStudentFromParentsRequest $request)
    {
        try
        {
            \DB::beginTransaction();

            $parents = json_decode($request->parents, true);
            if(!$parents){
                $this->result     = false;
                $this->statusCode = 200;
                return $this->message = 'Asociar por lo menos un familiar del estudiante.';
            }

            $studentId = User::getUserByUuid($request->student)->id;

            if(!$studentId){
                $this->result     = false;
                $this->statusCode = 200;
                return $this->message = 'El estudiante no existe';
            }

            foreach($parents as $parent ){
                $parentId = User::getUserByUuid($parent['uuid'])->id;
                $existsParentsFromStudent = UserParents::where('user_id', $studentId)
                                                            ->where('parent_id', $parentId )
                                                            ->first();
                if($existsParentsFromStudent){
                    \DB::rollback();
                    $this->result     = false;
                    $this->statusCode = 200;
                    return $this->message = "Uno de los familiares esta asociado al estudiante.";
                }  
                                                                          
                $parentStudent                  = new UserParents();
                $parentStudent->user_id         = $studentId;
                $parentStudent->parent_id       = $parentId;
                $parentStudent->parentesco      = $parent['relationship'];
                $parentStudent->es_encargado    = $parent['isManager'];
                $parentStudent->observaciones   = $parent['isManager'] ? "Encargado(a) de alumno(a)" : "Familiar de alumno(a)";
                $parentStudent->save();
            }

            \DB::commit();
            $this->records      = array();
            $this->message      = "Registro de familiares exitosamente.";
            $this->result       = true;
            $this->statusCode   = 200;            
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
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
