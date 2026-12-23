// Mi cuenta: las ventanas "Editar perfil" y "Cambiar contraseña" del menú de arriba. Las reglas las revisa el servidor
// (reglas-w-18.md): aquí solo se muestra lo que responde, sin borrar lo escrito.
$(document).ready(function () {
    function avisar(mensaje, salioBien) {
        $.notify({ icon: salioBien ? 'fa fa-check' : 'fa fa-times', message: mensaje },
            { type: salioBien ? 'success' : 'danger', z_index: 10000, delay: 5000 });
    }

    function marcar(form, campo) {
        $(form).find('[name="' + campo + '"]').focus().closest('.form-group').addClass('has-error');
    }

    function enviar(form, boton, pedido, alGuardar) {
        $(form).find('.has-error').removeClass('has-error');
        $(boton).button('loading');
        $.ajax($.extend({ type: 'POST', dataType: 'json' }, pedido)).done(function (respuesta) {
            avisar(respuesta.mensaje, true);
            alGuardar();
        }).fail(function (respuesta) {
            $(boton).button('reset');
            avisar(mensajeDeError(respuesta, 'No se pudo guardar. Revisa tu conexión e intenta de nuevo.'), false);
            var error = respuesta.responseJSON && respuesta.responseJSON.error;
            if (error && error.campo) marcar(form, error.campo);
        });
    }

    // Cambiar contraseña

    $('#form-cambiar-password').on('submit', function (e) {
        e.preventDefault();
        if ($('#passwordnuevo').val() !== $('#passwordconfirm').val()) {
            avisar('Las dos contraseñas nuevas no son iguales.', false);
            marcar(this, 'clave_repetida');
            return;
        }
        var datos = { clave_actual: $('#passwordviejo').val(), clave_nueva: $('#passwordnuevo').val() };
        enviar(this, '#btn-cambiar-password', { url: 'ws/web/mi-cuenta/clave', data: datos }, function () {
            // Igual que "Salir": el servidor ya cerró la sesión
            ClearStorage();
            window.location.href = GLOBAL_URL;
        });
    });

    // Editar perfil

    var correoDeAntes = $('#emailusuario').val();
    var fotoDeAntes = $('#imagen-perfil').attr('src');

    $('#emailusuario').on('input change', function () {
        var igual = $.trim($(this).val()) === correoDeAntes;
        $('#clave-para-el-correo').prop('hidden', igual);
        if (igual) $('#clavedelcorreo').val('');
    });

    $('#boton-acceder-cambiarfoto').on('click', function () {
        $('#subirfoto').click();
    });

    $('#subirfoto').on('change', function () {
        var foto = this.files[0];
        if (foto && !/^image\/(jpeg|png)$/.test(foto.type)) {
            avisar('Solo se aceptan fotos JPG o PNG.', false);
            $(this).val('');
            foto = null;
        }
        if (!foto) {
            $('#imagen-perfil').attr('src', fotoDeAntes);
            return;
        }
        var lector = new FileReader();
        lector.onload = function (e) {
            $('#imagen-perfil').attr('src', e.target.result);
        };
        lector.readAsDataURL(foto);
    });

    $('#form-editar-perfil').on('submit', function (e) {
        e.preventDefault();
        var pedido = { url: 'ws/web/mi-cuenta', data: new FormData(this), processData: false, contentType: false };
        enviar(this, '#btn-editar-perfil', pedido, function () {
            window.location.reload();
        });
    });
});
