$(function() {
    const listaDeTareas = crearListaDelAlumno({
        alMostrar: function() {
            mostrarPantalla("#contenido-estudiante-tareas", null);
        },
        alAbrirTarea: function(tareaId) {
            pantallaDeTarea.abrir(tareaId);
        },
    });
    const pantallaDeTarea = crearTareaDelAlumno({
        alMostrar: function(tareaId) {
            mostrarPantalla("#contenido-estudiante-una-tarea", { tareaId: tareaId });
        },
        alVolver: listaDeTareas.mostrar,
    });

    const guardado = JSON.parse(sessionStorage.getItem("contenidoactivo"));
    if(guardado && guardado.contenido === "#contenido-estudiante-una-tarea" && guardado.data && guardado.data.tareaId) {
        pantallaDeTarea.abrir(guardado.data.tareaId);
    } else {
        listaDeTareas.mostrar();
    }

    function mostrarPantalla(contenido, data) {
        ocultarPantallas();
        sessionStorage.setItem("contenidoactivo", JSON.stringify({ contenido: contenido, data: data }));
        $(contenido).show();
    }

    function ocultarPantallas() {
        $("#contenido-estudiante-tareas, #contenido-estudiante-una-tarea")
            .hide().removeClass("ocultar-pantalla");
    }
});
