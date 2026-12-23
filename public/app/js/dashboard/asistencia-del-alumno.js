/** La entrada y la salida del alumno en un día (W-16). Depende solo de la fecha, no del ciclo elegido. */
function crearAsistenciaDelAlumno() {
    // Si se elige otra fecha antes de que responda, la respuesta vieja se descarta
    let ultimoPedido = 0;

    /** Sin fecha es hoy. En ese caso, si no hay registro no se dice nada: no todos los colegios lo llevan. */
    function mostrar(fecha) {
        const pedido = ++ultimoPedido;
        $("#contenido-asistencias, #asistencias-asistio, #asistencias-salio, #asistencias-mensaje, #asistencias-error").prop("hidden", true);
        $.ajax({ url: "ws/web/asistencia-alumno", data: fecha ? { fecha: fecha } : {}, dataType: "json" }).done(function(respuesta) {
            if(pedido !== ultimoPedido) return;
            const hay = respuesta.entrada !== null || respuesta.salida !== null;
            pintarHora("#asistencias-asistio", "#hora-asistio", respuesta.entrada);
            pintarHora("#asistencias-salio", "#hora-salio", respuesta.salida);
            $("#asistencias-mensaje").text("Sin registro ese día.").prop("hidden", hay);
            $("#contenido-asistencias").prop("hidden", !hay && !fecha);
        }).fail(function(error) {
            if(pedido !== ultimoPedido) return;
            mostrarErrorConReintento("#asistencias-error", mensajeDeError(error, "No se pudo cargar tu asistencia. Revisa tu conexión e intenta de nuevo."), function() {
                mostrar(fecha);
            });
            $("#contenido-asistencias").prop("hidden", false);
        });
    }

    function pintarHora(cartel, lugar, hora) {
        $(lugar).text(hora || "");
        $(cartel).prop("hidden", hora === null);
    }

    return { mostrar: mostrar };
}
