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
                    <h3 class="block-title text-center">Hola <em> {{Auth::user()->first_name}} {{Auth::user()->last_name}} cambia tu perfil </em> </h3>
                </div>
                <div class="block-content block-content-full block-content-narrow">
                     <h1 class="h2 font-w600 push-30-t push-5"></h1>
                    <form class="js-validation-reminder form-horizontal push-30-t push-50" id="form-editar-perfil" name="form-editar-perfil" >
                       <div class="row">
                           <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-12">
                                         <div class="form-group">
                                            <div class="col-xs-12">
                                                <div class="form-material form-material-primary">
                                                    <input class="form-control" type="text"  name="first_name" id="nombreusuario" placeholder="Ingrese su nombre anterior." value="{{Auth::user()->first_name}}">
                                                    <label for="nombreusuario">Nombres</label>
                                                </div>
                                            </div>
                                         </div>
                                    </div>
                                    <div class="col-sm-12"> 
                                        <div class="form-group">
                                            <div class="col-xs-12">
                                                <div class="form-material form-material-primary">
                                                    <input class="form-control" type="text"  name="last_name" id="apellidousuario" placeholder="Ingrese su apellido anterior." value="{{Auth::user()->last_name}}">
                                                    <label for="nombreusuario">Apellidos</label>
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
                                                    <input class="form-control" type="text"  name="email" id="emailusuario" placeholder="Ingrese su correo anterior." value="{{Auth::user()->email}}">
                                                    <label for="nombreusuario">Correo electronico</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <div class="col-xs-12">
                                                <div class="form-material form-material-primary">
                                                    <input class="form-control" type="text"  name="telefonos" id="emailusuario" placeholder="Ingrese telefono." value="{{Auth::user()->telefonos}}">
                                                    <label for="nombreusuario">telefonos</label>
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
                                                    <textarea class="form-control" id="direccionusuario" name="direccion" placeholder="Ingrese la dirección">{{Auth::user()->direccion}}</textarea>  
                                                    <label for="nombreusuario">Dirección</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>   
                           </div>
                           <div class="col-sm-6">
                             <div class="row">
                                 <?php $foto = (((!is_null(Auth::user()->foto) && Auth::user()->foto != "")  ?  "usuarios/".Auth::user()->foto :  ( Auth::user()->genero == 1 ?  "images/boy.png" : "images/girl.png")))?>
                                 <div class="col-sm-12">
                                    <img class="img-avatar img-avatar96 center-block" src="{{$foto}}" id="imagen-perfil"> 
                                 </div>
                              </div>
                              <div class="row">
                                <div class="col-sm-12">
                                    <br><br>
                                    <input type="file" name="foto" id="subirfoto" style="display:none">  
                                    <button class="btn btn-info col-xs-12"  id="boton-acceder-cambiarfoto" type="button">Cambiar foto</button>
                                </div>
                              </div>
                           </div>
                       </div>
                    </form> 
                </div>                   
                <div class="modal-footer">
                    <button class="btn  btn-default" type="button" data-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" type="submit" form="form-editar-perfil">Editar</button>
                </div>
             </div>
        </div>
    </div>
</div>

<script type="text/javascript">

    /*$("#btn-cambiar-password").on('click', function( e ){
        $("#form-cambiar-password").valid();
    });

    jQuery('.js-validation-reminder').validate({
        errorClass: 'help-block text-right animated fadeInDown',
        errorElement: 'div',
        errorPlacement: function(error, e) {
            jQuery(e).parents('.form-group .form-material').append(error);
        },
        highlight: function(e) {
            jQuery(e).closest('.form-group').removeClass('has-error').addClass('has-error');
            jQuery(e).closest('.help-block').remove();
        },
        success: function(e) {
            jQuery(e).closest('.form-group').removeClass('has-error');
            jQuery(e).closest('.help-block').remove();
        },
        rules: {
            'passwordviejo': {
                required: true,
                minlength: 6,
                maxlength: 64
            },
            'passwordnuevo': {
                required: true,
                minlength: 6,
                maxlength: 64
            },
            'passwordconfirm': {
                equalTo: '#passwordnuevo'
            },
        },
        messages: {
            'passwordviejo': {
                required: 'Por favor ingrese su password',
                minlength: 'Su password debe tener mas de 6 letras.',
                maxlength: 'Su password no debe tener mas de 65 letras.'
            },
            'passwordnuevo': {
                required: 'Por favor ingrese su password',
                minlength: 'Su password debe tener mas de 6 letras.',
                maxlength: 'Su password no debe tener mas de 65 letras.'
            },
            'passwordconfirm': {
                minlength: 'Su password debe tener mas de 6 letras.',
                maxlength: 'Su password no debe tener mas de 65 letras.',
                equalTo: 'Su password no coincide.'
            }
        }
    });*/ 
    
</script>