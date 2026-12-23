// El botón de la llave en Estudiantes y Profesores. No cambia la contraseña: envía un enlace para que la persona elija una.
$(document).ready(function () {
    var correo = '';

    function avisar(mensaje, salioBien) {
        $.notify({ icon: salioBien ? 'fa fa-check' : 'fa fa-times', message: mensaje },
            { type: salioBien ? 'success' : 'danger', z_index: 10000, delay: 5000 });
    }

    $('#estudiantes-table, #profesores-table').on('click', 'a.btn-cambiar-contrasena', function (e) {
        e.preventDefault();
        correo = String($(this).data('useremail') || '');
        $('#enlace-de-clave-texto').text(correo
            ? 'Enviaremos un enlace para que elija una contraseña nueva. Hasta que la elija, la actual sigue sirviendo.'
            : 'Esta persona no tiene correo registrado. Agrégalo primero para poder enviarle el enlace.');
        $('#enlace-de-clave-correo').text(correo);
        $('#btn-enlace-de-clave').prop('disabled', !correo);
        $('#modal-enlace-de-clave').modal('show');
    });

    $('#btn-enlace-de-clave').on('click', function () {
        var boton = $(this).button('loading');
        $.post('ws/web/enlace-de-clave', { correo: correo }).done(function (respuesta) {
            avisar(respuesta.mensaje, true);
            $('#modal-enlace-de-clave').modal('hide');
        }).fail(function (xhr) {
            var error = xhr.responseJSON && xhr.responseJSON.error;
            avisar(error && error.mensaje || 'No se pudo enviar. Revisa tu conexión e intenta de nuevo.', false);
        }).always(function () {
            boton.button('reset');
        });
    });
});
