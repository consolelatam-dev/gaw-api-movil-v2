function crearListaDeChats({ alAbrir }) {
    const lugar = $("#chats-lista");
    const boton = $("#chats-anteriores");
    const cajon = $("#chats-deslizar");
    const HOY = $("#chats").data("hoy");
    const leidas = {};
    const CICLO = $("#chats").data("ciclo");
    let chats = [];
    let hayMas = false;
    let cargada = false;
    let pidiendo = false;
    let otraVez = false;
    let elegida = null;

    function fechaCorta(iso) {
        const [dia, hora] = fechaDeChat(iso).split(" ");
        return dia === HOY ? hora : dia;
    }

    function fila(chat) {
        const ultimo = (chat.ultimo.mio ? "Tú: " : "") + chat.ultimo.texto;
        const derecha = $("<div>").append($("<small>", { "class": "text-muted", text: fechaCorta(chat.ultimo.fecha) }));
        if(chat.sin_leer > 0) {
            derecha.append($("<div>").append($("<span>", { "class": "badge badge-danger", text: chat.sin_leer, "aria-label": chat.sin_leer + " sin leer" })));
        }
        if(chat.solo_lectura) derecha.append($("<div>").append($("<span>", { "class": "label label-default", text: "Solo lectura" })));

        return $("<button>", { type: "button", "class": "app-chat-fila", "aria-current": chat.id === elegida ? "true" : null }).data("chat", chat.id).append(
            $("<span>", { "class": "app-chats-iniciales", "aria-hidden": "true", text: inicialesDeChat(chat.con) }),
            $("<div>").append(
                $("<div>", { "class": "app-chat-con", text: chat.con }),
                $("<div>", { "class": "app-chats-curso", text: chat.curso + ", " + chat.grado + (chat.ciclo === CICLO ? "" : ", " + chat.ciclo) }),
                $("<div>", { "class": "app-chat-ultimo", text: ultimo })
            ),
            derecha
        ).on("click", function() { alAbrir(chat); })[0];
    }

    function dibujar() {
        const arriba = cajon.scrollTop();
        const conFoco = lugar.find(":focus").data("chat");
        lugar.empty().append(chats.map(fila));
        cajon.scrollTop(arriba);
        if(conFoco) lugar.children().filter(function() { return $(this).data("chat") === conFoco; }).focus();
        $("#chats-aviso").text(cargada && chats.length === 0 ? "Todavía no tienes mensajes. Toca \"Nuevo mensaje\" para escribir el primero." : "");
        boton.prop("hidden", !hayMas);
    }

    function ponerEncima(pagina) {
        const nuevos = pagina.chats.map(function(chat) { return chat.id; });
        const resto = pagina.hay_mas ? chats.filter(function(chat) { return !nuevos.includes(chat.id); }) : [];
        hayMas = resto.length > 0 ? hayMas : pagina.hay_mas;
        chats = pagina.chats.concat(resto);
        chats.forEach(quitarSiSeLeyo);
    }

    /** La respuesta pudo salir del servidor antes de que se guardara la lectura: sin esto, el número volvería. */
    function quitarSiSeLeyo(chat) {
        if(chat.ultimo.id <= leidas[chat.id]) chat.sin_leer = 0;
    }

    function anotarLeida(id, hasta) {
        leidas[id] = hasta;
        chats.forEach(quitarSiSeLeyo);
        dibujar();
    }

    function anotarUltimo(id, mensaje) {
        const chat = chats.find(function(uno) { return uno.id === id; });
        if(!chat) {
            actualizar();
            return;
        }
        if(mensaje.id > chat.ultimo.id) chat.ultimo = mensaje;
        chats.sort(function(uno, otro) { return otro.ultimo.id - uno.ultimo.id; });
        dibujar();
    }

    function elegir(id) {
        elegida = id;
        dibujar();
    }

    function actualizar() {
        if(pidiendo) {
            otraVez = true;
            return;
        }
        pidiendo = true;
        $("#chats-error").prop("hidden", true);
        if(!cargada) $("#chats-aviso").text("Cargando...");
        $.getJSON("ws/web/chats").done(function(pagina) {
            cargada = true;
            ponerEncima(pagina);
            dibujar();
        }).fail(function(respuesta) {
            if(!cargada) $("#chats-aviso").text("");
            mostrarErrorConReintento("#chats-error", mensajeDeError(respuesta, cargada
                ? "Puede haber mensajes más nuevos: no pudimos conectar."
                : "No pudimos conectar. Revisa tu conexión e intenta de nuevo."), actualizar);
        }).always(function() {
            pidiendo = false;
            if(!otraVez) return;
            otraVez = false;
            actualizar();
        });
    }

    boton.on("click", function() {
        boton.prop("disabled", true);
        $.getJSON("ws/web/chats", { antes_de: chats[chats.length - 1].ultimo.id }).done(function(pagina) {
            const tengo = chats.map(function(chat) { return chat.id; });
            chats = chats.concat(pagina.chats.filter(function(chat) { return !tengo.includes(chat.id); }));
            hayMas = pagina.hay_mas;
            dibujar();
        }).fail(function(respuesta) {
            mostrarErrorConReintento("#chats-error", mensajeDeError(respuesta, "No se pudieron cargar las anteriores."), function() {
                $("#chats-error").prop("hidden", true);
                boton.click();
            });
        }).always(function() {
            boton.prop("disabled", false);
        });
    });

    return { actualizar: actualizar, anotarLeida: anotarLeida, anotarUltimo: anotarUltimo, elegir: elegir };
}

function inicialesDeChat(nombre) {
    return nombre.trim().split(/\s+/).slice(0, 2).map(function(palabra) { return Array.from(palabra)[0]; }).join("").toUpperCase();
}

function fechaDeChat(iso) {
    const [anio, mes, dia] = iso.slice(0, 10).split("-");
    return dia + "/" + mes + "/" + anio + " " + iso.slice(11, 16);
}
