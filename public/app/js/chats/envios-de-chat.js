/** Al reintentar, cada mensaje conserva su número único: con otro, el servidor lo guardaría dos veces. */
function crearEnviosDeChat(ruta, { alCambiar, alGuardar, alCerrarse }) {
    const ESPERA = 20000;
    let envios = [];

    /** No cambiar por crypto.randomUUID: no existe si el colegio entra por http. */
    function numeroUnico() {
        const bytes = Array.from(crypto.getRandomValues(new Uint8Array(16)), function(byte) {
            return byte.toString(16).padStart(2, "0");
        }).join("");
        return [bytes.slice(0, 8), bytes.slice(8, 12), bytes.slice(12, 16), bytes.slice(16, 20), bytes.slice(20)].join("-");
    }

    function agregar(texto) {
        envios.push({ numero: numeroUnico(), texto: texto, estado: "espera", error: null });
        avanzar();
    }

    function avanzar() {
        const envio = envios.find(function(uno) { return uno.estado === "espera"; });
        if(envio && !envios.some(function(uno) { return uno.estado === "enviando"; })) enviar(envio);
        alCambiar();
    }

    function enviar(envio) {
        envio.estado = "enviando";
        $.ajax({
            url: ruta, type: "POST", dataType: "json", timeout: ESPERA,
            contentType: "application/json", data: JSON.stringify({ texto: envio.texto, numero_unico: envio.numero }),
        }).done(function(mensaje) {
            quitar(envio);
            alGuardar(mensaje);
            avanzar();
        }).fail(function(respuesta) {
            fallar(envio, motivoDe(respuesta));
            envios.filter(function(uno) { return uno.estado === "espera"; }).forEach(function(uno) { fallar(uno, "No se envió."); });
            alCambiar();
            if(codigoDe(respuesta) === "conversacion_cerrada") alCerrarse();
        });
    }

    function fallar(envio, motivo) {
        envio.estado = "fallo";
        envio.error = motivo;
    }

    function codigoDe(respuesta) {
        const error = respuesta.responseJSON && respuesta.responseJSON.error;
        return error ? error.codigo : null;
    }

    function motivoDe(respuesta) {
        if(respuesta.status === 0 || respuesta.status >= 500) return "No sabemos si llegó. Si reintentas, no se duplica.";
        if(respuesta.status === 429) {
            return "No se envió: son muchos mensajes seguidos. Espera " + (respuesta.getResponseHeader("Retry-After") || 60) + " segundos y reintenta.";
        }
        return "No se envió. " + mensajeDeError(respuesta, "Intenta de nuevo.");
    }

    function quitar(envio) {
        envios = envios.filter(function(uno) { return uno !== envio; });
    }

    function descartar(envio) {
        quitar(envio);
        alCambiar();
    }

    function reintentar() {
        envios.forEach(function(uno) {
            if(uno.estado !== "fallo") return;
            uno.estado = "espera";
            uno.error = null;
        });
        avanzar();
    }

    return {
        agregar: agregar,
        descartar: descartar,
        reintentar: reintentar,
        lista: function() { return envios; },
    };
}
