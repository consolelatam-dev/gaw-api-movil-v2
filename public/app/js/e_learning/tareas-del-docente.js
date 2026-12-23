/**
 * La lista de Tareas del docente: elegir curso y unidad, y ver las tareas agrupadas por tema.
 * Las ventanas de crear, editar y asignar están en ventanas-de-tareas.js. El detalle y calificar siguen en usuariosdocentes.js.
 * Las dos partes reciben el aviso por "acciones".
 *
 * acciones.alMostrar()          la lista pasa a ser la pantalla visible
 * acciones.alElegir(datos)      cambió la clase o la unidad: el detalle necesita saber cuál
 * acciones.alAbrirTarea(datos)  mostrar el detalle de una tarea, con sus entregas
 * acciones.alCrearTema(unidadId), acciones.alCrearTarea(unidadId), acciones.alEditarTema(tema)   abrir la ventana
 */
function crearListaDeTareas(acciones) {
    const RECORDADO = "tareas_docente";
    let clases = [];
    let clase = null;
    let unidad = null;
    // Cada pedido lleva un número: si se elige otra unidad antes de que responda, la respuesta vieja se descarta
    let ultimoPedido = 0;

    function pedir(opciones, alRecibir, reintentar) {
        const pedido = ++ultimoPedido;
        $("#tareas-docente-error").prop("hidden", true);
        $.ajax($.extend({ dataType: "json" }, opciones))
            .done(function(respuesta) {
                if(pedido === ultimoPedido) alRecibir(respuesta);
            })
            .fail(function(error) {
                if(pedido === ultimoPedido) mostrarError(error, reintentar);
            });
    }

    function mostrarError(error, reintentar) {
        avisar(null);
        $("#tareas-docente-error span").text(error.status === 401
            ? "Tu sesión terminó. Vuelve a entrar para seguir."
            : "No se pudieron cargar las tareas. Revisa tu conexión e intenta de nuevo.");
        $("#tareas-docente-error button").off("click").on("click", reintentar);
        $("#tareas-docente-error").prop("hidden", false);
    }

    function avisar(texto) {
        $("#tareas-docente-aviso").text(texto || "").prop("hidden", !texto);
    }

    /** Vuelve a pedir todo, porque calificar o editar cambia los números, y sigue en la misma clase y unidad. */
    function mostrar() {
        acciones.alMostrar();
        vaciarTabla();
        avisar("Cargando tareas...");
        pedir({ url: "ws/web/tareas-docente/clases" }, function(respuesta) {
            clases = respuesta.clases;
            $("#tareas-docente-titulo").text("Tareas por unidad" + (respuesta.ciclo ? ", " + respuesta.ciclo : ""));
            $("#tareas-docente-contenido").prop("hidden", clases.length === 0);
            if(clases.length === 0) {
                avisar("No tienes cursos asignados.");
                return;
            }
            pintarClases();
            const recordado = leerRecordado();
            elegirClase(recordado.clase, recordado.unidad);
        }, mostrar);
    }

    function pintarClases() {
        $("#tareas-docente-clase").empty().append(clases.map(function(una) {
            return $("<option></option>", { value: una.id, text: una.nombre });
        }));
    }

    function buscar(lista, id) {
        return lista.filter(function(uno) { return uno.id === id; })[0];
    }

    function elegirClase(claseId, unidadId) {
        clase = buscar(clases, claseId) || clases[0];
        $("#tareas-docente-clase").val(clase.id);
        elegirUnidad(buscar(clase.unidades, unidadId) ? unidadId : clase.unidad_inicial);
    }

    function elegirUnidad(unidadId) {
        unidad = buscar(clase.unidades, unidadId) || null;
        recordar();
        pintarUnidades();
        vaciarTabla();
        if(!unidad) {
            // Descarta lo que se haya pedido de la clase anterior
            ultimoPedido++;
            $("#tareas-docente-error").prop("hidden", true);
            avisar("Este curso no tiene unidades abiertas.");
            return;
        }
        acciones.alElegir(datosParaElDetalle());
        cargarTemas();
    }

    function pintarUnidades() {
        $("#tareas-docente-unidades").empty().append(clase.unidades.map(function(una) {
            const enlace = $("<a></a>", { href: "#", text: una.nombre }).on("click", function(e) {
                e.preventDefault();
                elegirUnidad(una.id);
            });
            if(una.por_calificar > 0) {
                enlace.append(" ", $("<span></span>", {
                    "class": "label label-warning",
                    text: una.por_calificar + " por calificar",
                }));
            }
            return $("<li></li>", { "class": una === unidad ? "active" : "" }).append(enlace);
        }));
    }

    function cargarTemas() {
        avisar("Cargando tareas...");
        pedir({ url: "ws/web/tareas-docente/unidades/" + unidad.id + "/temas" }, function(respuesta) {
            const temas = respuesta.temas;
            $("#contenido-maestro-temas-abrir-modal-nuevo-tema").prop("disabled", false);
            $("#contenido-maestro-tareas-abrir-modal-nueva-tarea").prop("disabled", temas.length === 0);
            if(temas.length === 0) {
                avisar("Esta unidad no tiene temas. Crea un tema para poder agregar tareas.");
                return;
            }
            avisar(null);
            temas.forEach(function(tema) {
                $("#tareas-docente-tabla tbody").append(filaDeTema(tema), tema.tareas.length
                    ? tema.tareas.map(filaDeTarea)
                    : $("<tr></tr>").append($("<td></td>", { colspan: 7, "class": "text-muted", text: "Este tema no tiene tareas." })));
            });
            $("#tareas-docente-tabla").prop("hidden", false);
        }, cargarTemas);
    }

    function vaciarTabla() {
        $("#tareas-docente-tabla").prop("hidden", true).find("tbody").empty();
        $("#contenido-maestro-temas-abrir-modal-nuevo-tema, #contenido-maestro-tareas-abrir-modal-nueva-tarea").prop("disabled", true);
    }

    function filaDeTema(tema) {
        const editar = $("<button></button>", { type: "button", "class": "btn btn-sm btn-default" })
            .append($("<i></i>", { "class": "fa fa-pencil" }), " Editar tema")
            .on("click", function() {
                acciones.alEditarTema(tema);
            });

        return $("<tr></tr>", { "class": "info" }).append(
            $("<td></td>", { colspan: 6 }).append(
                $("<strong></strong>", { text: "Tema: " + tema.titulo }), " ",
                $("<span></span>", { "class": "text-muted", text: tema.creditos_usados + " de " + tema.creditos + " créditos usados" })
            ),
            $("<td></td>", { "class": "text-center" }).append(editar)
        );
    }

    function filaDeTarea(tarea) {
        const abrir = $("<button></button>", {
            type: "button",
            "class": "btn btn-sm btn-info",
            text: tarea.por_calificar > 0 ? "Calificar" : "Abrir",
        }).on("click", function() {
            abrirTarea(tarea.id);
        });

        return $("<tr></tr>").append(
            $("<td></td>", { "class": "font-w600", text: tarea.titulo }),
            $("<td></td>", { text: tarea.abre || "-" }),
            $("<td></td>", { text: tarea.vence || "-" }),
            $("<td></td>", { "class": "text-right", text: tarea.valor }),
            $("<td></td>", { "class": "text-right", text: tarea.entregaron + " de " + tarea.asignados }),
            $("<td></td>", { "class": "text-right" + (tarea.por_calificar > 0 ? " font-w700 text-danger" : ""), text: tarea.por_calificar }),
            $("<td></td>", { "class": "text-center" }).append(abrir)
        );
    }

    /** El detalle de hoy necesita la tarea con sus entregas, y la ruta de siempre las da por unidad. Cambia en la W-13. */
    function abrirTarea(tareaId) {
        pedir({ url: "ws/web/tasks", type: "POST", data: { course_unit_id: unidad.id } }, function(respuesta) {
            const tarea = buscar(respuesta.records, tareaId);
            if(!tarea) {
                mostrar();
                return;
            }
            acciones.alAbrirTarea($.extend(datosParaElDetalle(), { tareaseleccionada: tarea }));
        }, function() {
            abrirTarea(tareaId);
        });
    }

    function datosParaElDetalle() {
        return { cursoseleccionado: { id: clase.id }, unidadseleccionada: { id: unidad.id } };
    }

    function recordar() {
        sessionStorage.setItem(RECORDADO, JSON.stringify({ clase: clase.id, unidad: unidad ? unidad.id : null }));
    }

    function leerRecordado() {
        return JSON.parse(sessionStorage.getItem(RECORDADO)) || {};
    }

    $("#tareas-docente-clase").on("change", function() {
        elegirClase(Number(this.value), null);
    });

    $("#contenido-maestro-temas-abrir-modal-nuevo-tema").on("click", function() {
        acciones.alCrearTema(unidad.id);
    });

    $("#contenido-maestro-tareas-abrir-modal-nueva-tarea").on("click", function() {
        acciones.alCrearTarea(unidad.id);
    });

    return { mostrar: mostrar };
}
