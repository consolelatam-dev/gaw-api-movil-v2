function crearContactosDeChat({ alAbrir }) {
    const lugar = $("#contactos-lista");
    const selector = $("#contactos-clase");
    const ES_DOCENTE = selector.length > 0;
    const CICLO = $("#chats").data("ciclo");
    let clases = [];
    let consulta = 0;

    function avisar(texto) {
        $("#contactos-aviso").text(texto);
    }

    function pedir(url, datos, alRecibir) {
        const esta = ++consulta;
        lugar.empty();
        $("#contactos-error").prop("hidden", true);
        avisar("Cargando...");
        $.getJSON(url, datos).done(function(respuesta) {
            if(esta !== consulta) return;
            avisar("");
            alRecibir(respuesta);
        }).fail(function(respuesta) {
            if(esta !== consulta) return;
            avisar("");
            mostrarErrorConReintento("#contactos-error", mensajeDeError(respuesta, "No pudimos conectar. Revisa tu conexión e intenta de nuevo."), function() {
                pedir(url, datos, alRecibir);
            });
        });
    }

    function abrir() {
        if(!ES_DOCENTE) {
            pedirContactos({}, "");
            return;
        }
        $("#contactos-elegir").prop("hidden", true);
        pedir("ws/web/tareas-docente/clases", {}, function(respuesta) {
            clases = respuesta.clases;
            if(clases.length === 0) avisar("No tienes clases asignadas.");
            else if(respuesta.ciclo !== CICLO) avisar("Tus clases son de " + respuesta.ciclo + ". Podrás escribir cuando empiece ese año.");
            else elegirClase();
        });
    }

    function elegirClase() {
        selector.empty().append(clases.map(function(clase) {
            return $("<option>", { value: clase.id, text: clase.nombre + ", " + clase.grado.nombre })[0];
        }));
        $("#contactos-elegir").prop("hidden", false);
        pedirDeLaClase();
    }

    function pedirDeLaClase() {
        const clase = clases.find(function(una) { return una.id === Number(selector.val()); });
        pedirContactos({ clase: clase.id }, clase.grado.nombre);
    }

    function pedirContactos(datos, grado) {
        pedir("ws/web/chats/contactos", datos, function(respuesta) {
            if(respuesta.contactos.length === 0) {
                avisar(ES_DOCENTE ? "Esta clase no tiene alumnos." : "No tienes cursos con docente este año.");
            }
            lugar.append(respuesta.contactos.map(function(contacto) { return fila(contacto, grado); }));
        });
    }

    function fila(contacto, grado) {
        return $("<button>", { type: "button", "class": "app-chat-fila" }).append(
            $("<span>", { "class": "app-chats-iniciales", "aria-hidden": "true", text: inicialesDeChat(contacto.nombre) }),
            $("<div>").append(
                $("<div>", { "class": "app-chat-con", text: contacto.nombre }),
                $("<div>", { "class": "app-chats-curso", text: contacto.curso })
            )
        ).on("click", function() { elegir(contacto, grado, $(this)); })[0];
    }

    function elegir(contacto, grado, boton) {
        const chat = { id: contacto.chat, con: contacto.nombre, curso: contacto.curso, grado: grado };
        if(chat.id !== null) {
            alAbrir(chat);
            return;
        }
        const esta = consulta;
        boton.prop("disabled", true);
        $.ajax({
            url: "ws/web/chats", type: "POST", dataType: "json", contentType: "application/json",
            data: JSON.stringify(ES_DOCENTE ? { clase: contacto.clase, alumno: contacto.alumno } : { clase: contacto.clase }),
        }).done(function(abierta) {
            if(esta !== consulta) return;
            chat.id = abierta.id;
            alAbrir(chat);
        }).fail(function(respuesta) {
            if(esta !== consulta) return;
            mostrarErrorConReintento("#contactos-error", mensajeDeError(respuesta, "No se pudo abrir la conversación."), function() {
                $("#contactos-error").prop("hidden", true);
                elegir(contacto, grado, boton);
            });
        }).always(function() {
            boton.prop("disabled", false);
        });
    }

    function cerrar() {
        consulta++;
    }

    selector.on("change", pedirDeLaClase);

    return { abrir: abrir, cerrar: cerrar };
}
