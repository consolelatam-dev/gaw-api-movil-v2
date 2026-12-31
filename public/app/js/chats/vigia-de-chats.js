/**
 * Solo pide con la pestaña a la vista y alguien usándola. No quitar la pausa: cada pedido renueva la sesión,
 * y una computadora olvidada quedaría abierta para siempre.
 */
var vigiaDeChats = (function() {
    const RUTA = "ws/web/chats/";
    const QUIETUD = 15 * 60 * 1000;
    const REVISAR_QUIETUD = 10 * 1000;
    const JUNTAR = 1000;
    const ESPERA_MINIMA = 1000;
    const ESPERAS_MAXIMAS = [10000, 20000, 30000];
    const REPARTIR_PASES = 30000;
    const ESPERA_POR_PASO = 15000;
    const LATIDO = 30000;
    const TITULO = document.title;

    let oyente = null;
    let direccion = null;
    let terminado = false;
    let quieto = false;
    let ultimoUso = Date.now();
    let conexion = null;
    let reintento = null;
    let fallas = 0;
    let seCorto = false;
    let pidiendoNumero = false;
    let pedirNumeroOtraVez = false;
    let novedades = null;
    let juntando = false;

    function activo() {
        return !terminado && !quieto && document.visibilityState === "visible";
    }

    function conectado() {
        return conexion !== null && conexion.lista;
    }

    function actualizar() {
        if(!activo()) return;
        if(pidiendoNumero) {
            pedirNumeroOtraVez = true;
            return;
        }
        pidiendoNumero = true;
        $.getJSON(RUTA + "sin-leer").done(function(respuesta) {
            $("#menu-chats, #chats-arriba").toggle(respuesta.activo);
            pintarNumero(respuesta.sin_leer);
            direccion = respuesta.tiempo_real;
            if(direccion) conectar();
            else cortar();
        }).fail(revisarSesion).always(function() {
            pidiendoNumero = false;
            if(!pedirNumeroOtraVez) return;
            pedirNumeroOtraVez = false;
            actualizar();
        });
    }

    function pintarNumero(cuantas) {
        const numero = cuantas > 9 ? "9+" : cuantas;
        $("#chats-sin-leer, #chats-arriba-sin-leer").text(numero).toggleClass("hidden", cuantas === 0)
            .attr("aria-label", cuantas + " sin leer");
        $("#chats-arriba").attr("aria-label", cuantas === 0 ? "Chats" : "Chats, " + cuantas + " sin leer");
        document.title = cuantas === 0 ? TITULO : "(" + numero + ") " + TITULO;
    }

    function revisarSesion(respuesta) {
        if(respuesta.status !== 401) return;
        terminado = true;
        cortar();
    }

    function conectar() {
        if(conexion || reintento || !direccion || !activo()) return;
        const esta = { lista: false, socket: null, reloj: null };
        conexion = esta;
        try {
            esta.socket = new WebSocket(direccion + "?protocol=7");
        } catch(error) {
            console.warn("Chats: no se pudo abrir el socket", error);
            seCayo(esta);
            return;
        }
        limitar(esta);
        esta.socket.onmessage = function(e) { recibir(esta, JSON.parse(e.data)); };
        esta.socket.onclose = function() { seCayo(esta); };
    }

    function limitar(esta) {
        clearTimeout(esta.reloj);
        esta.reloj = setTimeout(function() { seCayo(esta); }, ESPERA_POR_PASO);
    }

    function latir(esta) {
        clearTimeout(esta.reloj);
        esta.reloj = setTimeout(function() {
            mandar(esta, { event: "pusher:ping" });
            limitar(esta);
        }, LATIDO);
    }

    function mandar(esta, evento) {
        if(esta.socket.readyState === WebSocket.OPEN) esta.socket.send(JSON.stringify(evento));
    }

    function recibir(esta, evento) {
        if(esta !== conexion) return;
        if(esta.lista) latir(esta);
        if(evento.event === "pusher:connection_established") {
            clearTimeout(esta.reloj);
            const numero = JSON.parse(evento.data).socket_id;
            // Después de un corte vuelven todos juntos, y cada uno le pide un pase a gaw: se reparten
            esta.reloj = setTimeout(function() { entrar(esta, numero); }, seCorto ? Math.random() * REPARTIR_PASES : 0);
        } else if(evento.event === "pusher_internal:subscription_succeeded") {
            esta.lista = true;
            fallas = 0;
            latir(esta);
            avisarConexion();
            anotar(null);
        } else if(evento.event === "hay-novedad") {
            anotar(JSON.parse(evento.data).chat);
        } else if(evento.event === "pusher:ping") {
            mandar(esta, { event: "pusher:pong" });
        } else if(evento.event === "pusher:error" || evento.event === "pusher:subscription_error") {
            seCayo(esta);
        }
    }

    function entrar(esta, numero) {
        limitar(esta);
        $.ajax({
            url: RUTA + "pase", type: "POST", dataType: "json", timeout: ESPERA_POR_PASO,
            contentType: "application/json", data: JSON.stringify({ conexion: numero }),
        }).done(function(pase) {
            if(esta === conexion) mandar(esta, { event: "pusher:subscribe", data: { channel: pase.canal, auth: pase.pase } });
        }).fail(function(respuesta) {
            revisarSesion(respuesta);
            seCayo(esta);
        });
    }

    function soltar(esta) {
        clearTimeout(esta.reloj);
        conexion = null;
        if(!esta.socket) return;
        esta.socket.onmessage = null;
        esta.socket.onclose = null;
        esta.socket.close();
    }

    function seCayo(esta) {
        if(esta !== conexion) return;
        soltar(esta);
        seCorto = true;
        const maxima = ESPERAS_MAXIMAS[Math.min(fallas++, ESPERAS_MAXIMAS.length - 1)];
        reintento = setTimeout(function() {
            reintento = null;
            conectar();
        }, ESPERA_MINIMA + Math.random() * (maxima - ESPERA_MINIMA));
        avisarConexion();
    }

    function cortar() {
        clearTimeout(reintento);
        reintento = null;
        fallas = 0;
        seCorto = false;
        if(!conexion) return;
        soltar(conexion);
        avisarConexion();
    }

    function avisarConexion() {
        if(oyente) oyente.alCambiarConexion();
    }

    function anotar(chat) {
        if(!novedades) novedades = { chats: [], todo: false };
        if(chat === null) novedades.todo = true;
        else novedades.chats.push(chat);
        if(!juntando) atender();
    }

    function atender() {
        const juntas = novedades;
        novedades = null;
        juntando = juntas !== null;
        if(!juntando) return;
        setTimeout(atender, JUNTAR);
        actualizar();
        if(oyente && activo()) oyente.alNovedad(juntas.chats, juntas.todo);
    }

    function seguirOPausar() {
        if(!activo()) {
            cortar();
            return;
        }
        anotar(null);
    }

    function huboUso() {
        ultimoUso = Date.now();
        if(!quieto) return;
        quieto = false;
        seguirOPausar();
    }

    ["mousemove", "mousedown", "keydown", "touchstart", "wheel"].forEach(function(evento) {
        document.addEventListener(evento, huboUso, { capture: true, passive: true });
    });
    document.addEventListener("visibilitychange", function() {
        ultimoUso = Date.now();
        quieto = false;
        seguirOPausar();
    });
    setInterval(function() {
        if(quieto || Date.now() - ultimoUso < QUIETUD) return;
        quieto = true;
        seguirOPausar();
    }, REVISAR_QUIETUD);
    $(window).on("hashchange", actualizar);
    $(actualizar);

    return {
        activo: activo,
        conectado: conectado,
        actualizar: actualizar,
        ponerOyente: function(nuevo) { oyente = nuevo; },
    };
})();
