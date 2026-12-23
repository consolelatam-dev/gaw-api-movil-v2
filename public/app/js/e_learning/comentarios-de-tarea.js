/**
 * Los comentarios de una tarea, iguales para el docente y para el alumno. Usa la vista comentarios_de_tarea.
 *
 * ruta(tareaId)   la dirección de los comentarios de esa tarea
 */
function crearComentariosDeTarea(ruta) {
    let tareaId = null;
    // Si se abre otra tarea antes de que responda la primera, la respuesta vieja se descarta
    let visita = 0;

    function avisar(texto) {
        $("#una-tarea-comentarios-aviso").text(texto || "").prop("hidden", !texto);
    }

    /** Deja todo vacío, para que no se vea nada de la tarea anterior. */
    function limpiar() {
        visita++;
        tareaId = null;
        avisar(null);
        errorAlComentar("");
        descartar();
        $("#una-tarea-comentarios-lista").empty();
        $("#una-tarea-comentarios-anteriores, #una-tarea-comentarios-error").prop("hidden", true);
    }

    function abrir(id) {
        limpiar();
        tareaId = id;
        pedir();
    }

    function pedir(antesDe) {
        const esta = visita;
        const anteriores = $("#una-tarea-comentarios-anteriores");
        const boton = anteriores.find("button").prop("disabled", true);
        const lista = $("#una-tarea-comentarios-lista");
        $("#una-tarea-comentarios-error").prop("hidden", true);
        if(!antesDe && lista.children().length === 0) avisar("Cargando comentarios...");
        $.ajax({ url: ruta(tareaId) + (antesDe ? "?antes_de=" + antesDe : ""), dataType: "json" }).done(function(pagina) {
            if(esta !== visita) return;
            if(!antesDe) lista.empty();
            lista.prepend(pagina.comentarios.map(filaDeComentario));
            avisar(lista.children().length === 0 ? "Todavía no hay comentarios." : null);
            anteriores.prop("hidden", !pagina.hay_mas);
            boton.off("click").on("click", function() {
                pedir(pagina.comentarios[0].id);
            });
        }).fail(function(respuesta) {
            if(esta !== visita) return;
            avisar(null);
            mostrarErrorConReintento("#una-tarea-comentarios-error", mensajeDeError(respuesta, "No se pudieron cargar los comentarios. Revisa tu conexión e intenta de nuevo."), function() {
                pedir(antesDe);
            });
        }).always(function() {
            boton.prop("disabled", false);
        });
    }

    function filaDeComentario(comentario) {
        return $("<li></li>", { "class": "list-group-item" }).append(
            $("<strong></strong>", { text: comentario.autor }), " ",
            comentario.es_docente ? $("<span></span>", { "class": "label label-info", text: "Docente" }) : "", " ",
            $("<small></small>", { "class": "text-muted", text: comentario.fecha }),
            $("<div></div>", { style: "word-wrap: break-word;", text: comentario.texto })
        );
    }

    function errorAlComentar(mensaje) {
        $("#una-tarea-comentario-nuevo [role=alert]").text(mensaje);
    }

    function comentar() {
        const cuadro = $("#una-tarea-comentario");
        const boton = $("#una-tarea-comentario-enviar");
        const texto = cuadro.val().trim();
        if(boton.prop("disabled") || texto === "") return;
        const esta = visita;
        errorAlComentar("");
        boton.prop("disabled", true).text("Enviando...");
        cuadro.prop("readonly", true);
        $.ajax({
            url: ruta(tareaId), type: "POST", dataType: "json",
            contentType: "application/json", data: JSON.stringify({ texto: texto }),
        }).done(function() {
            if(esta !== visita) return;
            cuadro.val("");
            pedir();
        }).fail(function(respuesta) {
            if(esta !== visita) return;
            errorAlComentar(mensajeDeError(respuesta, respuesta.status === 0
                ? "Se cortó la conexión. Antes de enviar otra vez, revisa si ya aparece."
                : "No se pudo enviar. Intenta de nuevo."));
        }).always(function() {
            boton.prop("disabled", false).text("Enviar");
            cuadro.prop("readonly", false);
        });
    }

    function hayEscrito() {
        const cuadro = $("#una-tarea-comentario");
        return cuadro.length > 0 && cuadro.val().trim() !== "";
    }

    function descartar() {
        $("#una-tarea-comentario").val("");
    }

    $("#una-tarea-comentario-enviar").on("click", comentar);
    $("#una-tarea-comentario").on("keydown", function(e) {
        if(e.which !== 13) return;
        e.preventDefault();
        comentar();
    });

    return { limpiar: limpiar, abrir: abrir, hayEscrito: hayEscrito, descartar: descartar };
}
