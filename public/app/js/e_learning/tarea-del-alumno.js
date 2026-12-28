/**
 * Una tarea del alumno (W-14): sus datos, su entrega y los comentarios.
 * Qué se puede hacer (entregar, cambiar) lo dice el servidor, y al recibir el archivo lo revisa otra vez.
 *
 * acciones.alMostrar(tareaId)   esta pasa a ser la pantalla visible
 * acciones.alVolver()           volver a la lista
 */
function crearTareaDelAlumno(acciones) {
    const RUTA = "ws/web/tareas-alumno/tareas/";
    let tarea = null;
    let archivo = null;
    // Si se abre otra tarea antes de que responda la primera, la respuesta vieja se descarta
    let visita = 0;
    const comentarios = crearComentariosDeTarea(function(tareaId) {
        return RUTA + tareaId + "/comentarios";
    });

    function abrir(tareaId) {
        const esta = ++visita;
        tarea = null;
        soltarArchivo();
        // Si la tarea anterior todavía estaba subiendo su archivo, su respuesta se descarta y nadie más enciende el botón
        ocupado(false);
        comentarios.limpiar();
        acciones.alMostrar(tareaId);
        $("#mi-tarea-contenido, #mi-tarea-error").prop("hidden", true);
        $("#mi-tarea-titulo").text("Tarea");
        $("#mi-tarea-aviso").text("Cargando tarea...").prop("hidden", false);
        $.ajax({ url: RUTA + tareaId, dataType: "json" }).done(function(respuesta) {
            if(esta !== visita) return;
            pintar(respuesta);
            $("#mi-tarea-contenido").prop("hidden", false);
            // Sin asignar no se comenta (regla 7)
            $("#mi-tarea-comentarios").prop("hidden", tarea.estado === "no_asignada");
            if(tarea.estado !== "no_asignada") comentarios.abrir(tareaId);
        }).fail(function(respuesta) {
            if(esta !== visita) return;
            mostrarErrorConReintento("#mi-tarea-error", mensajeDeError(respuesta, "No se pudo cargar la tarea. Revisa tu conexión e intenta de nuevo."), function() {
                abrir(tareaId);
            });
        }).always(function() {
            if(esta === visita) $("#mi-tarea-aviso").prop("hidden", true);
        });
    }

    function pintar(respuesta) {
        tarea = respuesta;
        const estado = ESTADOS_DE_MI_TAREA[tarea.estado];
        $("#mi-tarea-titulo").text(tarea.titulo);
        $("#mi-tarea-lugar").text([tarea.curso, tarea.unidad, tarea.tema].join(" / "));
        $("#mi-tarea-estado").attr("class", "label " + estado[0]).text(estado[1]);
        $("#mi-tarea-instrucciones").text(tarea.instrucciones || "Sin descripción");
        $("#mi-tarea-abre").text(tarea.abre || "-");
        $("#mi-tarea-vence").text(tarea.vence || "Sin fecha límite");
        $("#mi-tarea-valor").text(enPuntos(tarea.valor));
        pintarEntrega();
    }

    function enPuntos(valor) {
        return valor + (valor === 1 ? " punto" : " puntos");
    }

    // ---------- La entrega

    function pintarEntrega() {
        const mensajes = {
            no_asignada: "Tu docente todavía no te asignó esta tarea.",
            proxima: "Podrás entregarla desde el " + tarea.abre + ".",
            pendiente: "Todavía no entregaste esta tarea.",
            atrasada: "El plazo ya terminó, pero tu docente acepta entregas atrasadas.",
            vencida: "El plazo terminó y esta tarea no acepta atrasos.",
            entregada: "Entregaste tu archivo" + (tarea.entregada_el ? " el " + tarea.entregada_el : "") + ".",
            calificada: "Entregaste tu archivo" + (tarea.entregada_el ? " el " + tarea.entregada_el : "") + ".",
        };
        const hecha = tarea.estado === "entregada" || tarea.estado === "calificada";
        $("#mi-entrega-mensaje").text(mensajes[tarea.estado]);
        $("#mi-entrega-hecha").prop("hidden", !hecha);
        $("#mi-entrega-nota").text(tarea.estado === "calificada" ? tarea.nota + " de " + enPuntos(tarea.valor) : "Sin calificar");
        // Se abre en otra pestaña con un enlace que vence: por eso se pide uno nuevo en cada clic
        $("#mi-entrega-abrir").prop("hidden", !tarea.archivo)
            .attr({ href: "ws/web/entregas/" + tarea.asignacion + "/archivo", title: tarea.archivo })
            .empty().append($("<i></i>", { "class": "fa fa-download" }), " ", document.createTextNode(tarea.archivo || ""));
        $("#mi-entrega-elegir").prop("hidden", !tarea.puede_entregar && !tarea.puede_cambiar);
        $("#mi-entrega-tope").text("Imagen, PDF, Word, Excel o texto. Hasta " + enMegas(tarea.maximo_bytes) + ".");
        pintarArchivo();
    }

    function pintarArchivo() {
        $("#mi-entrega-archivo").text(archivo ? archivo.name + " (" + enMegas(archivo.size) + ")" : "")
            .prop("hidden", !archivo);
        $("#mi-entrega-buscar span").text(archivo ? "Elegir otro" : (tarea && tarea.puede_cambiar ? "Cambiar entrega" : "Elegir archivo"));
        $("#mi-entrega-enviar span").text(tarea && tarea.puede_cambiar ? "Reemplazar" : "Entregar");
        $("#mi-entrega-enviar").prop("disabled", !archivo);
    }

    function enMegas(bytes) {
        if(bytes < 100000) return Math.max(1, Math.round(bytes / 1000)) + " KB";
        // Hacia abajo: si el tope es 2.09 MB, no se promete 2.1
        return Math.floor(bytes / 100000) / 10 + " MB";
    }

    function errorEnEntrega(mensaje) {
        $("#mi-entrega-error").text(mensaje);
    }

    function soltarArchivo() {
        archivo = null;
        // Vacío, para que elegir el mismo archivo otra vez también avise
        $("#mi-entrega-input").val("");
        errorEnEntrega("");
        pintarArchivo();
    }

    function elegir() {
        const nuevo = this.files[0];
        if(!nuevo) return; // Cerró la ventana sin elegir: queda el que estaba
        soltarArchivo();
        if(nuevo.size > tarea.maximo_bytes) {
            errorEnEntrega(muyGrande(tarea.maximo_bytes));
            return;
        }
        archivo = nuevo;
        pintarArchivo();
    }

    function muyGrande(maximo) {
        return "El archivo pesa más de lo permitido: el máximo es " + enMegas(maximo) + ". Elige uno más liviano.";
    }

    function enviar() {
        if(!archivo || $("#mi-entrega-enviar").prop("disabled")) return;
        const esta = visita;
        const datos = new FormData();
        datos.append("archivo", archivo);
        errorEnEntrega("");
        ocupado(true);
        $.ajax({
            url: RUTA + tarea.id + "/entrega" + (tarea.puede_cambiar ? "/cambio" : ""), type: "POST", dataType: "json",
            data: datos, contentType: false, processData: false,
        }).done(function(respuesta) {
            if(esta !== visita) return;
            ocupado(false);
            soltarArchivo();
            pintar(respuesta);
            $.notify({ icon: "fa fa-check", message: "Tarea entregada." }, { type: "success", z_index: 10000, delay: 5000 });
        }).fail(function(respuesta) {
            if(esta !== visita) return;
            ocupado(false);
            errorEnEntrega(motivo(respuesta));
        });
    }

    function motivo(respuesta) {
        const error = respuesta.responseJSON && respuesta.responseJSON.error;
        if(error && error.maximo_bytes) return muyGrande(error.maximo_bytes);
        return mensajeDeError(respuesta, respuesta.status === 0
            ? "Se cortó la conexión. Antes de intentar otra vez, vuelve a Mis tareas y revisa si ya aparece entregada."
            : "No se pudo entregar. Intenta de nuevo.");
    }

    function ocupado(si) {
        $("#mi-entrega-buscar").prop("disabled", si);
        $("#mi-entrega-enviar").prop("disabled", si);
        if(si) $("#mi-entrega-enviar span").text("Subiendo...");
        else pintarArchivo();
    }

    // ---------- No perder lo que falta enviar

    /** Mira la página y no solo las variables: si ya se fue a otra pantalla del menú, no hay nada que perder. */
    function hayEscrito() {
        return $("#mi-tarea-contenido").length > 0 && (archivo !== null || comentarios.hayEscrito());
    }

    /** Llama a seguir si no hay nada sin enviar, o si la persona acepta perderlo. */
    function siSePuedeSalir(seguir) {
        if(!hayEscrito()) return seguir();
        preguntarSiSePierde("Falta enviar", "Hay un archivo o un comentario sin enviar.", function() {
            soltarArchivo();
            comentarios.descartar();
        }, seguir);
    }

    $("#mi-tarea-volver").on("click", function() {
        siSePuedeSalir(acciones.alVolver);
    });
    $("#mi-entrega-buscar").on("click", function() {
        $("#mi-entrega-input").trigger("click");
    });
    $("#mi-entrega-input").on("change", elegir);
    $("#mi-entrega-enviar").on("click", enviar);
    cuidarLoEscrito(hayEscrito, siSePuedeSalir);

    return { abrir: abrir, siSePuedeSalir: siSePuedeSalir, hayEscrito: hayEscrito };
}
