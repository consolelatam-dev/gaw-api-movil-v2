/**
 * Una tarea del docente (W-13): sus datos, lo que entregó cada alumno con su nota al lado, y los comentarios.
 * Las reglas están en el servidor: aquí se revisa solo que la nota se entienda, y se muestra en su fila lo que el servidor rechaza.
 *
 * acciones.alMostrar(tareaId)            esta pasa a ser la pantalla visible
 * acciones.alVolver()                    volver a la lista de la unidad
 * acciones.alEditar(unidadId, tareaId), acciones.alAsignar(tareaId)   abrir la ventana
 */
function crearPantallaDeTarea(acciones) {
    const RUTA = "ws/web/tareas-docente/tareas/";
    let tarea = null;
    let filas = [];
    let comentariosPedidos = false;
    // Si se abre otra tarea antes de que responda la primera, la respuesta vieja se descarta
    let visita = 0;
    const comentarios = crearComentariosDeTarea(function(tareaId) {
        return RUTA + tareaId + "/comentarios";
    });

    function pedir(ruta, opciones) {
        return $.ajax($.extend({ url: RUTA + ruta, dataType: "json" }, opciones));
    }

    function enviar(ruta, metodo, datos) {
        return pedir(ruta, { type: metodo, contentType: "application/json", data: JSON.stringify(datos) });
    }

    function avisar(lugar, texto) {
        $(lugar).text(texto || "").prop("hidden", !texto);
    }

    function abrir(tareaId) {
        const esta = ++visita;
        tarea = null;
        filas = [];
        comentariosPedidos = false;
        acciones.alMostrar(tareaId);
        $("#una-tarea-contenido, #una-tarea-acciones, #una-tarea-error").prop("hidden", true);
        $("#una-tarea-titulo").text("Tarea");
        comentarios.limpiar();
        $('a[href="#una-tarea-entregas"]').tab("show");
        avisar("#una-tarea-aviso", "Cargando tarea...");
        pedir(tareaId).done(function(respuesta) {
            if(esta !== visita) return;
            avisar("#una-tarea-aviso", null);
            tarea = respuesta.tarea;
            pintarTarea();
            pintarEntregas(respuesta.entregas);
            $("#una-tarea-contenido, #una-tarea-acciones").prop("hidden", false);
        }).fail(function(respuesta) {
            if(esta !== visita) return;
            avisar("#una-tarea-aviso", null);
            mostrarErrorConReintento("#una-tarea-error", mensajeDeError(respuesta, "No se pudo cargar la tarea. Revisa tu conexión e intenta de nuevo."), function() {
                abrir(tareaId);
            });
        });
    }

    function pintarTarea() {
        $("#una-tarea-titulo").text(tarea.titulo);
        $("#una-tarea-instrucciones").text(tarea.instrucciones || "Sin descripción");
        $("#una-tarea-fechas").text((tarea.abre || "-") + "\n" + (tarea.vence || "-"));
        $("#una-tarea-valor").text(tarea.valor + (tarea.valor === 1 ? " punto" : " puntos"));
    }

    // ---------- Entregas

    function nombreDe(alumno) {
        return [alumno.apellidos, alumno.nombres].filter(Boolean).join(", ");
    }

    function pintarEntregas(entregas) {
        filas = entregas.map(function(una) {
            return { alumno: una.alumno, nombre: nombreDe(una.alumno), entrega: una.entrega, corrigiendo: false, guardando: false, tr: $("<tr></tr>") };
        }).sort(function(a, b) {
            return a.nombre.localeCompare(b.nombre, "es");
        });
        filas.forEach(pintarFila);
        $("#una-tarea-tabla tbody").empty().append(filas.map(function(fila) { return fila.tr; }));
        $("#una-tarea-tabla").prop("hidden", filas.length === 0);
        $("#una-tarea-sin-alumnos").prop("hidden", filas.length > 0);
        contarPendientes();
    }

    function sinNota(fila) {
        return fila.entrega.estado === "entregada";
    }

    function contarPendientes() {
        const cuantas = filas.filter(sinNota).length;
        $("#una-tarea-por-calificar").text(cuantas > 0 ? cuantas + " por calificar" : "");
    }

    function pintarFila(fila) {
        const estados = {
            sin_entregar: ["label-danger", "No entregada"],
            entregada: ["label-warning", "Por calificar"],
            calificada: ["label-success", "Calificada"],
        };
        const estado = estados[fila.entrega.estado];
        fila.tr.empty().append(
            $("<td></td>", { "class": "font-w600", text: fila.nombre }),
            $("<td></td>", { text: fila.entrega.entregada_el || "-" }),
            $("<td></td>").append(enlaceAlArchivo(fila)),
            $("<td></td>").append($("<span></span>", { "class": "label " + estado[0], text: estado[1] })),
            $("<td></td>").append(calificacion(fila))
        );
    }

    function enlaceAlArchivo(fila) {
        if(!fila.entrega.archivo) return "-";
        return $("<a></a>", {
            href: RUTA + tarea.id + "/entregas/" + fila.alumno.id + "/archivo",
            target: "_blank",
            rel: "noopener",
            "class": "btn btn-sm btn-default",
            title: fila.entrega.archivo,
            style: "max-width: 220px; overflow: hidden; text-overflow: ellipsis;",
            "aria-label": "Abrir el archivo de " + fila.nombre,
        }).append($("<i></i>", { "class": "fa fa-download" }), " ", document.createTextNode(fila.entrega.archivo));
    }

    function calificacion(fila) {
        if(fila.entrega.estado === "sin_entregar") return "-";
        if(sinNota(fila) || fila.corrigiendo) return cuadroDeNota(fila);
        return [
            $("<strong></strong>", { text: fila.entrega.nota }), " de " + tarea.valor + " ",
            $("<button></button>", { type: "button", "class": "btn btn-xs btn-default push-10-l", text: "Corregir", "aria-label": "Corregir la nota de " + fila.nombre })
                .on("click", function() {
                    fila.corrigiendo = true;
                    pintarFila(fila);
                    fila.tr.find("input").focus().select();
                }),
        ];
    }

    function cuadroDeNota(fila) {
        // De texto y no de número: en uno de número, la rueda del mouse cambia la nota sin querer
        const cuadro = $("<input>", {
            type: "text",
            inputmode: "decimal",
            autocomplete: "off",
            "class": "form-control input-sm",
            style: "display: inline-block; width: 80px;",
            "aria-label": "Calificación de " + fila.nombre,
            value: fila.corrigiendo ? fila.entrega.nota : "",
        }).on("keydown", function(e) {
            if(e.which !== 13) return;
            e.preventDefault();
            guardarNota(fila, true);
        });
        const guardar = $("<button></button>", { type: "button", "class": "btn btn-sm btn-success", text: "Guardar" }).on("click", function() {
            guardarNota(fila, false);
        });
        const cancelar = $("<button></button>", { type: "button", "class": "btn btn-sm btn-default", text: "Cancelar" }).on("click", function() {
            fila.corrigiendo = false;
            pintarFila(fila);
        });
        return $("<div></div>").append(cuadro, " ", guardar, fila.corrigiendo ? [" ", cancelar] : "", $("<div></div>", { "class": "text-danger", role: "alert" }));
    }

    /** "8,5" o "8.5" -> 8.5. Null si no es una nota posible en esta tarea. */
    function leerNota(texto) {
        if(!/^\d+([.,]\d{1,2})?$/.test(texto)) return null;
        const nota = Number(texto.replace(",", "."));
        return nota <= tarea.valor ? nota : null;
    }

    function guardarNota(fila, pasarAlSiguiente) {
        if(fila.guardando) return;
        const cuadro = fila.tr.find("input");
        const nota = leerNota(cuadro.val().trim());
        if(nota === null) {
            errorEnFila(fila, "Escribe una nota de 0 a " + tarea.valor + ", con 2 decimales como máximo.");
            cuadro.focus();
            return;
        }
        const esta = visita;
        errorEnFila(fila, "");
        ocupada(fila, true);
        enviar(tarea.id + "/entregas/" + fila.alumno.id + "/nota", "PUT", { nota: nota, nota_anterior: fila.entrega.nota })
            .done(function(entrega) {
                if(esta !== visita) return;
                // Si mientras tanto el docente pasó a otra fila, no se le quita el cursor
                const sigueAqui = document.activeElement === cuadro[0];
                fila.guardando = false;
                fila.corrigiendo = false;
                fila.entrega = entrega;
                pintarFila(fila);
                contarPendientes();
                if(pasarAlSiguiente && sigueAqui) irAlSiguiente(fila);
            })
            .fail(function(respuesta) {
                if(esta !== visita) return;
                ocupada(fila, false);
                const error = respuesta.responseJSON && respuesta.responseJSON.error;
                if(error && error.codigo === "nota_cambiada") {
                    mostrarNotaDeOtroLado(fila, error);
                    return;
                }
                errorEnFila(fila, mensajeDeError(respuesta, "No se pudo guardar. Revisa tu conexión e intenta de nuevo."));
            });
    }

    /** Lo escrito queda en el cuadro. Si el docente vuelve a guardar, ya sabe qué nota está reemplazando. */
    function mostrarNotaDeOtroLado(fila, error) {
        const escrito = fila.tr.find("input").val();
        fila.entrega.nota = error.nota_actual;
        fila.entrega.estado = error.nota_actual === null ? "entregada" : "calificada";
        fila.corrigiendo = error.nota_actual !== null;
        pintarFila(fila);
        contarPendientes();
        fila.tr.find("input").val(escrito);
        errorEnFila(fila, error.nota_actual === null
            ? "La nota se quitó mientras escribías. Guarda otra vez para poner la tuya."
            : "La nota cambió mientras escribías: ahora es " + error.nota_actual + ". Guarda otra vez para reemplazarla, o cancela.");
    }

    function errorEnFila(fila, mensaje) {
        fila.tr.find("[role=alert]").text(mensaje);
    }

    function ocupada(fila, si) {
        fila.guardando = si;
        // readonly y no disabled: así el cursor no se pierde
        fila.tr.find("input").prop("readonly", si);
        fila.tr.find("td:last button").prop("disabled", si).first().text(si ? "Guardando..." : "Guardar");
    }

    /** El siguiente sin nota hacia abajo. Si no queda ninguno, el primero de arriba. */
    function irAlSiguiente(fila) {
        const lugar = filas.indexOf(fila);
        const siguiente = filas.slice(lugar + 1).concat(filas.slice(0, lugar)).filter(sinNota)[0];
        if(siguiente) siguiente.tr.find("input").focus();
    }

    // ---------- No perder lo escrito

    /** Mira la página y no las variables: si ya se fue a otra pantalla del menú, no hay nada que perder. */
    function hayEscrito() {
        if($("#una-tarea-contenido").length === 0) return false;
        const nota = filas.some(function(fila) {
            const cuadro = fila.tr.find("input");
            return cuadro.length > 0 && cuadro.val().trim() !== (fila.corrigiendo ? String(fila.entrega.nota) : "");
        });
        return nota || comentarios.hayEscrito();
    }

    /** Llama a seguir si no hay nada sin guardar, o si la persona acepta perderlo. */
    function siSePuedeSalir(seguir) {
        if(!hayEscrito()) return seguir();
        preguntarSiSePierde("Falta guardar", "Hay notas o un comentario sin guardar.", function() {
            filas.forEach(function(fila) {
                fila.corrigiendo = false;
                pintarFila(fila);
            });
            comentarios.descartar();
        }, seguir);
    }

    $("#una-tarea-volver").on("click", function() {
        siSePuedeSalir(acciones.alVolver);
    });
    $("#contenido-maestro-detalle-tarea-editar-tarea").on("click", function() {
        siSePuedeSalir(function() {
            acciones.alEditar(tarea.unidad, tarea.id);
        });
    });
    $("#contenido-maestro-detalle-tarea-asignar-tarea").on("click", function() {
        siSePuedeSalir(function() {
            acciones.alAsignar(tarea.id);
        });
    });
    $('a[href="#una-tarea-comentarios"]').on("shown.bs.tab", function() {
        if(comentariosPedidos || !tarea) return;
        comentariosPedidos = true;
        comentarios.abrir(tarea.id);
    });

    /** Si es la tarea que se está viendo ahora. */
    function muestra(tareaId) {
        return tarea !== null && tarea.id === tareaId && $("#contenido-maestro-detalle-tarea").is(":visible");
    }

    return { abrir: abrir, muestra: muestra, siSePuedeSalir: siSePuedeSalir, hayEscrito: hayEscrito };
}
