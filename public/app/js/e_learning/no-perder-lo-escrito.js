/**
 * Pregunta antes de irse de Tareas si hay algo sin guardar: por el menú, con Atrás, o al cerrar la pestaña.
 *
 * hayEscrito()   si hay algo que se perdería
 * puedeSalir()   pregunta si hace falta; false si la persona decide quedarse
 */
function cuidarLoEscrito(hayEscrito, puedeSalir) {
    /** El enrutador (Sammy) llama aquí antes de cambiar de pantalla, sea por el menú o por Atrás. Con false, no cambia. */
    function puedeCambiarDePantalla() {
        if(location.hash === "#/e_learning" || puedeSalir()) return true;
        history.replaceState(null, "", "#/e_learning");
        // Sin esto, el enrutador cree que ya está en la otra pantalla y el siguiente clic no haría nada
        sammy.last_location = ["get", sammy.getLocation()];
        return false;
    }

    // Este archivo se vuelve a cargar cada vez que se entra a Tareas: se registra una sola vez y se usa la última versión
    if(!window.guardiaDeUnaTarea) {
        sammy.before(function() { return window.guardiaDeUnaTarea(); });
    }
    window.guardiaDeUnaTarea = puedeCambiarDePantalla;
    $(window).off("beforeunload.unatarea").on("beforeunload.unatarea", function(e) {
        if(hayEscrito()) {
            e.preventDefault();
            return "Hay algo sin guardar."; // Los navegadores de hoy muestran su propio mensaje
        }
    });
}
