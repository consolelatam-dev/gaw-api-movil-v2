// La página que abre el enlace del correo para elegir una contraseña nueva
$(document).ready(function () {
    $('#btn-ver-clave').on('click', function () {
        var oculta = $('#password').attr('type') === 'password';
        $('#password').attr('type', oculta ? 'text' : 'password').focus();
        $(this).text(oculta ? 'Ocultar' : 'Ver');
    });

    $('#form-clave').on('submit', function (e) {
        e.preventDefault();
        var clave = $('#password').val();
        $('#clave-error').text('');
        if (!clave) {
            $('#clave-error').text('Escribe tu contraseña nueva.');
            return;
        }

        var boton = $('#btn-guardar-clave').button('loading');
        $.post(window.location.href, { password: clave }).done(function () {
            $('#form-clave').remove();
            $('#clave-cambiada').show();
        }).fail(function (xhr) {
            var error = xhr.responseJSON && xhr.responseJSON.error;
            if (error && error.codigo === 'enlace_no_sirve') {
                $('#form-clave').remove();
                $('#enlace-no-sirve').show();
                return;
            }
            $('#clave-error').text(error ? error.mensaje : 'No pudimos conectarnos. Revisa tu conexión e intenta de nuevo.');
        }).always(function () {
            boton.button('reset');
        });
    });
});
