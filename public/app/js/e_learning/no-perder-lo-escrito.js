function cuidarLoEscrito(hayEscrito, siSePuedeSalir, pantalla = "#/e_learning") {
    /**
     * El enrutador (Sammy) llama aquí antes de cambiar de pantalla, sea por el menú o por Atrás. Con false, no cambia.
     * Necesita la respuesta en el momento: se le dice que no, se pregunta y, con el sí, se va al destino guardado.
     */
    function puedeCambiarDePantalla() {
        if(location.hash === pantalla || !hayEscrito()) return true;
        const destino = sammy.getLocation();
        history.replaceState(null, "", pantalla);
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

    // Este archivo se vuelve a cargar cada vez que se entra a la pantalla: se registra una sola vez y se usa la última versión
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

function preguntarSiSePierde(titulo, texto, descartar, seguir) {
    preguntar({
        titulo: titulo,
        texto: texto + "\nSi continúas, se pierden. ¿Deseas continuar?",
        boton: "Descartar",
        peligro: true,
    }, function() {
        descartar();
        seguir();
    });
}
