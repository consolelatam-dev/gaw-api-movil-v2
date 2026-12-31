$(function() {
    const ventanas = crearVentanasDeTareas(function() {
        listaDeTareas.mostrar();
    }, function(tareaId) {
        // Sin quitarle lo que haya escrito, ni sacarlo de donde esté
        if(pantallaDeTarea.muestra(tareaId) && !pantallaDeTarea.hayEscrito()) pantallaDeTarea.abrir(tareaId);
    });
    const listaDeTareas = crearListaDeTareas({
        alMostrar: function() {
            agregarContenidoASesionStorage("#contenido-maestro-tareas", null);
        },
        alAbrirTarea: function(tareaId) {
            pantallaDeTarea.abrir(tareaId);
        },
        alCrearTema: ventanas.nuevoTema,
        alEditarTema: ventanas.editarTema,
        alCrearTarea: ventanas.nuevaTarea,
    });
    const pantallaDeTarea = crearPantallaDeTarea({
        alMostrar: function(tareaId) {
            agregarContenidoASesionStorage("#contenido-maestro-detalle-tarea", { tareaId: tareaId });
        },
        alVolver: listaDeTareas.mostrar,
        alEditar: ventanas.editarTarea,
        alAsignar: ventanas.asignar,
    });
    cuidarLoEscrito(function() {
        return pantallaDeTarea.hayEscrito() || ventanas.hayCambios();
    }, function(seguir) {
        pantallaDeTarea.siSePuedeSalir(function() {
            ventanas.siSePuedeSalir(seguir);
        });
    });

    const contenidoGuardado = JSON.parse(sessionStorage.getItem("contenidoactivo"));
    if(contenidoGuardado && contenidoGuardado.contenido == "#contenido-maestro-detalle-tarea" && contenidoGuardado.data && contenidoGuardado.data.tareaId) {
        pantallaDeTarea.abrir(contenidoGuardado.data.tareaId);
    } else {
        listaDeTareas.mostrar();
    }

    function agregarContenidoASesionStorage(contenido, data) {
        ocultarPantallas();
        sessionStorage.removeItem("contenidoactivo");
        let jsoncontenido = {
            contenido: contenido,
            data: data,
        };
        sessionStorage.setItem("contenidoactivo", JSON.stringify(jsoncontenido));
        $(contenido).show();
    }

    function ocultarPantallas() {
        $("#contenido-maestro-tareas").hide();
        $("#contenido-maestro-detalle-tarea").hide();

        if($("#contenido-maestro-tareas").hasClass("ocultar-pantalla")) {
            $("#contenido-maestro-tareas").removeClass("ocultar-pantalla");
        }

        if($("#contenido-maestro-detalle-tarea").hasClass("ocultar-pantalla")) {
            $("#contenido-maestro-detalle-tarea").removeClass("ocultar-pantalla");
        }
    }
});
