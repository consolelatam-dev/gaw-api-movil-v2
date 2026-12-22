$(function() {
    function obtenerFechaFormatoISO8601(fechaHoraString) {
        let fechaHora = new Date(fechaHoraString);
        let year = fechaHora.getFullYear();
        let month = ("0" + (fechaHora.getMonth() + 1)).slice(-2); // Los meses comienzan desde 0, así que sumamos 1
        let day = ("0" + fechaHora.getDate()).slice(-2);
        let hours = ("0" + fechaHora.getHours()).slice(-2);
        let minutes = ("0" + fechaHora.getMinutes()).slice(-2);
        let seconds = ("0" + fechaHora.getSeconds()).slice(-2);
        let fechaHoraISO8601 = year + "-" + month + "-" + day + "T" + hours + ":" + minutes + ":" + seconds;
        return fechaHoraISO8601;
    }

    sesionActivaContenido = function() {
        let contenidoActivo = sessionStorage.getItem("contenidoactivo");

        if(contenidoActivo) {
            ocultarPantallas();

            let jsonObtenido = JSON.parse(contenidoActivo);
            let contenido = jsonObtenido.contenido;
            let data = jsonObtenido.data;

            switch(contenido){  
                case '#contenido-cursos':
                    cursos();
                break
                case '#contenido-unidades':
                    unidades(data);
                break;
                case '#contenido-temas':
                    temas(data);
                break;
                case '#contenido-tareas':
                    tareas(data);
                break;
                case '#contenido-detalle-tarea':
                    detalleTarea(data);
                    break;
                case '#contenido-subir-tareas':
                    subirTareas(data);
                break;
                default:
                    cursos();
            }
        } else {
            cursos();
        }
    }();

    function ocultarPantallas() {
        $("#contenido-cursos").hide();
        $("#contenido-unidades").hide();
        $("#contenido-temas").hide();
        $("#contenido-tareas").hide();
        $("#contenido-detalle-tarea").hide();
        $("#contenido-subir-tareas").hide();
        $("#contenido-estudiante-vista-contactos").hide();
        $("#contenido-estudiante-vista-chat-personal").hide();

        if($("#contenido-cursos").hasClass("ocultar-pantalla")) {
            $("#contenido-cursos").removeClass("ocultar-pantalla");
        }

        if($("#contenido-unidades").hasClass("ocultar-pantalla")) {
            $("#contenido-unidades").removeClass("ocultar-pantalla");
        }

        if($("#contenido-temas").hasClass("ocultar-pantalla")) {
            $("#contenido-temas").removeClass("ocultar-pantalla");
        }

        if($("#contenido-tareas").hasClass("ocultar-pantalla")) {
            $("#contenido-tareas").removeClass("ocultar-pantalla");
        }

        if($("#contenido-detalle-tarea").hasClass("ocultar-pantalla")) {
            $("#contenido-detalle-tarea").removeClass("ocultar-pantalla");
        }

        if($("#contenido-subir-tareas").hasClass("ocultar-pantalla")) {
            $("#contenido-subir-tareas").removeClass("ocultar-pantalla");
        }

        if($("#contenido-estudiante-vista-contactos").hasClass("ocultar-pantalla")) {
            $("#contenido-estudiante-vista-contactos").removeClass("ocultar-pantalla");
        }

        if($("#contenido-estudiante-vista-chat-personal").hasClass("ocultar-pantalla")) {
            $("#contenido-estudiante-vista-chat-personal").removeClass("ocultar-pantalla");
        }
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

    function cursos() {
        $.ajax({
            url: "ws/web/studentCoursePerCycle",
            type: "GET",
            success: function(response) {
                if(!response.result) return;
    
                let grados = response.records;
    
                if(grados.length <= 0) return;
    
                $("#listado-cursos").empty();
                let cursos = grados[0].cursos;
                const contenedorCursos = $("<div></div>", {
                    "class": "block-content",
                });    
                $.each(cursos, function(i, val) {
                    const contenedorCurso = $("<div></div>", {
                        "class": "col-xs-12 col-sm-6 col-md-4 col-lg-3",
                    });
    
                    const curso = $("<button></button>", {
                        "class": "btn btn-lg btn-default",
                        "id": "btn-curso",
                        "style": "border: 1px dashed #46c37b; margin-top: 10px; overflow-x: auto; width:100%; height:100%;",
                        "data-cursoid": val.id,
                        text: val.nombre,
                        on: {
                            click: function() {
                                let params = {
                                    "gradoid": grados[0].id,
                                    "curso": val,
                                };
                                unidades(params);
                            },
                        },
                    });
    
                    $(curso).appendTo(contenedorCurso);
                    $(contenedorCurso).appendTo(contenedorCursos);
                });
                $(contenedorCursos).appendTo("#listado-cursos");
                agregarContenidoASesionStorage("#contenido-cursos");
            },
            error: function(error) {
                if(error.status == 404) {
                    jQuery.notify({
                        icon: "fa fa-times",
                        message: error.responseJSON.message,
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
            },
        });
    }

    function unidades(data) {
        if(data == null) return;

        let curso = data.curso;
        let unidades = curso.unidades;

        $("#contenido-unidades #listado-unidades").empty();
        
        if(unidades.length <= 0) return;

        $.each(unidades, function(i, val) {
            let bloqueUnidad = $("<div></div>", {
                "class": "block block-themed",
                "id": `unidad${++i}`,
            });

            let bloqueUnidadEncabezado = $("<div></div>", {
                "class": "block-header bg-info",
            });
            let unidadEncabezadoTitulo = $("<h3></h3>", {
                "class": "block-title",
                "data-toggle": "block-option",
                "data-action": "content_toggle",
                "onclick": `App.blocks('#unidad${i}', 'content_toggle');`,
                "style": "cursor: pointer;",
                text: val.name,
            })

            $(unidadEncabezadoTitulo).appendTo(bloqueUnidadEncabezado);
            $(bloqueUnidadEncabezado).appendTo(bloqueUnidad);

            let bloqueUnidadCuerpo = $("<div></div>", {
                "class": "block-content",
            });
            let unidadCuerpoDescripcion = $("<p></p>", {
                text: val.description,
            })
            let unidadCuerpoContenidos = $("<div></div>", {
                "class": "panel-group",
            });
            let unidadCuerpoContenidosPanel = $("<div></div>", {
                "class": "panel panel-info",
            });
            let unidadCuerpoContenidosEncabezado = $("<div></div>", {
                "class": "panel-heading",
            });
            let unidadCuerpoContenidosEncabezadoTitulo = $("<h4></h4>", {
                "class": "panel-title",
            });
            let unidadCuerpoContenidosEncabezadoEnlace = $("<a></a>", {
                "data-toggle": "collapse",
                "href": `#collapse-panel-contenidos-${i}`,
                text: "Contenidos",
            });
            let unidadCuerpoContenidosCuerpo = $("<div></div>", {
                "id": `collapse-panel-contenidos-${i}`,
                "class": "panel-collapse collapse in",
            });
            let unidadCuerpoContenidosCuerpoLista = $("<div></div>", {
                "class": "list-group",
            });
            let unidadCuerpoContenidosCuerpoOpcion1 = $("<li></li>", {
                "class": "list-group-item",
            });
            let unidadCuerpoContenidosCuerpoOpcion1Enlace = $("<a></a>", {
                "style": "cursor: pointer;",
                on: {
                    click: function() {
                        let params = {
                            "gradoid": data.gradoid,
                            "curso": curso,
                            "unidadseleccionada": val,
                        }
                        temas(params);
                    },
                },
            });
            let unidadCuerpoContenidosCuerpoOpcion1Icono = $("<i></i>", {
                "class": "fa fa-folder",
                "style": "margin-right: 10px;",
            });
            let unidadCuerpoContenidosCuerpoOpcion1Texto = $("<span></span>", {
                text: "Temas",
            }) 
            let unidadCuerpoContenidosCuerpoOpcion2 = $("<li></li>", {
                "class": "list-group-item",
            });
            let unidadCuerpoContenidosCuerpoOpcion2Enlace = $("<a></a>", {
                "style": "cursor: pointer;",
                on: {
                    click: function() {
                        let params = {
                            "gradoid": data.gradoid,
                            "curso": curso,
                            "unidadseleccionada": val,
                        }
                        tareas(params);
                    },
                },
            });
            let unidadCuerpoContenidosCuerpoOpcion2Icono = $("<i></i>", {
                "class": "fa fa-file-text",
                "style": "margin-right: 10px;",
            });
            let unidadCuerpoContenidosCuerpoOpcion2Texto = $("<span></span>", {
                text: "Tareas",
            }) 

            $(unidadCuerpoContenidosEncabezadoEnlace).appendTo(unidadCuerpoContenidosEncabezadoTitulo);
            $(unidadCuerpoContenidosEncabezadoTitulo).appendTo(unidadCuerpoContenidosEncabezado);
            $(unidadCuerpoContenidosEncabezado).appendTo(unidadCuerpoContenidosPanel);
            $(unidadCuerpoContenidosPanel).appendTo(unidadCuerpoContenidos);
            $(unidadCuerpoContenidos).appendTo(bloqueUnidadCuerpo);
            $(unidadCuerpoContenidosCuerpoOpcion1Icono).appendTo(unidadCuerpoContenidosCuerpoOpcion1Enlace);
            $(unidadCuerpoContenidosCuerpoOpcion1Texto).appendTo(unidadCuerpoContenidosCuerpoOpcion1Enlace);
            $(unidadCuerpoContenidosCuerpoOpcion1Enlace).appendTo(unidadCuerpoContenidosCuerpoOpcion1);
            $(unidadCuerpoContenidosCuerpoOpcion1).appendTo(unidadCuerpoContenidosCuerpoLista);
            $(unidadCuerpoContenidosCuerpoOpcion2Icono).appendTo(unidadCuerpoContenidosCuerpoOpcion2Enlace);
            $(unidadCuerpoContenidosCuerpoOpcion2Texto).appendTo(unidadCuerpoContenidosCuerpoOpcion2Enlace);
            $(unidadCuerpoContenidosCuerpoOpcion2Enlace).appendTo(unidadCuerpoContenidosCuerpoOpcion2);
            $(unidadCuerpoContenidosCuerpoOpcion2).appendTo(unidadCuerpoContenidosCuerpoLista);
            $(unidadCuerpoContenidosCuerpoLista).appendTo(unidadCuerpoContenidosCuerpo);
            $(unidadCuerpoContenidosCuerpo).appendTo(unidadCuerpoContenidosPanel);
            $(unidadCuerpoContenidosPanel).appendTo(unidadCuerpoContenidos);
            $(unidadCuerpoDescripcion).appendTo(bloqueUnidadCuerpo);
            $(unidadCuerpoContenidos).appendTo(bloqueUnidadCuerpo);
            $(bloqueUnidadCuerpo).appendTo(bloqueUnidad);
            $(bloqueUnidad).appendTo("#listado-unidades");
        });

        $("#contenido-unidades #etiqueta-nombre-curso").text(curso.nombre);
        agregarContenidoASesionStorage("#contenido-unidades", curso);
    }

    function temas(data) {
        const curso = data.curso;
        const unidadSeleccionada = data.unidadseleccionada;

        $("#contenido-temas #etiqueta-nombre-curso").text(curso.nombre);
        $("#contenido-temas #etiqueta-nombre-unidad").text(unidadSeleccionada.name);
        $("#contenido-temas #listado-temas").empty();

        const payload = {
            "course_unit_id": unidadSeleccionada.id,
        };

        $.ajax({
            url: "ws/web/topics",
            type: "POST",
            data: payload,
            success: function(response) {
                if(!response.result) return;
    
                let temas = response.records;
    
                if(temas.length <= 0) return;
    
                const contenedorTemas = $("<div></div>", {
                    "class": "block-content",
                });
                $.each(temas, function(i, val) {
                    const contenedorTema = $("<div></div>", {
                        "class": "col-xs-12 col-sm-6 col-md-4 col-lg-3",
                    });
                    const contenedorTemaEnlace = $("<a></a>", {
                        "class": "thumbnail",
                    });
                    const contenedorTemaDetalles = $("<div></div>", {
                        "class": "caption",
                    });
                    const contenedorTemaEtiquetaTitulo = $("<h4></h4>", {
                        text: "Título",
                    });
                    const contenedorTemaTitulo = $("<p></p>", {
                        text: val.title,
                    });
                    const contenedorTemaEtiquetaDescripcion = $("<h4></h4>", {
                        text: "Descripción",
                    });
                    const contenedorTemaDescripcion = $("<p></p>", {
                        "style": "overflow-x: auto;",
                        text: val.description,
                    })
                    const contenedorTemaEtiquetaCreditos = $("<h4></h4>", {
                        text: "Créditos",
                    });
                    const contenedorTemaCreditos = $("<p></p>", {
                        text: val.credits,
                    });
    
                    $(contenedorTemaEtiquetaTitulo).appendTo(contenedorTemaDetalles);
                    $(contenedorTemaTitulo).appendTo(contenedorTemaDetalles);
                    $(contenedorTemaEtiquetaDescripcion).appendTo(contenedorTemaDetalles);
                    $(contenedorTemaDescripcion).appendTo(contenedorTemaDetalles);
                    $(contenedorTemaEtiquetaCreditos).appendTo(contenedorTemaDetalles);
                    $(contenedorTemaCreditos).appendTo(contenedorTemaDetalles);
                    $(contenedorTemaDetalles).appendTo(contenedorTemaEnlace);
                    $(contenedorTemaEnlace).appendTo(contenedorTema);
                    $(contenedorTema).appendTo(contenedorTemas);
                });
                $(contenedorTemas).appendTo("#listado-temas");
            },
            error: function(error) {
                if(error.status == 404) {
                    jQuery.notify({
                        icon: "fa fa-times",
                        message: error.responseJSON.message,
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
            }
        });

        agregarContenidoASesionStorage("#contenido-temas", data);
    }

    function tareas(data) {
        if(data == null) return;

        const curso = data.curso;
        const unidadSeleccionada = data.unidadseleccionada;

        $("#contenido-tareas #etiqueta-nombre-curso").text(curso.nombre);
        $("#contenido-tareas #etiqueta-nombre-unidad").text(unidadSeleccionada.name);
        $("#contenido-tareas #listado-tareas").empty();

        const payload = {
            "course_unit_id": unidadSeleccionada.id,
        };

        $.ajax({
            url: "ws/web/tasks",
            type: "POST",
            data: payload,
            success: function(response) {
                if(!response.result) return;
    
                const tareas = response.records;
    
                if(tareas.length <= 0) return;
    
                $.each(tareas, function(i, val) {
                    const contenedorTarea = $("<a></a>", {
                        "class": "row list-group-item",
                        on: {
                            click: function() {
                                let params = {
                                    "gradoid": data.gradoid,
                                    "curso": curso,
                                    "unidadseleccionada": unidadSeleccionada,
                                    "tareaseleccionada": val,
                                };
    
                                detalleTarea(params);
                            }
                        },
                    });
    
                    const configuracionIconoEstadoTarea = {
                        0: {
                            "class": "fa fa-bell fa-2x col-xs-1",
                            "style": "color: red; padding-left:0;",
                        },
                        2: {
                            "class": "fa fa-check fa-2x col-xs-1",
                            "style": "color: blue; padding-left:0;",
                        },
                        3: {
                            "class": "fa fa-check fa-2x col-xs-1",
                            "style": "color: green; padding-left:0;",
                        },
                    };
                    const contenedorTareaIconoEstado = $("<i></i>", {
                        "class": configuracionIconoEstadoTarea[val.assigned[0].status].class,
                        "style": configuracionIconoEstadoTarea[val.assigned[0].status].style,
                    });
                    const contenedorTareaTitulo = $("<span></span>", {
                        "class": "col-xs-10",
                        text: val.title,
                    });
                    const contenedorTareaIconoIr = $("<i></i>", {
                        "class": "fa fa-arrow-right fa-2x col-xs-1",
                        "style": "padding-left:0;"
                    });
    
                    $(contenedorTareaIconoEstado).appendTo(contenedorTarea);
                    $(contenedorTareaTitulo).appendTo(contenedorTarea);
                    $(contenedorTareaIconoIr).appendTo(contenedorTarea);
                    $(contenedorTarea).appendTo("#contenido-tareas #listado-tareas");
                });
            },
            error: function(error) {
                if(error.status == 404) {
                    jQuery.notify({
                        icon: "fa fa-times",
                        message: error.responseJSON.message,
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
            },
        });
        
        agregarContenidoASesionStorage("#contenido-tareas", data);
    }

    function detalleTarea(data) {
        if(data == null) return;

        const curso = data.curso;
        const unidadSeleccionada = data.unidadseleccionada;
        const tareaSeleccionada = data.tareaseleccionada;

        $('#contenido-pestanas a[href="#contenido-pestana-detalle-tarea"]').tab('show');


        if(curso == null || unidadSeleccionada == null || tareaSeleccionada == null) return;

        $("#contenido-detalle-tarea #etiqueta-nombre-curso").text(curso.nombre);
        $("#contenido-detalle-tarea #etiqueta-nombre-unidad").text(unidadSeleccionada.name);

        $("#detalle-tarea-seccion-titulo h4").text(tareaSeleccionada.title);
        const fechaDisponibleDesde = new Date(tareaSeleccionada.active_since);
        const fechaDisponibleHasta = new Date(tareaSeleccionada.active_until);
        const fechaDisponibleDesdeFormateada = fechaDisponibleDesde.toLocaleDateString('es-gt', {day: "numeric", month: "long", year: "numeric", hour: "2-digit", minute: "2-digit"});
        const fechaDisponibleHastaFormateada = fechaDisponibleHasta.toLocaleDateString('es-gt', {day: "numeric", month: "long", year: "numeric", hour: "2-digit", minute: "2-digit"});
        $("#detalle-tarea-seccion-fechas #disponible-desde").text(fechaDisponibleDesdeFormateada);
        $("#detalle-tarea-seccion-fechas #disponible-hasta").text(fechaDisponibleHastaFormateada);
        $("#detalle-tarea-seccion-descripcion p").text(tareaSeleccionada.description);
        $("#detalle-tarea-seccion-valor p").text(`${tareaSeleccionada.value} punto${tareaSeleccionada.value == 1 ? '' : 's'}`);

        const detalleTareaTextoBoton = textoBotonDetalleTarea = {
            0: "Entregar tarea",
            2: "Ver tarea entregada",
            3: "Ver tarea entregada",
        };
        const detalleTareaBoton = $("<button></button>", {
            "type": "button",
            "class": "btn btn-primary btn-lg",
            "id": "detalle-tarea-boton",
            text: detalleTareaTextoBoton[tareaSeleccionada.assigned[0].status],
            on: {
                click: function() {
                    subirTareas(data);
                }
            }
        });
        $("#detalle-tarea-contenedor-boton").empty();
        $(detalleTareaBoton).appendTo("#detalle-tarea-contenedor-boton");


        agregarContenidoASesionStorage("#contenido-detalle-tarea", data);
    }

    $('#contenido-pestanas a[href="#contenido-pestana-comentarios-tarea"]').on("click", function(e) {
        let contenidoActivo = sessionStorage.getItem("contenidoactivo");
        let jsonObtenido = JSON.parse(contenidoActivo);
        let data = jsonObtenido.data;

        const payload = {
            "task_id": data.tareaseleccionada.id,
        };

        $.ajax({
            url: "ws/web/taskComments",
            type: "POST",
            data: payload,
            success: function(response) {
                if(!response.result) return;
    
                $("#contenido-pestana-comentarios-tarea #seccion-listado-comentarios-tarea").empty();
                
                const comentarios = response.records;
    
                if(comentarios.length <= 0) return;
    
                $.each(comentarios, function(i, val) {
                    const contenedorComentario = $("<div></div>", {
                        "class": "panel panel-info",
                    });
                    const contenedorComentarioCuerpo = $("<div></div>", {
                        "class": "panel-body",
                    });
                    const contenedorComentarioCuerpoFila = $("<div></div>", {
                        "class": "row",
                    });
                    const contenedorComentarioCuerpoContenedorIcono = $("<div></div>", {
                        "class": "col-xs-2 col-sm-1 col-md-1",
                    });
                    const contenedorComentarioCuerpoContenedorInformacion = $("<div></div>", {
                        "class": "col-xs-10 col-sm-11 col-md-11",
                    });
                    const contenedorComentarioCuerpoAltoColumna = $("<div></div>", {
                        "class": "clearfix visible-xs-block"
                    })
                    const contenedorComentarioCuerpoIcono = $("<i></i>", {
                        "class": "fa fa-user fa-2x",
                    });
                    const contenedorComentarioCuerpoAutor = $("<h5></h5>", {
                        text: val.nombre,
                    });
                    const contenedorComentarioCuerpoContenido = $("<p></p>", {
                        "style": "overflow: auto;",
                        text: val.content,
                    });
    
                    $(contenedorComentarioCuerpoIcono).appendTo(contenedorComentarioCuerpoContenedorIcono);
                    $(contenedorComentarioCuerpoAutor).appendTo(contenedorComentarioCuerpoContenedorInformacion);
                    $(contenedorComentarioCuerpoContenido).appendTo(contenedorComentarioCuerpoContenedorInformacion);
                    $(contenedorComentarioCuerpoContenedorIcono).appendTo(contenedorComentarioCuerpoFila);
                    $(contenedorComentarioCuerpoContenedorInformacion).appendTo(contenedorComentarioCuerpoFila);
                    $(contenedorComentarioCuerpoAltoColumna).appendTo(contenedorComentarioCuerpoFila);
                    $(contenedorComentarioCuerpoFila).appendTo(contenedorComentarioCuerpo);
                    $(contenedorComentarioCuerpo).appendTo(contenedorComentario);
                    $(contenedorComentario).appendTo("#contenido-pestana-comentarios-tarea #seccion-listado-comentarios-tarea");
                });
            },
            error: function(error) {
                if(error.status == 404) {
                    jQuery.notify({
                        icon: "fa fa-times",
                        message: error.responseJSON.message,
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
            },
        });
    });

    $("#boton-enviar-comentario").on("click", function(e) {
        let comentario = $("#cuadro-texto-envio-comentario")[0].value.trim();
        $("#cuadro-texto-envio-comentario")[0].value = "";
        if(comentario == null || comentario == undefined || comentario == "") return;
        enviarComentario(comentario);
    });

    $("#cuadro-texto-envio-comentario").on("keypress", function(e) {
        const code = e.keyCode ? e.keyCode : e.which;
        if(code != 13) return;
        let comentario = this.value.trim();
        this.value = "";
        if(comentario == null || comentario == undefined || comentario == "") return;
        enviarComentario(comentario);
    });

    function enviarComentario(comentario) {
        let contenidoActivo = sessionStorage.getItem("contenidoactivo");
        let jsonObtenido = JSON.parse(contenidoActivo);
        let data = jsonObtenido.data;

        const payload = {
            "task_id": data.tareaseleccionada.id,
            "content": comentario,
        };
        
        $.ajax({
            url: "ws/web/addTaskComment",
            type: "POST",
            data: payload,
            success: function(response) {
                if(!response.result) return;
                $('#contenido-pestanas a[href="#contenido-pestana-comentarios-tarea"]').trigger("click");
            },
            error: function(error) {
                if(error.status == 404) {
                    jQuery.notify({
                        icon: "fa fa-times",
                        message: error.responseJSON.message,
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
            },
        });
    }

    function subirTareas(data) {
        if(data == null) return;

        const curso = data.curso;
        const tareaSeleccionada = data.tareaseleccionada;
        const unidadSeleccionada = data.unidadseleccionada;

        $("#subir-tarea-contenedor-tarea").hide();
        $("#subir-tarea-contenedor-tarea #subir-tarea-entregar-tarea").hide();
        $("#subir-tarea-contenedor-tarea #subir-tarea-ver-tarea").hide();

        $("#subir-tareas-titulo-tarea").text(tareaSeleccionada.title);
        const subirTareaConfiguracionEstado = {
            0: {
                "estado": "No entregada",
                "fechaentrega": "Sin entregar",
                "calificacion": "0 puntos",
            },
            2: {
                "estado": "Entregada",
                "fechaentrega": tareaSeleccionada.assigned[0].delivered_at,
                "calificacion": "Sin calificar",
            },
            3: {
                "estado": "Calificada",
                "fechaentrega": tareaSeleccionada.assigned[0].delivered_at,
                "calificacion": `${tareaSeleccionada.assigned[0].score} punto${tareaSeleccionada.assigned[0].score == 1 ? "" : "s"}`,
            },
        };
        $("#subir-tareas-nombre-tarea").text(tareaSeleccionada.title);
        $("#subir-tareas-valor-tarea").text(`${tareaSeleccionada.value} punto${tareaSeleccionada.value == 1 ? '' : 's'}`);
        $("#subir-tareas-estado-tarea").text(subirTareaConfiguracionEstado[tareaSeleccionada.assigned[0].status].estado);
        $("#subir-tareas-calificacion").text(subirTareaConfiguracionEstado[tareaSeleccionada.assigned[0].status].calificacion);
        $("#subir-tareas-fecha-entrega").text(subirTareaConfiguracionEstado[tareaSeleccionada.assigned[0].status].fechaentrega);

        switch (tareaSeleccionada.assigned[0].status) {
            case 0:
                $("#subir-tarea-contenedor-tarea").show();
                $("#subir-tarea-contenedor-tarea #subir-tarea-entregar-tarea").show();
                break;
            case 2:
            case 3:
                let rutaarchivo = `ws/web/entregas/${tareaSeleccionada.assigned[0].id}/archivo`;
                let botonDescargarTarea = $("#subir-tarea-contenedor-tarea #btn-descargar-archivo");
                botonDescargarTarea.attr("href", rutaarchivo);
                $("#subir-tarea-contenedor-tarea").show();
                $("#subir-tarea-contenedor-tarea #subir-tarea-ver-tarea").show();
                break;
        }

        agregarContenidoASesionStorage("#contenido-subir-tareas", data);
    }

    /* pantallas del sistema */
    $("#contenido-unidades #regreso-inicio").on("click", cursos);
    $("#contenido-temas #regreso-inicio").on("click", cursos);
    $("#contenido-tareas #regreso-inicio").on("click", cursos);
    $("#contenido-detalle-tarea #regreso-inicio").on("click", cursos);
    $("#contenido-subir-tareas #regreso-curso").on("click", cursos);
    $("#contenido-estudiante-vista-contactos #regreso-inicio").on("click", function() {
        cursos();
        $("#contenido-estudiante-boton-contactos").show();
        $("#estudiante-contenedor-pantallas").show();
    });
    $("#contenido-estudiante-vista-chat-personal #regreso-inicio").on("click", function() {
        cursos();
        $("#contenido-estudiante-boton-contactos").show();
        $("#estudiante-contenedor-pantallas").show();
    });
    $('#contenido-subir-tareas #btn-cargar-archivo').on('click', function(e) {
        $('#input-archivo').click();
    });


  /* Subir tarea estudiante*/
    // old
    $("#contenido-cursos .btn-curso").on('click',tareas);
    $("#contenido-tareas .entrega_tarea").on("click",subirTareas);

    $('#input-archivo').on('change', function(e) {
        $('#btn-cargar-archivo').button("loading");

        let archivo = e.target.files[0];

        let extension = archivo.name.split('.').pop();
        if(extension =="pdf" || extension =="docx" || extension =="doc" || extension == "xls" || 
            extension == "xlsx" || extension == "jpeg" || extension == "png" || extension == "bmp" ||
            extension == "gif" || extension == "jpg"
        ){
            let reader = new FileReader();

            reader.onload = (function(file) {
                return function(e){
                    $('#btn-cargar-archivo').button("reset");
                    cargarArchivoATabla(archivo.name, extension);
                }
            })(archivo);

            reader.readAsDataURL(archivo);
        } else{
            $('#btn-cargar-archivo').button("reset");
            $.notify(
                {icon: "fa fa-times" , message: "Solamente se aceptan formatos (.pdf, .docx, doc, .xls, .xlsx, jpeg, jpg, png, bmp, gif). Consulte con IT del sistema."},
                {type: "info", z_index: 10000, delay: 5000}
            );
        }
    });

    $("#btn-enviar-archivo").on('click', function(e) {
        let contenidoActivo = sessionStorage.getItem("contenidoactivo");
        let jsonObtenido = JSON.parse(contenidoActivo);
        let data = jsonObtenido.data;
        let archivo = $("#input-archivo").prop("files")[0];
        let formData = new FormData();

        formData.append("grado_id", data.gradoid);
        formData.append("curso_id", data.curso.id);
        formData.append("task_id", data.tareaseleccionada.id);
        formData.append("file_upload", archivo);

        $.ajax({
            url: "ws/web/deliverTask",
            type: "POST",
            data: formData,
            enctype: "multipart/form-data",
            contentType: false,
            processData: false,
            success: function(response) {
                if(response.result) {
                    jQuery.notify({
                        icon: "fa fa-check",
                        message: "Tarea entregada exitosamente",
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });

                    cursos();
                }
            },
            error: function(error) {
                if(error.status == 404) {
                    jQuery.notify({
                        icon: "fa fa-times",
                        message: error.responseJSON.message,
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
            },
        });
    });

    function cargarArchivoATabla(nombre,extension){
        var archivoadjunto = "";
        switch(extension){
            case "pdf":
                archivoadjunto = '<a href="#" class="text-danger"> <i class="fa fa-file-pdf-o"></i> '+nombre+'</a>';
            break;
            case "docx": case "doc":
                archivoadjunto = '<a href="#" class="text-info"> <i class="fa fa-file-word-o"></i> '+nombre+'</a>';
            break;
            case "xls":
                archivoadjunto = '<a href="#" class="text-success"> <i class="fa fa-file-excel-o"></i> '+nombre+'</a>';
            break;
            case "ppt":
                archivoadjunto = '<a href="#" class="text-warning"> <i class="fa fa-file-powerpoint-o"></i> '+nombre+'</a>';
            break;
        }
        $('#archivo-seleccionado-enviar').html(archivoadjunto);
    }

    // contactos
    function usuarioConectadoChat() {
        $.ajax({
            url: "ws/web/user-chat",
            type: "GET",
            success: function(response, status, xhr) {
                if(!response.result) return;

                const id = response.records.id;
                const role = response.records.role;
                const firstName = response.records.first_name;
                const lastName = response.records.last_name;
                const cicloId = response.records.ciclo_id;
                const gradoIds = response.records.grado_id;
                const cursoIds = response.records.curso_id;
                const seccionIds = response.records.seccion_id;

                if(
                    id == null ||
                    cicloId == null || cicloId.length <= 0 ||
                    gradoIds == null || gradoIds.length <= 0 ||
                    cursoIds == null || cursoIds.length <= 0 ||
                    seccionIds == null || seccionIds.length <= 0
                ) {
                    return;
                }

                const datosUsuarioConectadoChat = {
                    "id": id,
                    "role": role,
                    "firstName": firstName,
                    "lastName": lastName,
                    "cicloId": cicloId,
                    "gradoIds": gradoIds,
                    "cursoIds": cursoIds,
                    "seccionIds": seccionIds,
                };

                sessionStorage.setItem("datosUsuarioConectadoChat", JSON.stringify(datosUsuarioConectadoChat));
            },
            error: function(error) {
                jQuery.notify({
                    icon: "fa fa-times",
                    message: "Ha ocurrido un error al obtener los datos del usuario conectado al chat",
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            },
        });
    }

    function contactos() {
        $("#contenido-estudiante-boton-contactos").hide();
        const datosUsuarioConectadoChat = JSON.parse(sessionStorage.getItem("datosUsuarioConectadoChat"));

        $.ajax({
            url: "ws/web/user-contacts",
            type: "POST",
            data: {
                "id": datosUsuarioConectadoChat.id,
                "cicloId": datosUsuarioConectadoChat.cicloId,
                "gradoId": datosUsuarioConectadoChat.gradoIds,
                "cursoId": datosUsuarioConectadoChat.cursoIds,
                "seccionId": datosUsuarioConectadoChat.seccionIds,
            },
            success: function(response) {
                if(!response.result) return;

                $("#estudiante-listado-contactos").empty();
                
                const contactos = response.records;
                if(contactos.length <= 0) {
                    const contenedorMensajeListadoVacio = $("<div></div>", {
                        "class": "content text-center"
                    });
                    const mensajeListadoVacio = $("<strong></strong>", {
                        text: "No hay contactos disponibles"
                    });

                    $(mensajeListadoVacio).appendTo(contenedorMensajeListadoVacio);
                    $(contenedorMensajeListadoVacio).appendTo("#estudiante-listado-contactos");
                    return;
                }

                sessionStorage.setItem("contactos", JSON.stringify(contactos));

                contactos.forEach(contacto => {
                    const estilosIcono = contacto.online == 1 ? "margin-right: 10px; color: green;" : "margin-right: 10px; color: red;";

                    const contenedorContacto = $("<a></a>", {
                        "href": "javascript:void(0);",
                        "data-nombrecontacto": `${contacto.first_name} ${contacto.last_name}`,
                        "data-idcontacto": contacto.id,
                        "data-rolecontacto": contacto.role,
                        "data-onlinecontacto": contacto.online,
                        "class": "list-group-item",
                        on: {
                            click: function(e) {
                                const contactoSeleccionado = $(this).data();
                                sessionStorage.setItem("contactoSeleccionado", JSON.stringify(contactoSeleccionado));
                                personalChat();
                            },
                        },
                    });
                    const iconoContacto = $("<i></i", {
                        "style": estilosIcono,
                        "class": "fa fa-user fa-lg",
                    });
                    const nombreContacto = $("<span></span>", {
                        text: `${contacto.first_name} ${contacto.last_name}`,
                    });

                    $(iconoContacto).appendTo(contenedorContacto);
                    $(nombreContacto).appendTo(contenedorContacto);
                    $(contenedorContacto).appendTo("#estudiante-listado-contactos");
                });
            },
            error: function(error) {
                jQuery.notify({
                    icon: "fa fa-times",
                    message: "Ha ocurrido un error al obtener los contactos del usuario",
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            },
        });
    }

    $("#contenido-estudiante-boton-contactos").on("click", function(e) {
        e.preventDefault();

        $("#contenido-estudiante-boton-contactos").prop("disabled", true);
        ocultarPantallas();
        $("#estudiante-contenedor-pantallas").hide();
        contactos();
        $("#contenido-estudiante-boton-contactos").prop("disabled", false);
        $("#contenido-estudiante-vista-contactos").show();
    });

    $("input#buscar-contacto").on("keyup", function(e) {
        const filtro = $(this).val().toUpperCase();
        const listadoContactos = $("#estudiante-listado-contactos .list-group-item");

        $.each(listadoContactos, function() {
            const coincidencia = $(this).data("nombrecontacto").toUpperCase().indexOf(filtro);
            if(coincidencia > -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Personal Chat
    function personalChat(cursor = 0) {
        ocultarPantallas();
        $("#estudiante-chat-boton-enviar-mensaje").prop("disabled", true);
        const usuarioConectadoChat = JSON.parse(sessionStorage.getItem("datosUsuarioConectadoChat"));
        const contactoSeleccionado = JSON.parse(sessionStorage.getItem("contactoSeleccionado"));

        if(usuarioConectadoChat == null || contactoSeleccionado == null || cursor == null) return;

        const payload = {
            "from": usuarioConectadoChat.id,
            "to": contactoSeleccionado.idcontacto,
            "cursor": cursor,
        }

        $.ajax({
            url: "ws/web/messages",
            type: "POST",
            data: payload,
            success: function(response) {
                if(!response.result) return;

                $("#estudiante-chat-listado-mensajes").empty();
                let mensajesChat = response.records;

                if(mensajesChat.length <= 0) {
                    const contenedorMensajeListadoVacio = $("<div></div>", {
                        "class": "text-center",
                    });
                    const mensajeListadoVacio = $("<strong></strong>", {
                        text: "No hay mensajes disponibles",
                    });
                    $(mensajeListadoVacio).appendTo(contenedorMensajeListadoVacio);
                    $(contenedorMensajeListadoVacio).appendTo("#estudiante-chat-listado-mensajes");
                    return;
                }

                const mensajesAlmacenadoChatEntre = JSON.parse(sessionStorage.getItem(`mensajesChat_${payload.from}${payload.to}`));

                if(mensajesAlmacenadoChatEntre == null) {
                    sessionStorage.setItem(`mensajesChat_${payload.from}${payload.to}`, JSON.stringify(mensajesChat));
                } else if(mensajesAlmacenadoChatEntre != null && cursor == 0) {
                    sessionStorage.removeItem(`mensajesChat_${payload.from}${payload.to}`);
                    sessionStorage.setItem(`mensajesChat_${payload.from}${payload.to}`, JSON.stringify(mensajesChat));
                } else {
                    mensajesChat = [...mensajesAlmacenadoChatEntre, ...mensajesChat];
                    sessionStorage.setItem(`mensajesChat_${payload.from}${payload.to}`, JSON.stringify(mensajesChat));
                }

                mensajesChat.reverse();

                mensajesChat.forEach(mensaje => {
                    if(mensaje.from == contactoSeleccionado.idcontacto) {
                        const elementoFilaMensajeChat = $("<div></div>", {
                            "class": "row mb-20",
                        });
                        const elementoColumnaMensajeChat = $("<div></div>", {
                            "class": "col-xs-6 pt-10 pr-10 pb-10 mensaje-chat otro-mensaje",
                        });

                        if(mensaje.type == "text") {
                            const elementoMensajeChat = $("<p></p>", {
                                "data-mensajeid": mensaje.id,
                                "data-mensajefrom": mensaje.from,
                                "data-mensajeto": mensaje.to,
                                "data-mensajetype": mensaje.type,
                                "class": "contenido-mensaje parrafo-mensaje",
                                text: mensaje.content,
                            });
                            const elementoContenedorMarcaTiempo = $("<div></div>", {
                                "class": "text-right",
                            });
                            const elementoMensajeMarcaTiempo = $("<time></time>", {
                                "class": "timeago marca-tiempo-mensaje",
                                "datetime": `${obtenerFechaFormatoISO8601(mensaje.created_at)}`,
                            });

                            $(elementoMensajeChat).appendTo(elementoColumnaMensajeChat);
                            $(elementoMensajeMarcaTiempo).appendTo(elementoContenedorMarcaTiempo);
                            $(elementoContenedorMarcaTiempo).appendTo(elementoColumnaMensajeChat);
                        } else if(mensaje.type == "image") {
                            const contenedorMensajeChatImagen = $("<div></div>", {
                                "class": "mensaje-chat-imagen",
                            });

                            const elementoMensajeChat = $("<img>", {
                                "data-mensajeid": mensaje.id,
                                "data-mensajefrom": mensaje.from,
                                "data-mensajeto": mensaje.to,
                                "data-mensajetype": mensaje.type,
                                "class": "img-thumbnail",
                                "src": mensaje.content,
                            });
                            const elementoContenedorMarcaTiempo = $("<div></div>", {
                                "class": "text-right",
                            });
                            const elementoMensajeMarcaTiempo = $("<time></time>", {
                                "class": "timeago marca-tiempo-mensaje",
                                "datetime": `${obtenerFechaFormatoISO8601(mensaje.created_at)}`,
                            });

                            $(elementoMensajeChat).appendTo(contenedorMensajeChatImagen);
                            $(contenedorMensajeChatImagen).appendTo(elementoColumnaMensajeChat);
                            $(elementoMensajeMarcaTiempo).appendTo(elementoContenedorMarcaTiempo);
                            $(elementoContenedorMarcaTiempo).appendTo(elementoColumnaMensajeChat);
                        }

                        $(elementoColumnaMensajeChat).appendTo(elementoFilaMensajeChat);
                        $(elementoFilaMensajeChat).appendTo("#estudiante-chat-listado-mensajes");
                    } else {
                        const elementoFilaMensajeChat = $("<div></div>", {
                            "class": "row mb-20",
                        });
                        const elementoColumnaMensajeChat = $("<div></div>", {
                            "class": "col-xs-6 col-xs-offset-6 pt-10 pr-10 pb-10 mensaje-chat mi-mensaje",
                        });

                        if(mensaje.type == "text") {
                            const elementoMensajeChat = $("<p></p>", {
                                "data-mensajeid": mensaje.id,
                                "data-mensajefrom": mensaje.from,
                                "data-mensajeto": mensaje.to,
                                "data-mensajetype": mensaje.type,
                                "class": "contenido-mensaje parrafo-mensaje",
                                text: mensaje.content,
                            });
                            const elementoContenedorMarcaTiempo = $("<div></div>", {
                                "class": "text-right",
                            });
                            const elementoMensajeMarcaTiempo = $("<time></time>", {
                                "class": "timeago marca-tiempo-mensaje",
                                "datetime": `${obtenerFechaFormatoISO8601(mensaje.created_at)}`,
                            });

                            $(elementoMensajeChat).appendTo(elementoColumnaMensajeChat);
                            $(elementoMensajeMarcaTiempo).appendTo(elementoContenedorMarcaTiempo);
                            $(elementoContenedorMarcaTiempo).appendTo(elementoColumnaMensajeChat);
                        } else if(mensaje.type == "image") {
                            const contenedorMensajeChatImagen = $("<div></div>", {
                                "class": "mensaje-chat-imagen",
                            });

                            const elementoMensajeChat = $("<img>", {
                                "data-mensajeid": mensaje.id,
                                "data-mensajefrom": mensaje.from,
                                "data-mensajeto": mensaje.to,
                                "data-mensajetype": mensaje.type,
                                "class": "img-thumbnail",
                                "src": mensaje.content,
                            });
                            const elementoContenedorMarcaTiempo = $("<div></div>", {
                                "class": "text-right",
                            });
                            const elementoMensajeMarcaTiempo = $("<time></time>", {
                                "class": "timeago marca-tiempo-mensaje",
                                "datetime": `${obtenerFechaFormatoISO8601(mensaje.created_at)}`,
                            });
                            $(elementoMensajeChat).appendTo(contenedorMensajeChatImagen);
                            $(contenedorMensajeChatImagen).appendTo(elementoColumnaMensajeChat);
                            $(elementoMensajeMarcaTiempo).appendTo(elementoContenedorMarcaTiempo);
                            $(elementoContenedorMarcaTiempo).appendTo(elementoColumnaMensajeChat);
                        }

                        $(elementoColumnaMensajeChat).appendTo(elementoFilaMensajeChat);
                        $(elementoFilaMensajeChat).appendTo("#estudiante-chat-listado-mensajes");
                    }
                });

                jQuery("time.timeago").timeago();
                verificarCargaImagenesContenedor();
            },
            error: function(error) {
                if(error.status == 400 && error.responseJSON.message == 'failure' && error.responseJSON.records == null) {
                    jQuery.notify({
                        icon: "fa fa-times",
                        message: "No hay mas mensajes",
                    }, {
                        type: "warning",
                        z_index: 10000,
                        delay: 5000
                    });
                    return;
                }

                jQuery.notify({
                    icon: "fa fa-times",
                    message: "Ha ocurrido un error al obtener los mensajes del chat",
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            },
        });

        $("#estudiante-chat-nombre-contacto").text(`${contactoSeleccionado.nombrecontacto}`)
        $("#contenido-estudiante-vista-chat-personal").show();
    }

    function verificarCargaImagenesContenedor() {
        const elementoEstudianteChatListadoMensajes = $("#estudiante-chat-listado-mensajes");

        const imagenes = elementoEstudianteChatListadoMensajes.find("img");
        let imagenesVerificadas = 0;

        function verificarCargaImagen(event) {
            if(event.type === 'error') {
                event.target.src = "http://xecasoft.gaw/images/imagen_no_disponible.jpg"
            }

            imagenesVerificadas++;
            if(imagenesVerificadas === imagenes.length) {
                elementoEstudianteChatListadoMensajes.scrollTop(elementoEstudianteChatListadoMensajes.prop("scrollHeight") - elementoEstudianteChatListadoMensajes.prop("clientHeight"));
            }
        }
        
        imagenes.on("load", verificarCargaImagen);
        imagenes.on("error", verificarCargaImagen);
        if(imagenes.length === 0) {
            elementoEstudianteChatListadoMensajes.scrollTop(elementoEstudianteChatListadoMensajes.prop("scrollHeight") - elementoEstudianteChatListadoMensajes.prop("clientHeight"));
        }
    }

    $("#estudiante-chat-listado-mensajes").on("scroll", function(e) {
        if(this.scrollTop <= 0) {
            const usuarioConectadoChat = JSON.parse(sessionStorage.getItem("datosUsuarioConectadoChat"));
            const contactoSeleccionado = JSON.parse(sessionStorage.getItem("contactoSeleccionado"));
            const mensajesAlmacenadoChatEntre = JSON.parse(sessionStorage.getItem(`mensajesChat_${usuarioConectadoChat.id}${contactoSeleccionado.idcontacto}`));
            const cursor = mensajesAlmacenadoChatEntre[mensajesAlmacenadoChatEntre.length - 1];
            personalChat(cursor);
        }
    });

    $("#estudiante-chat-boton-cargar-imagen").on("click", function() {
        $("#estudiante-input-imagen-subida").val("");
        $("#estudiante-input-imagen-subida").trigger("click");
    });

    $("#estudiante-input-imagen-subida").on("change", function() {
        const archivosSoportados = ["image/png", "image/gif", "image/jpeg"];
        const file = this.files[0];

        if(file == undefined || file == 'undefined') {
            jQuery.notify({
                icon: "fa fa-times",
                message: "No se ha seleccionado ningún archivo",
            }, {
                type: "danger",
                z_index: 10000,
                delay: 5000
            });
            return;
        }

        if(archivosSoportados.indexOf(file.type) == -1) {
            jQuery.notify({
                icon: "fa fa-times",
                message: "El tipo de archivo no es válido",
            }, {
                type: "danger",
                z_index: 10000,
                delay: 5000
            });
            return;
        }

        previsualizarImagenChat(file);
    });

    function previsualizarImagenChat(imagen) {
        const previsualizador = $("#modal-subir-imagen-contenedor-imagen-chat");

        if(imagen) {
            previsualizador.empty();

            let imageUrl = URL.createObjectURL(imagen);
            let img = $("<img>").attr({
                "src": imageUrl,
                "id": "modal-subir-imagen-imagen-chat",
            });

            previsualizador.append(img);
        } else {
            previsualizador.empty();
        }

        $("#modal-subir-imagen").modal("show");
    }

    $("#estudiante-chat-input-mensaje").on("keyup", function(e) {
        const mensaje = $(this).val().trim();

        if(mensaje == null || mensaje == "") {
            $("#estudiante-chat-boton-enviar-mensaje").prop("disabled", true);
            return;
        };
        
        $("#estudiante-chat-boton-enviar-mensaje").prop("disabled", false);

        const code = e.keyCode ? e.keyCode : e.which;
        if(code != 13) return;
        enviarMensajeTexto(mensaje);
        $(this).val("");
        $("#estudiante-chat-boton-enviar-mensaje").prop("disabled", true);
    });

    $("#estudiante-chat-boton-enviar-mensaje").on("click", function(e) {
        const mensaje = $("#estudiante-chat-input-mensaje").val().trim();

        if(mensaje == null || mensaje == "") {
            $("#estudiante-chat-boton-enviar-mensaje").prop("disabled", true);
            return;
        }

        enviarMensajeTexto(mensaje);
        $("#estudiante-chat-input-mensaje").val("");
        $("#estudiante-chat-boton-enviar-mensaje").prop("disabled", true);
    });

    $("#btn-subir-imagen").on("click", function() {
        $(this).prop("disabled", true);
        enviarMensajeImagen();
    });


    usuarioConectadoChat();
    
    const URL_SOCKET = sessionStorage.getItem("url_socket").replaceAll("\"", "");
    const socket = io(URL_SOCKET, {
        autoConnect: true,
        forceNew: true,
        transportOptions: {
            polling: {
                extraHeaders: {
                    "x-token": sessionStorage.getItem("jwt_web"),
                    "tipo-usuario": "web",
                },
            },
        },
    });

    socket.on("usuario conectado", function(id) {
        const listadoContactos = $("#estudiante-listado-contactos .list-group-item");

        if(listadoContactos.length == 0) return;

        $.each(listadoContactos, function() {
            const coincidencia = $(this).data("idcontacto") == id;
            if(coincidencia) {
                const icono = $(this).find("i");
                icono.css("color", "green");
            }
        });

    });

    socket.on("usuario desconectado", function(id) {
        const listadoContactos = $("#estudiante-listado-contactos .list-group-item");

        if(listadoContactos.length == 0) return;

        $.each(listadoContactos, function() {
            const coincidencia = $(this).data("idcontacto") == id;
            if(coincidencia) {
                const icono = $(this).find("i");
                icono.css("color", "red");
            }
        });
    });

    socket.on("personal-message", function(payload) {
        if(payload == null || payload == undefined || payload == "undefined") {
            return;
        }

        personalChat();
    });

    function enviarMensajeTexto(contenido) {
        const usuarioConectadoChat = JSON.parse(sessionStorage.getItem("datosUsuarioConectadoChat"));
        const contactoSeleccionado = JSON.parse(sessionStorage.getItem("contactoSeleccionado"));

        const payload = {
            "from": usuarioConectadoChat.id,
            "to": contactoSeleccionado.idcontacto,
            "content": contenido,
            "type": "text",
        };

        $.ajax({
            url: "ws/web/new-message",
            type: "POST",
            data: payload,
            success: function(response) {
                if(!response.result) return;

                const mensajeGuardado = {
                    "content": response.records.content,
                    "created_at": response.records.created_at,
                    "from": usuarioConectadoChat.id,
                    "to": contactoSeleccionado.idcontacto,
                    "id": response.records.id,
                    "type": response.records.type,
                    "updated_at": response.records.updated_at,
                }
                const notificacion = {
                    "tokenDevice": null,
                    "from": `${usuarioConectadoChat.firstName} ${usuarioConectadoChat.lastName}`,
                    "type": "chat",
                }
                const payloadNotificacionMensaje = {
                    "notification": notificacion,
                    "messageChat": mensajeGuardado,
                }
                
                socket.emit("personal-message", payloadNotificacionMensaje);
                personalChat();
            },
            error: function(error) {
                jQuery.notify({
                    icon: "fa fa-times",
                    message: "Ha ocurrido un error al enviar el mensaje",
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            },
        });
    }

    function enviarMensajeImagen() {
        const usuarioConectadoChat = JSON.parse(sessionStorage.getItem("datosUsuarioConectadoChat"));
        const contactoSeleccionado = JSON.parse(sessionStorage.getItem("contactoSeleccionado"));
        const imagen = $("#estudiante-input-imagen-subida")[0].files[0];

        if(
            imagen == null || imagen == undefined || imagen == 'undefined' || 
            usuarioConectadoChat == null || usuarioConectadoChat == undefined || usuarioConectadoChat == 'undefined' ||
            contactoSeleccionado == null || contactoSeleccionado == undefined || contactoSeleccionado == 'undefined'
        ) {
            return;
        }

        const formData = new FormData();
        formData.append('from', usuarioConectadoChat.id);
        formData.append('to', contactoSeleccionado.idcontacto);
        formData.append('upload_image', imagen);

        $.ajax({
            url: "ws/web/upload-chat-image",
            type: "POST",
            data: formData,
            enctype: "multipart/form-data",
            contentType: false,
            processData: false,
            success: function(response) {
                if(!response.result) return;

                const mensajeGuardado = {
                    "content": response.records.content,
                    "created_at": response.records.created_at,
                    "from": usuarioConectadoChat.id,
                    "to": contactoSeleccionado.idcontacto,
                    "id": response.records.id,
                    "type": response.records.type,
                    "updated_at": response.records.updated_at,
                }

                const notificacion = {
                    "tokenDevice": null,
                    "from": `${usuarioConectadoChat.firstName} ${usuarioConectadoChat.lastName}`,
                    "type": "chat",
                }

                const payloadNotificacionMensaje = {
                    "notification": notificacion,
                    "messageChat": mensajeGuardado,
                }
                
                socket.emit("personal-message", payloadNotificacionMensaje);
                personalChat();
                $(this).prop("disabled", false);
                $("#modal-subir-imagen").modal("hide");
            },
            error: function(error) {
                $("#btn-subir-imagen").prop("disabled", false);
                $("#modal-subir-imagen").modal("hide");
                jQuery.notify({
                    icon: "fa fa-times",
                    message: "Ha ocurrido un error al enviar la imagen",
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            },
        });
    }
});
