/**
 * Pregunta antes de irse de Tareas si hay algo sin guardar: por el menú, con Atrás, o al cerrar la pestaña.
 *
 * hayEscrito()            si hay algo que se perdería
 * siSePuedeSalir(seguir)  llama a seguir si no hay nada que perder, o si la persona acepta perderlo
 */
function cuidarLoEscrito(hayEscrito, siSePuedeSalir) {
    /**
     * El enrutador (Sammy) llama aquí antes de cambiar de pantalla, sea por el menú o por Atrás. Con false, no cambia.
     * Necesita la respuesta en el momento: se le dice que no, se pregunta y, con el sí, se va al destino guardado.
     */
    function puedeCambiarDePantalla() {
        if(location.hash === "#/e_learning" || !hayEscrito()) return true;
        const destino = sammy.getLocation();
        history.replaceState(null, "", "#/e_learning");
        // Sin esto, el enrutador cree que ya está en la otra pantalla y el siguiente clic no haría nada
        sammy.last_location = ["get", sammy.getLocation()];
        // Atrás con una pregunta abierta vale como No: se cierra antes de preguntar por la salida
        preguntar.cerrar(function() {
            siSePuedeSalir(function() {
                history.replaceState(null, "", destino);
                sammy.trigger("location-changed");
            });
        });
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

/** Pregunta si se puede perder lo escrito. Con el sí lo descarta, para no volver a preguntar por lo mismo, y después sigue. */
function preguntarSiSePierde(titulo, texto, descartar, seguir) {
    preguntar({
        titulo: titulo,
        texto: texto + "\nSi continúas, se pierden. ¿Deseas continuar?",
        boton: "Descartar",
        peligro: true, // Lo escrito no se recupera
    }, function() {
        descartar();
        seguir();
    });
}
