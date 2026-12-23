/**
 * Cómo se muestra cada estado de una tarea. Lo decide el servidor. Lo usan la lista y la pantalla de una tarea.
 * Es var y no const: el archivo se carga otra vez al volver a entrar a Tareas, y un const repetido da error.
 */
var ESTADOS_DE_MI_TAREA = {
    pendiente: ["label-warning", "Pendiente"],
    atrasada: ["label-danger", "Atrasada"],
    vencida: ["label-default", "Vencida"],
    entregada: ["label-info", "Entregada"],
    calificada: ["label-success", "Calificada"],
    proxima: ["label-default", "Próxima"],
    no_asignada: ["label-default", "No asignada"],
};

/**
 * La lista de Tareas del alumno (W-14): las tareas de todos sus cursos, con filtros, y los temas de cada unidad.
 * El servidor las manda ordenadas; aquí solo se filtran.
 *
 * acciones.alMostrar()            la lista pasa a ser la pantalla visible
 * acciones.alAbrirTarea(tareaId)  mostrar una tarea
 */
function crearListaDelAlumno(acciones) {
    const RUTA = "ws/web/tareas-alumno/";
    const RECORDADO = "tareas_alumno";
    const FILTROS = [
        { id: "por_entregar", nombre: "Por entregar", estados: ["pendiente", "atrasada"], vacia: "No tienes tareas por entregar." },
        { id: "entregadas", nombre: "Entregadas, sin calificar", estados: ["entregada"], vacia: "No tienes entregas esperando nota." },
        { id: "calificadas", nombre: "Calificadas", estados: ["calificada"], vacia: "No tienes tareas calificadas." },
        { id: "vencidas", nombre: "Vencidas", estados: ["vencida"], vacia: "No tienes tareas vencidas." },
        { id: "todas", nombre: "Todas", estados: null, vacia: "No hay tareas." },
    ];
    let cursos = [];
    let tareas = [];
    let elegido = {};
    // Cada pedido lleva un número: si se elige otra cosa antes de que responda, la respuesta vieja se descarta
    let ultimoPedido = 0;
    let ultimoPedidoDeTemas = 0;

    function avisar(lugar, texto) {
        $(lugar).text(texto || "").prop("hidden", !texto);
    }

    function buscar(lista, id) {
        return lista.filter(function(uno) { return uno.id === id; })[0];
    }

    /** Vuelve a pedir todo, porque entregar cambia los estados, y sigue con los mismos filtros. */
    function mostrar() {
        const pedido = ++ultimoPedido;
        acciones.alMostrar();
        $("#mis-tareas-contenido, #mis-tareas-error").prop("hidden", true);
        avisar("#mis-tareas-aviso", "Cargando tareas...");
        $.ajax({ url: RUTA + "tareas", dataType: "json" }).done(function(respuesta) {
            if(pedido !== ultimoPedido) return;
            cursos = respuesta.cursos;
            tareas = respuesta.tareas;
            $("#mis-tareas-titulo").text("Mis tareas" + (respuesta.grado ? ": " + respuesta.grado : ""));
            avisar("#mis-tareas-aviso", cursos.length === 0 ? "Todavía no tienes cursos." : null);
            $("#mis-tareas-contenido").prop("hidden", cursos.length === 0);
            if(cursos.length === 0) return;
            leerElegido();
            pintarFiltros();
            pintarTareas();
            elegirCursoDeTemas(elegido.cursoDeTemas, elegido.unidad);
        }).fail(function(error) {
            if(pedido !== ultimoPedido) return;
            avisar("#mis-tareas-aviso", null);
            mostrarErrorConReintento("#mis-tareas-error", mensajeDeError(error, "No se pudieron cargar las tareas. Revisa tu conexión e intenta de nuevo."), mostrar);
        });
    }

    // ---------- Tareas

    function pintarFiltros() {
        $("#mis-tareas-curso").empty().append($("<option></option>", { value: "", text: "Todos los cursos" }), cursos.map(opcion)).val(elegido.curso || "");
        $("#mis-tareas-estado").empty().append(FILTROS.map(opcion)).val(elegido.estado);
    }

    function opcion(uno) {
        return $("<option></option>", { value: uno.id, text: uno.nombre });
    }

    function pintarTareas() {
        const filtro = buscar(FILTROS, elegido.estado);
        const visibles = tareas.filter(function(tarea) {
            return (!elegido.curso || tarea.curso_id === elegido.curso) && (!filtro.estados || filtro.estados.indexOf(tarea.estado) >= 0);
        });
        $("#mis-tareas-tabla tbody").empty().append(visibles.map(filaDeTarea));
        $("#mis-tareas-tabla").prop("hidden", visibles.length === 0);
        avisar("#mis-tareas-vacia", visibles.length === 0 ? filtro.vacia : null);
    }

    function filaDeTarea(tarea) {
        const estado = ESTADOS_DE_MI_TAREA[tarea.estado];
        const abrir = $("<button></button>", {
            type: "button",
            "class": "btn btn-sm " + (tarea.puede_entregar ? "btn-success" : "btn-info"),
            text: tarea.puede_entregar ? "Entregar" : "Abrir",
            "aria-label": (tarea.puede_entregar ? "Entregar " : "Abrir ") + tarea.titulo,
        }).on("click", function() {
            acciones.alAbrirTarea(tarea.id);
        });

        return $("<tr></tr>").append(
            $("<td></td>", { "class": "font-w600", text: tarea.titulo }),
            $("<td></td>", { text: tarea.curso }),
            $("<td></td>", { text: tarea.unidad }),
            $("<td></td>", { text: tarea.vence || "-" }),
            $("<td></td>").append($("<span></span>", { "class": "label " + estado[0], text: estado[1] })),
            $("<td></td>", { "class": "text-right", text: tarea.estado === "calificada" ? tarea.nota + " de " + tarea.valor : "-" }),
            $("<td></td>", { "class": "text-center" }).append(abrir)
        );
    }

    // ---------- Temas

    function elegirCursoDeTemas(cursoId, unidadId) {
        const curso = buscar(cursos, cursoId) || cursos[0];
        elegido.cursoDeTemas = curso.id;
        $("#mis-temas-curso").empty().append(cursos.map(opcion)).val(curso.id);
        elegirUnidad(curso, buscar(curso.unidades, unidadId) || curso.unidades[0]);
    }

    function elegirUnidad(curso, unidad) {
        elegido.unidad = unidad ? unidad.id : null;
        recordar();
        $("#mis-temas-unidades").empty().append(curso.unidades.map(function(una) {
            const enlace = $("<a></a>", { href: "#", text: una.nombre }).on("click", function(e) {
                e.preventDefault();
                elegirUnidad(curso, una);
            });
            return $("<li></li>", { "class": una === unidad ? "active" : "" }).append(enlace);
        }));
        // Descarta lo que se haya pedido de la unidad anterior
        ultimoPedidoDeTemas++;
        $("#mis-temas-lista").empty();
        $("#mis-temas-error").prop("hidden", true);
        avisar("#mis-temas-aviso", unidad ? null : "Este curso no tiene unidades abiertas.");
        if(unidad && $("#mis-tareas-temas").hasClass("active")) cargarTemas();
    }

    function cargarTemas() {
        const pedido = ++ultimoPedidoDeTemas;
        $("#mis-temas-error").prop("hidden", true);
        avisar("#mis-temas-aviso", "Cargando temas...");
        $.ajax({ url: RUTA + "unidades/" + elegido.unidad + "/temas", dataType: "json" }).done(function(respuesta) {
            if(pedido !== ultimoPedidoDeTemas) return;
            avisar("#mis-temas-aviso", respuesta.temas.length === 0 ? "Esta unidad no tiene temas." : null);
            $("#mis-temas-lista").empty().append(respuesta.temas.map(filaDeTema));
        }).fail(function(error) {
            if(pedido !== ultimoPedidoDeTemas) return;
            avisar("#mis-temas-aviso", null);
            mostrarErrorConReintento("#mis-temas-error", mensajeDeError(error, "No se pudieron cargar los temas. Revisa tu conexión e intenta de nuevo."), cargarTemas);
        });
    }

    function filaDeTema(tema) {
        return $("<li></li>", { "class": "list-group-item" }).append(
            $("<strong></strong>", { text: tema.titulo }), " ",
            $("<span></span>", { "class": "text-muted", text: tema.creditos + (tema.creditos === 1 ? " crédito" : " créditos") }),
            $("<div></div>", { style: "white-space: pre-line; word-wrap: break-word;", text: tema.descripcion || "Sin descripción" })
        );
    }

    // ---------- Recordar los filtros

    function recordar() {
        sessionStorage.setItem(RECORDADO, JSON.stringify(elegido));
    }

    /** Lo que ya no existe vuelve a lo de siempre: todos los cursos, por entregar. */
    function leerElegido() {
        elegido = JSON.parse(sessionStorage.getItem(RECORDADO)) || {};
        if(!buscar(cursos, elegido.curso)) elegido.curso = null;
        if(!buscar(FILTROS, elegido.estado)) elegido.estado = FILTROS[0].id;
    }

    $("#mis-tareas-curso").on("change", function() {
        elegido.curso = Number(this.value) || null;
        recordar();
        pintarTareas();
    });
    $("#mis-tareas-estado").on("change", function() {
        elegido.estado = this.value;
        recordar();
        pintarTareas();
    });
    $("#mis-temas-curso").on("change", function() {
        elegirCursoDeTemas(Number(this.value), null);
    });
    $('a[href="#mis-tareas-temas"]').on("shown.bs.tab", function() {
        if(elegido.unidad) cargarTemas();
    });

    return { mostrar: mostrar };
}
