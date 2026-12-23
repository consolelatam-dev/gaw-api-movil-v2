@php
    // Tal como están en la base: los atributos del modelo les quitan las tildes, y al guardar se perderían
    $cuenta = Auth::user();
    $cambiaSuNombre = in_array((int) $cuenta->role, App\Movil\Nucleo\Sesiones\Usuario::ROLES_QUE_CAMBIAN_SU_NOMBRE, true);
@endphp
<div class="modal fade" id="modal-cambiar-editar-perfil" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header  bg-primary">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Hola <em> {{Auth::user()->nombre_completo}} cambia tu perfil </em> </h3>
                </div>
                <div class="block-content block-content-full block-content-narrow">
                     <h1 class="h2 font-w600 push-30-t push-5"></h1>
                    <form class="form-horizontal push-30-t push-50" method="POST" novalidate="novalidate" id="form-editar-perfil" name="form-editar-perfil">
                       <div class="row">
                           <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-12">
                                         <div class="form-group">
                                            <div class="col-xs-12">
                                                <div class="form-material form-material-primary">
                                                    <input class="form-control" type="text" name="nombres" id="nombreusuario" placeholder="Ingrese sus nombres" value="{{ $cuenta->getOriginal('first_name') }}" {{ $cambiaSuNombre ? '' : 'disabled' }}>
                                                    <label for="nombreusuario">Nombres</label>
                                                </div>
                                            </div>
                                         </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <div class="col-xs-12">
                                                <div class="form-material form-material-primary">
                                                    <input class="form-control" type="text" name="apellidos" id="apellidousuario" placeholder="Ingrese sus apellidos" value="{{ $cuenta->getOriginal('last_name') }}" {{ $cambiaSuNombre ? '' : 'disabled' }}>
                                                    <label for="apellidousuario">Apellidos</label>
                                                    @if (!$cambiaSuNombre)
                                                        <div class="help-block">Si tu nombre está mal, pide que lo corrijan en secretaría.</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <div class="col-xs-12">
                                                <div class="form-material form-material-primary">
                                                    <input class="form-control" type="email" name="correo" id="emailusuario" placeholder="Ingrese su correo" value="{{ $cuenta->getOriginal('email') }}">
                                                    <label for="emailusuario">Correo electronico</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12" id="clave-para-el-correo" hidden>
                                        <div class="form-group">
                                            <div class="col-xs-12">
                                                <div class="form-material form-material-primary">
                                                    <input class="form-control" type="password" name="clave_actual" id="clavedelcorreo" autocomplete="current-password" placeholder="Para cambiar el correo">
                                                    <label for="clavedelcorreo">Tu contraseña actual</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <div class="col-xs-12">
                                                <div class="form-material form-material-primary">
                                                    <input class="form-control" type="text" name="telefonos" id="telefonousuario" placeholder="Ingrese telefono." value="{{ $cuenta->getOriginal('telefonos') }}">
                                                    <label for="telefonousuario">Teléfonos</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <div class="col-xs-12">
                                                <div class="form-material form-material-primary">
                                                    <textarea class="form-control" id="direccionusuario" name="direccion" placeholder="Ingrese la dirección">{{ $cuenta->getOriginal('direccion') }}</textarea>
                                                    <label for="direccionusuario">Dirección</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                           </div>
                           <div class="col-sm-6">
                             <div class="row">
                                 <div class="col-sm-12">
                                    <img class="img-avatar img-avatar96 center-block" src="{{ Auth::user()->path_profile }}" id="imagen-perfil">
                                 </div>
                              </div>
                              <div class="row">
                                <div class="col-sm-12">
                                    <br><br>
                                    <input type="file" name="foto" id="subirfoto" accept="image/jpeg,image/png" style="display:none">
                                    <button class="btn btn-info col-xs-12"  id="boton-acceder-cambiarfoto" type="button">Cambiar foto</button>
                                </div>
                              </div>
                           </div>
                       </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn  btn-default" type="button" data-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" type="submit" form="form-editar-perfil" id="btn-editar-perfil" data-loading-text="Guardando...">Guardar</button>
                </div>
             </div>
        </div>
    </div>
</div>
