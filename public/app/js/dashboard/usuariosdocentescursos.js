/** El Inicio del docente: cuántos grados, cursos y estudiantes tiene este año, y las faltas que registró. */
$(function() {
    function mostrarTotales() {
        $("#inicio-docente-error").prop("hidden", true);
        $.ajax({ url: "ws/web/inicio-docente", dataType: "json" }).done(function(totales) {
            $("#grados_asignados").text(totales.grados);
            $("#cursos_asignados").text(totales.cursos);
            $("#estudiantes_asignados").text(totales.estudiantes);
            $("#faltas_creadas").text(totales.faltas);
        }).fail(function(error) {
            mostrarErrorConReintento("#inicio-docente-error", mensajeDeError(error, "No se pudieron cargar tus totales. Revisa tu conexión e intenta de nuevo."), mostrarTotales);
        });
    }

    mostrarTotales();
});
