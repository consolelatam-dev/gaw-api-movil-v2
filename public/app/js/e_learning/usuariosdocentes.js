$(function() {
    sesionActivaContenido = function() {
        let contenidoActivo = sessionStorage.getItem("contenidoactivo");

        if(contenidoActivo) {
            ocultarPantallas();

            let jsonObtenido = JSON.parse(contenidoActivo);
            let contenido = jsonObtenido.contenido;
            let data = jsonObtenido.data;

            switch(contenido){  
                case "#contenido-maestro-grados":
                    grados();
                break;
                case "#contenido-maestro-cursos":
                    cursos(data);
                break;
                case "#contenido-maestro-unidades":
                    unidades(data);
                break;
                case "#contenido-maestro-temas":
                    temas(data);
                break;
                case "#contenido-maestro-tareas":
                    tareas(data);
                break;
                case "#contenido-maestro-detalle-tarea":
                    detalleTarea(data);
                break;
            }
        } else {
            grados();
        }
    }();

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
        $("#contenido-maestro-grados, #contenido-maestro-cursos, #contenido-maestro-unidades, #contenido-maestro-temas, #contenido-maestro-tareas, #contenido-maestro-detalle-tarea, #contenido-maestro-tareas-entregadas, #contenido-maestro-tarea-entregada").hide();
    }

    function grados() {
        $.ajax({
            url: "ws/web/gradesTeacherPerCycle",
            type: "GET",
            success: function(response) {
                if(!response.result) return;
    
                let grados = response.records;
    
                if(grados.length <= 0) return;
    
                $("#listado-maestro-grados").empty();
    
                $.each(grados, function(i, val) {
                    const contenedorGrado = $("<div></div>", {
                        "class": "col-xs-12 col-sm-6 col-md-4 col-lg-3",
                    });
    
                    const grado = $("<button></button>", {
                        "class": "btn btn-lg btn-default",
                        "id": "btn-grado",
                        "style": "border: 1px dashed #46c37b; margin-top: 10px; overflow-x: auto; width:100%; height:100%;",
                        "data-gradoid": val.id,
                        text: val.name,
                        on: {
                            click: function() {
                                const params = {
                                    "grados": grados,
                                    "gradoseleccionado": val,
                                };
                                cursos(params);
                            },
                        },
                    });
    
                    $(grado).appendTo(contenedorGrado);
                    $(contenedorGrado).appendTo("#listado-maestro-grados");
                });
    
                agregarContenidoASesionStorage("#contenido-maestro-grados", grados);
            },
            error: function(error) {
                if(error.status == 404) {
                    jQuery.notify({
                        icon: "fa fa-times",
                        message: error.responseJSON.message,
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000,
                    });
                }
            },
        });
    }

    function cursos(data) {
        if(data == null) return;

        const gradoseleccionado = data.gradoseleccionado;

        if(gradoseleccionado == null) return;

        const cursos = gradoseleccionado.cursos;

        if(cursos.length <= 0) return;

        $("#listado-maestro-cursos").empty();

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
                        const params = {
                            "grados": data.grados,
                            "gradoseleccionado": data.gradoseleccionado,
                            "cursoseleccionado": val,
                        };

                        unidades(params);
                    },
                },
            });

            $(curso).appendTo(contenedorCurso);
            $(contenedorCurso).appendTo("#listado-maestro-cursos");
        });

        agregarContenidoASesionStorage("#contenido-maestro-cursos", data);
    }

    function unidades(data) {
        if(data == null) return;

        const cursoseleccionado = data.cursoseleccionado;
        const unidades = cursoseleccionado.unidades;

        if(unidades.length <= 0) return;

        $("#listado-maestro-unidades").empty();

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
                "onclick": `App.blocks("#unidad${i}", "content_toggle")`,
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
                        const params = {
                            "grados": data.grados,
                            "gradoseleccionado": data.gradoseleccionado,
                            "cursoseleccionado": data.cursoseleccionado,
                            "unidadseleccionada": val,
                        };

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
                        const params = {
                            "grados": data.grados,
                            "gradoseleccionado": data.gradoseleccionado,
                            "cursoseleccionado": data.cursoseleccionado,
                            "unidadseleccionada": val,
                        };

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
            $(bloqueUnidad).appendTo("#listado-maestro-unidades");
        });

        agregarContenidoASesionStorage("#contenido-maestro-unidades", data);
    }

    function temas(data) {
        if(data == null) return;

        $("#listado-maestro-temas").empty();

        const unidadseleccionada = data.unidadseleccionada;
        const payload = {
            "course_unit_id": unidadseleccionada.id,
        };

        $.ajax({
            url: "ws/web/topics",
            type: "POST",
            data: payload,
            success: function(response) {
                if(!response.result) return;
                const temas = response.records;
                if(temas.length <= 0) return;

                $.each(temas, function(i, val) {
                    const contenedorTema = $("<div></div>", {
                        "class": "col-xs-12 col-sm-6 col-md-4 col-lg-3",
                    });
                    const contenedorTemaEnlace = $("<a></a>", {
                        "class": "thumbnail",
                    });
                    const contenedorBotonEditarTema = $("<div></div>", {
                    });
                    const botonEditarTema = $("<button></button>", {
                        "type": "button",
                        "class": "btn btn-primary",
                        text: "Editar tema",
                        on: {
                            click: function() {
                                mostrarModalEditarTema(val);
                            },
                        },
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
    
                    $(botonEditarTema).appendTo(contenedorBotonEditarTema);
                    $(contenedorBotonEditarTema).appendTo(contenedorTemaEnlace);
                    $(contenedorTemaEtiquetaTitulo).appendTo(contenedorTemaDetalles);
                    $(contenedorTemaTitulo).appendTo(contenedorTemaDetalles);
                    $(contenedorTemaEtiquetaDescripcion).appendTo(contenedorTemaDetalles);
                    $(contenedorTemaDescripcion).appendTo(contenedorTemaDetalles);
                    $(contenedorTemaEtiquetaCreditos).appendTo(contenedorTemaDetalles);
                    $(contenedorTemaCreditos).appendTo(contenedorTemaDetalles);
                    $(contenedorTemaDetalles).appendTo(contenedorTemaEnlace);
                    $(contenedorTemaEnlace).appendTo(contenedorTema);
                    $(contenedorTema).appendTo("#listado-maestro-temas");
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
                        delay: 5000,
                    });
                }
            },
        });

        agregarContenidoASesionStorage("#contenido-maestro-temas", data);
    }

    function mostrarModalEditarTema(tema) {
        $("#form-editar-tema input[name='title']").val(tema.title);
        $("#form-editar-tema textarea[name='description']").val(tema.description);
        $("#form-editar-tema input[name='credits']").val(tema.credits);
        $("#form-editar-tema").attr("data-temaid", tema.id);    
        $("#modal-editar-tema").modal("show");
    }

    $('#form-editar-tema').on('submit', function(e) {
        e.preventDefault();

        if(!$(this).valid()) return;

        let contenidoActivo = sessionStorage.getItem("contenidoactivo");
        let jsonObtenido = JSON.parse(contenidoActivo);
        let data = jsonObtenido.data;

        const tema = {
            "id": e.target.dataset.temaid,
            "course_unit_id": data.unidadseleccionada.id,
        };
        const camposFormulario = $("#form-editar-tema").serializeArray();
        $(camposFormulario).each(function(i, val) {
            if(val.name != "_token") {
                tema[val.name] = val.value;
            }
        });
        const payload = { "topic": tema };

        $.ajax({
            url: "ws/web/updateTopic",
            type: "POST",
            data: payload,
            success: function(response) {
                if(response.result) {
                    jQuery.notify({
                        icon: "fa fa-check",
                        message: "Tema editado exitosamente",
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-editar-tema").modal("hide");
                    temas(data);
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
                        delay: 5000,
                    });
                }

                $("#modal-editar-tema").modal("hide");
            },
        });
    });

    $('#form-editar-tema').validate({
        errorClass: 'help-block text-right animated fadeInDown',
        errorElement: 'div',
        errorPlacement: function(error, e) {
            $(e).parents('.form-group .form-material').append(error);
        },
        highlight: function(e) {
            $(e).closest('.form-group').removeClass('has-error').addClass('has-error');
            $(e).closest('.help-block').remove();
        },
        success: function(e) {
            $(e).closest('.form-group').removeClass('has-error');
            $(e).closest('.help-block').remove();
        },
        rules: {
            'title' : {
                required : true,
                minlength : 4,
                maxlength : 100
            },
            'description': {
                required: true,
                minlength : 4,
                maxlength : 250,
            },
            'credits': {
                required: true,
            },
        },
        messages: {
            'title' : {
                required : 'El campo título es obligatorio',
                minlength : 'El nombre debe contener mas de 4 letras',
                maxlength : 'El nombre debe contener menos de 100 letras',
            },
            'description': {
                required : 'El campo descripción es obligatorio',
                minlength : 'La descripción debe contener mas de 4 letras',
                maxlength : 'La descripción debe contener menos de 250 letras'
            },
            'credits': {
                required : 'El campo créditos es obligatorio',
            },
        }
    });

    function tareas(data) {
        if(data == null) return;

        $("#contenido-maestro-tareas #listado-maestro-tareas").empty();

        const unidadseleccionada = data.unidadseleccionada;
        const payload = {
            "course_unit_id": unidadseleccionada.id,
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
                                const params = {
                                    "grados": data.grados,
                                    "gradoseleccionado": data.gradoseleccionado,
                                    "cursoseleccionado": data.cursoseleccionado,
                                    "unidadseleccionada": data.unidadseleccionada,
                                    "tareaseleccionada": val,
                                };
    
                                detalleTarea(params);
                            }
                        },
                    });
    
                    const contenedorTareaIconoEstado = $("<i></i>", {
                        "class": "fa fa-file-text fa-2x col-xs-1",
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
                    $(contenedorTarea).appendTo("#contenido-maestro-tareas #listado-maestro-tareas");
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

        agregarContenidoASesionStorage("#contenido-maestro-tareas", data);
    }

    function detalleTarea(data) {
        if(data == null) return;

        const cursoseleccionado = data.cursoseleccionado;
        const unidadseleccionada = data.unidadseleccionada;
        const tareaseleccionada = data.tareaseleccionada;

        $('#contenido-maestro-pestanas a[href="#contenido-maestro-pestana-detalle-tarea"]').tab('show');

        if(cursoseleccionado == null || unidadseleccionada == null || tareaseleccionada == null) return;

        $("#contenido-maestro-detalle-tarea-menu").empty();

        const menuItemEditarTarea = $("<li></li>", {
            "id": "contenido-maestro-detalle-tarea-editar-tarea",
            on: {
                click: function(e) {
                    e.preventDefault();
                    mostrarModalEditarTarea(data);
                },
            },
        });
        const menuItemEditarTareaEnlace = $("<a></a>", {
            "href": "#",
        });
        const menuItemEditarTareaIcono = $("<i></i>", {
            "class": "fa fa-pencil fa-lg",
            "aria-hidden": "true",
            "style": "margin-right: 5px;",
        });
        const menuItemEditarTareaTexto = $("<span></span>", {
            text: "Editar tarea",
        })
        $(menuItemEditarTareaIcono).appendTo(menuItemEditarTareaEnlace);
        $(menuItemEditarTareaTexto).appendTo(menuItemEditarTareaEnlace);
        $(menuItemEditarTareaEnlace).appendTo(menuItemEditarTarea);
        $(menuItemEditarTarea).appendTo("#contenido-maestro-detalle-tarea-menu");
        const menuItemAsignarTarea = $("<li></li>", {
            "id": "contenido-maestro-detalle-tarea-asignar-tarea",
            on: {
                click: function(e) {
                    e.preventDefault();
                    mostrarModalAsignarTarea(data);
                },
            },
        });
        const menuItemAsignarTareaEnlace = $("<a></a>", {
            "href": "#",
        });
        const menuItemAsignarTareaIcono = $("<i></i>", {
            "class": "fa fa-user-plus fa-lg",
            "aria-hidden": "true",
            "style": "margin-right: 5px;",
        });
        const menuItemAsignarTareaTexto = $("<span></span>", {
            text: "Asignar tarea",
        });
        $(menuItemAsignarTareaIcono).appendTo(menuItemAsignarTareaEnlace);
        $(menuItemAsignarTareaTexto).appendTo(menuItemAsignarTareaEnlace);
        $(menuItemAsignarTareaEnlace).appendTo(menuItemAsignarTarea);
        $(menuItemAsignarTarea).appendTo("#contenido-maestro-detalle-tarea-menu");


        $("#contenido-maestro-detalle-tarea-seccion-titulo h4").text(tareaseleccionada.title);
        const fechaDisponibleDesde = new Date(tareaseleccionada.active_since);
        const fechaDisponibleHasta = new Date(tareaseleccionada.active_until);
        const fechaDisponibleDesdeFormateada = fechaDisponibleDesde.toLocaleDateString('es-gt', {day: "numeric", month: "long", year: "numeric", hour: "2-digit", minute: "2-digit"});
        const fechaDisponibleHastaFormateada = fechaDisponibleHasta.toLocaleDateString('es-gt', {day: "numeric", month: "long", year: "numeric", hour: "2-digit", minute: "2-digit"});
        $("#contenido-maestro-detalle-tarea-seccion-fechas #contenido-maestro-disponible-desde").text(fechaDisponibleDesdeFormateada);
        $("#contenido-maestro-detalle-tarea-seccion-fechas #contenido-maestro-disponible-hasta").text(fechaDisponibleHastaFormateada);
        $("#contenido-maestro-detalle-tarea-seccion-descripcion p").text(tareaseleccionada.description);
        $("#contenido-maestro-detalle-tarea-seccion-valor p").text(`${tareaseleccionada.value} punto${tareaseleccionada.value == 1 ? '' : 's'}`);

        const detalleTareaBoton = $("<button></button>", {
            "type": "button",
            "class": "btn btn-primary btn-lg",
            "id": "contenido-maestro-detalle-tarea-boton",
            text: "Ver tareas entregadas",
            on: {
                click: function() {
                    mostrarPantallaListadoTareasEntregadas(tareaseleccionada);
                },
            },
        });

        $("#contenido-maestro-detalle-tarea-contenedor-boton").empty();
        $(detalleTareaBoton).appendTo("#contenido-maestro-detalle-tarea-contenedor-boton");
        agregarContenidoASesionStorage("#contenido-maestro-detalle-tarea", data);
    }

    function mostrarModalAsignarTarea(data) {
        if(data == null) return;

        const tareaseleccionada = data.tareaseleccionada;
        const payload = {
            "task_id": tareaseleccionada.id,
        };

        $.ajax({
            url: "ws/web/listOfStudentsByCourse",
            type: "POST",
            data: payload,
            success: function(response) {
                if(!response.result) return;
    
                $("#listado-alumnos-asignar-tarea").empty();
    
                const estudiantes = response.records;
    
                $.each(estudiantes, function(i, val) {                
                    const contenedorItemListadoAsignarTarea = $("<div></div>", {
                        "class": "panel panel-default",
                        on: {
                            click: function(e) {
                                const payloadRequest = {
                                    "user_id": val.id,
                                    "task_id": tareaseleccionada.id,
                                };

                                $.ajax({
                                    url: "ws/web/manualTaskAssignment",
                                    type: "POST",
                                    data: payloadRequest,
                                    success: function(response) {
                                        if(response.result) {
                                            $("#modal-asignar-tarea").modal("hide");
                                            jQuery.notify({
                                                icon: "fa fa-check",
                                                message: "Tarea asignada exitosamente",
                                            }, {
                                                type: "success",
                                                z_index: 10000,
                                                delay: 5000
                                            });
                                            tareas(data);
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

                                        $("#modal-asignar-tarea").modal("hide");
                                    },
                                });
                            },
                        },
                    });
                    const contenedorItemListadoAsignarTareaCuerpo = $("<div></div>", {
                        "class": "panel-body",
                    });
                    const contenedorItemListadoAsignarTareaEncabezado = $("<h5></h5>", {
                        text: `${val.first_name} ${val.last_name}`
                    });
    
                    $(contenedorItemListadoAsignarTareaEncabezado).appendTo(contenedorItemListadoAsignarTareaCuerpo);
                    $(contenedorItemListadoAsignarTareaCuerpo).appendTo(contenedorItemListadoAsignarTarea);
                    $(contenedorItemListadoAsignarTarea).appendTo("#listado-alumnos-asignar-tarea");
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

        $("#modal-asignar-tarea").modal("show");
    }

    function mostrarPantallaListadoTareasEntregadas(tareaseleccionada) {
        $("#contenido-maestro-detalle-tarea").hide();
        $("#listado-maestro-tareas-entregadas").empty();

        const asignados = tareaseleccionada.assigned;

        $.each(asignados, function(i, val) {
            const contenedorTareaEntregada = $("<div></div>", {
                "class": "panel panel-default",
                on: {
                    click: function() {
                        if(val.status == 0) {
                            jQuery.notify({
                                icon: "fa fa-times",
                                message: "El proceso de entrega no ha sido realizado"
                            }, {
                                type: "danger",
                                z_index: 10000,
                                delay: 5000
                            });

                            return;
                        } else if(val.status == 2 || val.status == 3) {
                            mostrarPantallaTareaEntregada(tareaseleccionada, val)
                        }
                    },
                },
            });
            const contenedorTareaEntregadaCuerpo = $("<div></div>", {
                "class": "panel-body",
            });
            const contenedorTareaEntregadaCuerpoEncabezado = $("<h4></h4>", {
                text: `${val.user.first_name} ${val.user.last_name}`,
            });
            const contenedorTareaEntregadaDetalles = $("<div></div>");

            const puntos = val.score == null ? 0 : val.score;
            const contenedorTareaEntregadaPuntos = $("<span></span>", {
                text: `${puntos} punto${puntos == 1 ? '' : 's'}`,
                "style": "margin-right: 10px;",
            });

            const iconoEstadoTarea = {
                0: {
                    "class": "glyphicon glyphicon-ban-circle",
                    "style": "color: red; margin-right: 10px;",
                },
                2: {
                    "class": "glyphicon glyphicon-ok-sign",
                    "style": "color: #e5be01; margin-right: 10px;",
                },
                3: {
                    "class": "glyphicon glyphicon-ok-sign",
                    "style": "color: green; margin-right: 10px;",
                },
            };
            const contenedorTareaEntregadaIconoEstado = $("<span></span>", {
                "class": iconoEstadoTarea[val.status].class,
                "style": iconoEstadoTarea[val.status].style,
                "aria-hidden": "true",
            });

            const textoEstadoTarea = {
                0: "no entregado",
                2: "entregado",
                3: "calificado",
            };
            
            const contenedorTareaEntregadaTextoEstado = $("<span></span>", {
                text: textoEstadoTarea[val.status],
            });

            $(contenedorTareaEntregadaPuntos).appendTo(contenedorTareaEntregadaDetalles);
            $(contenedorTareaEntregadaIconoEstado).appendTo(contenedorTareaEntregadaDetalles);
            $(contenedorTareaEntregadaTextoEstado).appendTo(contenedorTareaEntregadaDetalles);
            $(contenedorTareaEntregadaCuerpoEncabezado).appendTo(contenedorTareaEntregadaCuerpo);
            $(contenedorTareaEntregadaDetalles).appendTo(contenedorTareaEntregadaCuerpo);
            $(contenedorTareaEntregadaCuerpo).appendTo(contenedorTareaEntregada);
            $(contenedorTareaEntregada).appendTo("#listado-maestro-tareas-entregadas");
        });

        $("#contenido-maestro-tareas-entregadas").show();
    }

    function mostrarPantallaTareaEntregada(tareaseleccionada, asignado) {
        if(tareaseleccionada == null || asignado == null) return;
        $("#contenido-maestro-tareas-entregadas").hide();

        $("#seccion-estudiante #seccion-estudiante-texto").text(`${asignado.user.first_name} ${asignado.user.last_name}`);
        $("#seccion-tipo-archivo #seccion-tipo-archivo-texto").text(`${asignado.mime}`);
        $("#seccion-valor-tarea #seccion-valor-tarea-texto").text(`${tareaseleccionada.value} punto${tareaseleccionada.value == 1 ? "" : "s"}`);
        const fechaEntregadaPartes = asignado.delivered_at.split(" ")[0].split("-");
        $("#seccion-entregado #seccion-entregado-texto").text(`${fechaEntregadaPartes[2]}/${fechaEntregadaPartes[1]}/${fechaEntregadaPartes[0]}`);

        const tareaEntregadaBotonDescargar = $("<a></a>", {
            "role": "button",
            "href": asignado.path,
            "class": "btn btn-primary",
            text: "Descargar",
        });

        $("#seccion-descargar-archivo").empty();
        $(tareaEntregadaBotonDescargar).appendTo("#seccion-descargar-archivo");

        $("#tarea-entregada-contenedor-calificacion").empty();

        if(asignado.status == 2) {
            const contenedorCuadroTextoCalificacionTareaEntregada = $("<div></div>", {
                "class": "form-group",
            });

            const cuadroTextoCalificacionTareaEntregada = $("<input></input>", {
                "type": "number",
                "class": "form-control",
                "placeholder": "Calificación",
                "name": "calificacion-tarea-entregada",
            });

            const botonCalificarTareaEntregada = $("<a></a>", {
                "role": "button",
                "href": "#",
                "class": "btn btn-primary",
                text: "Calificar",
                on: {
                    click: function(e) {
                        e.preventDefault();
                        const calificacion = $("#tarea-entregada-contenedor-calificacion input[name='calificacion-tarea-entregada']").val();

                        if(calificacion == null || calificacion == "") return;

                        const payload = {
                            "student_id": asignado.user_id,
                            "task_id": asignado.task_id,
                            "score": calificacion,
                        };

                        $.ajax({
                            url: "ws/web/setScoreTask",
                            type: "POST",
                            data: payload,
                            success: function(response) {
                                let contenidoActivo = sessionStorage.getItem("contenidoactivo");
                                let jsonObtenido = JSON.parse(contenidoActivo);
                                let data = jsonObtenido.data;

                                jQuery.notify({
                                    icon: "fa fa-check",
                                    message: "Tarea calificada exitosamente",
                                }, {
                                    type: "danger",
                                    z_index: 10000,
                                    delay: 5000
                                });

                                tareas(data);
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
                    },
                },
            });

            $(cuadroTextoCalificacionTareaEntregada).appendTo(contenedorCuadroTextoCalificacionTareaEntregada);
            $(contenedorCuadroTextoCalificacionTareaEntregada).appendTo("#tarea-entregada-contenedor-calificacion");
            $(botonCalificarTareaEntregada).appendTo("#tarea-entregada-contenedor-calificacion");
        } else if(asignado.status == 3) {
            const parrafoCalificacion = $("<h4></h4>", {
                "class": "text-center",
                text: `${asignado.score} punto${asignado.score == 1 ? "" : "s"}`,
            });

            $(parrafoCalificacion).appendTo("#tarea-entregada-contenedor-calificacion");
        }


        $("#contenido-maestro-tarea-entregada").show();
    }

    function mostrarModalEditarTarea(data) {        
        const unidadseleccionada = data.unidadseleccionada;
        const tarea = data.tareaseleccionada;
        const payloadRequest = {
            "course_unit_id": unidadseleccionada.id,
        };

        $.ajax({
            url: "ws/web/topics",
            type: "POST",
            data: payloadRequest,
            success: function(response) {
                if(response.result) {
                    const temas = response.records;

                    $("#tema_id_editar_tarea").empty();
    
                    const option = $("<option></option>", {
                        "value": 0,
                        text: "Seleccione un tema",
                    });
    
                    $("#tema_id_editar_tarea").select2();
                    $(option).appendTo("#tema_id_editar_tarea");
    
                    $.each(temas, function(i, val) {
                        const option = $("<option></option>", {
                            "value": val.id,
                            text: val.title,
                        });
                        $(option).appendTo("#tema_id_editar_tarea");
                    });
    
                    $("#tema_id_editar_tarea").val(tarea.topic_id).trigger('change');
                } else {
                    const option = $("<option></option>", {
                        text: "No hay temas",
                    });
                    $(option).appendTo("#tema_id_editar_tarea");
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

        $("#form-editar-tarea").attr("data-tareaid", tarea.id);    
        $("#form-editar-tarea input[name='title']").val(tarea.title);
        $("#form-editar-tarea textarea[name='description']").val(tarea.description);
        $("#form-editar-tarea input[name='value']").val(tarea.value);

        $("#form-editar-tarea #active_since").datetimepicker({
            format: "dd/mm/yyyy hh:ii",
            autoclose: true,
        });

        const fechaHoraInicioPartes = tarea.active_since.split(" ");
        const fechaInicioPartes = fechaHoraInicioPartes[0].split("-");
        const horaInicioPartes = fechaHoraInicioPartes[1].split(":");
        $("#form-editar-tarea #active_since").val(`${fechaInicioPartes[2]}/${fechaInicioPartes[1]}/${fechaInicioPartes[0]} ${horaInicioPartes[0]}:${horaInicioPartes[1]}`);

        $("#form-editar-tarea #active_until").datetimepicker({
            format: "dd/mm/yyyy hh:ii",
            autoclose: true,
        });

        const fechaHoraFinPartes = tarea.active_until.split(" ");
        const fechaFinPartes = fechaHoraFinPartes[0].split("-");
        const horaFinPartes = fechaHoraFinPartes[1].split(":");
        $("#form-editar-tarea #active_until").val(`${fechaFinPartes[2]}/${fechaFinPartes[1]}/${fechaFinPartes[0]} ${horaFinPartes[0]}:${horaFinPartes[1]}`);

        if(tarea.accept_delays) {
            $("#form-editar-tarea input[name='accept_delays']").prop("checked", true);
        } else {
            $("#form-editar-tarea input[name='accept_delays']").prop("checked", false);
        }

        $("#modal-editar-tarea").modal("show");
    }

    $('#form-editar-tarea').on('submit', function(e) {
        e.preventDefault();

        if(!$(this).valid()) return;
        const camposFormulario = $("#form-editar-tarea").serializeArray();
        const tarea = {
            "id": e.target.dataset.tareaid,
        };

        if(camposFormulario.length == 7) {
            tarea["accept_delays"] = 0;
        }

        $.each(camposFormulario, function(i, val) {
            if(val.name != "_token") {
                tarea[val.name] = val.value;
            }
        });

        const fechaHoraInicioPartes = tarea["active_since"].split(" ");
        const fechaInicioPartes = fechaHoraInicioPartes[0].split("/");
        const fechaHoraFinPartes = tarea["active_until"].split(" ");
        const fechaFinPartes = fechaHoraFinPartes[0].split("/");
        tarea["active_since"] = `${fechaInicioPartes[2]}-${fechaInicioPartes[1]}-${fechaInicioPartes[0]} ${fechaHoraInicioPartes[1]}`;
        tarea["active_until"] = `${fechaFinPartes[2]}-${fechaFinPartes[1]}-${fechaFinPartes[0]} ${fechaHoraFinPartes[1]}`;

        const payload = {
            "task": tarea,
        };

        $.ajax({
            url: "ws/web/updateTask",
            type: "POST",
            data: payload,
            success: function(response) {
                if(!response.result) {
                    $("#modal-editar-tarea").modal("hide");
                    return;
                }
    
                let contenidoActivo = sessionStorage.getItem("contenidoactivo");
                let jsonObtenido = JSON.parse(contenidoActivo);
                let data = jsonObtenido.data;
    
                tareas(data);
                $("#modal-editar-tarea").modal("hide");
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
                $("#modal-editar-tarea").modal("hide");
            }
        });
    });

    $('#form-editar-tarea').validate({
        errorClass: 'help-block text-right animated fadeInDown',
        errorElement: 'div',
        errorPlacement: function(error, e) {
            $(e).parents('.form-group .form-material').append(error);
        },
        highlight: function(e) {
            $(e).closest('.form-group').removeClass('has-error').addClass('has-error');
            $(e).closest('.help-block').remove();
        },
        success: function(e) {
            $(e).closest('.form-group').removeClass('has-error');
            $(e).closest('.help-block').remove();
        },
        rules: {
            'title' : {
                required : true,
                minlength : 4,
                maxlength : 100
            },
            'description': {
                required: true,
                minlength : 4,
                maxlength : 250,
            },
            'value': {
                required: true,
                number: true,
            },
            'topic_id': {
                required: true,
            },
            'active_since': {
                required: true,
            },
            'active_until': {
                required: true,
            },
        },
        messages: {
            'title' : {
                required : 'El campo título es obligatorio',
                minlength : 'El nombre debe contener mas de 4 letras',
                maxlength : 'El nombre debe contener menos de 100 letras',
            },
            'description': {
                required : 'El campo descripción es obligatorio',
                minlength : 'La descripción debe contener mas de 4 letras',
                maxlength : 'La descripción debe contener menos de 250 letras'
            },
            'value': {
                required : 'Debe asignar un valor a la tarea',
            },
            'topic_id': {
                required: 'El campo tema es obligatorio',
            },
            'active_since': {
                required: 'El campo fecha de inicio es obligatorio',
            },
            'active_until': {
                required: 'El campo fecha fin es obligatorio',
            },
        }
    });

    $('#contenido-maestro-pestanas a[href="#contenido-maestro-pestana-comentarios-tarea"]').on("click", function() {
        const contenidoActivo = sessionStorage.getItem("contenidoactivo");
        const jsonObtenido = JSON.parse(contenidoActivo);
        const data = jsonObtenido.data;

        if(data == null) return;

        const payloadRequest = {
            "task_id": data.tareaseleccionada.id,
        };

        $.ajax({
            url: "ws/web/taskComments",
            type: "POST",
            data: payloadRequest,
            success: function(response) {
                if(!response.result) return;
    
                $("#contenido-maestro-seccion-listado-comentarios-tarea").empty();
                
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
                    $(contenedorComentario).appendTo("#contenido-maestro-seccion-listado-comentarios-tarea");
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

    $("#contenido-maestro-boton-enviar-comentario").on("click", function(e) {
        let comentario = $("#contenido-maestro-cuadro-texto-envio-comentario")[0].value.trim();
        $("#contenido-maestro-cuadro-texto-envio-comentario")[0].value = "";
        if(comentario == null || comentario == undefined || comentario == "") return;
        enviarComentario(comentario);
    });

    $("#contenido-maestro-cuadro-texto-envio-comentario").on("keypress", function(e) {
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
                $('#contenido-maestro-pestanas a[href="#contenido-maestro-pestana-comentarios-tarea"]').trigger("click");    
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

    $("#contenido-maestro-temas-abrir-modal-nuevo-tema").on("click", function() {
        $("#modal-nuevo-tema").modal("show");
    });

    $('#form-nuevo-tema').on('submit', function(e) {
        e.preventDefault();

        if(!$(this).valid()) return;

        let contenidoActivo = sessionStorage.getItem("contenidoactivo");
        let jsonObtenido = JSON.parse(contenidoActivo);
        let data = jsonObtenido.data;

        const payload = {
            "course_unit_id": data.unidadseleccionada.id,
        };

        const camposFormulario = $("#form-nuevo-tema").serializeArray();
        $(camposFormulario).each(function(i, val) {
            if(val.name != "_token") {
                payload[val.name] = val.value;
            }
        });

        $.ajax({
            url: "ws/web/addTopic",
            type: "POST",
            data: payload,
            success:  function(response) {
                if(!response.result) {
                    $("#modal-nuevo-tema").modal("hide");
                    return;
                }

                jQuery.notify({
                    icon: "fa fa-check",
                    message: "Tema agregado exitosamente",
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
    
                $("#modal-nuevo-tema").modal("hide");
                temas(data);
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

    $('#form-nuevo-tema').validate({
        errorClass: 'help-block text-right animated fadeInDown',
        errorElement: 'div',
        errorPlacement: function(error, e) {
            $(e).parents('.form-group .form-material').append(error);
        },
        highlight: function(e) {
            $(e).closest('.form-group').removeClass('has-error').addClass('has-error');
            $(e).closest('.help-block').remove();
        },
        success: function(e) {
            $(e).closest('.form-group').removeClass('has-error');
            $(e).closest('.help-block').remove();
        },
        rules: {
            'title' : {
                required : true,
                minlength : 4,
                maxlength : 100
            },
            'description': {
                required: true,
                minlength : 4,
                maxlength : 250,
            },
            'credits': {
                required: true,
            },
        },
        messages: {
            'title' : {
                required : 'El campo título es obligatorio',
                minlength : 'El nombre debe contener mas de 4 letras',
                maxlength : 'El nombre debe contener menos de 100 letras',
            },
            'description': {
                required : 'El campo descripción es obligatorio',
                minlength : 'La descripción debe contener mas de 4 letras',
                maxlength : 'La descripción debe contener menos de 250 letras'
            },
            'credits': {
                required : 'El campo créditos es obligatorio',
            },
        }
    });

    $("#contenido-maestro-tareas-abrir-modal-nueva-tarea").on("click", function() {
        $("#active_since").datetimepicker({
            format: "dd/mm/yyyy hh:ii",
            autoclose: true,
        });

        $("#active_until").datetimepicker({
            format: "dd/mm/yyyy hh:ii",
            autoclose: true,
        });

        let contenidoActivo = sessionStorage.getItem("contenidoactivo");
        let jsonObtenido = JSON.parse(contenidoActivo);
        let data = jsonObtenido.data;

        if(data == null) return;

        const unidadseleccionada = data.unidadseleccionada;
        const payload = {
            "course_unit_id": unidadseleccionada.id,
        };

        $.ajax({
            url: "ws/web/topics",
            type: "POST",
            data: payload,
            success: function(response) {
                if(response.result) {
                    const temas = response.records;

                    $("#tema_id_nueva_tarea").empty();
    
                    const option = $("<option></option>", {
                        "value": 0,
                        text: "Seleccione un tema",
                    });
    
                    $("#tema_id_nueva_tarea").select2();
                    $(option).appendTo("#tema_id_nueva_tarea");
    
                    $.each(temas, function(i, val) {
                        const option = $("<option></option>", {
                            "value": val.id,
                            text: val.title,
                        });
                        $(option).appendTo("#tema_id_nueva_tarea");
                    });
                } else {
                    const option = $("<option></option>", {
                        text: "No hay temas",
                    });
                    $(option).appendTo("#tema_id_nueva_tarea");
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

        $("#modal-nueva-tarea").modal("show");
    });

    $('#form-nueva-tarea').on('submit', function(e) {
        e.preventDefault();

        if(!$(this).valid()) return;
        const camposFormulario = $("#form-nueva-tarea").serializeArray();
        const payload = {};

        if(camposFormulario.length == 7) {
            payload["accept_delays"] = 0;
        }

        $(camposFormulario).each(function(i, val) {
            if(val.name != "_token") {
                payload[val.name] = val.value;
            }
        });

        const fechaHoraInicioPartes = payload["active_since"].split(" ");
        const fechaInicioPartes = fechaHoraInicioPartes[0].split("/");
        const fechaHoraFinPartes = payload["active_until"].split(" ");
        const fechaFinPartes = fechaHoraFinPartes[0].split("/");

        payload["active_since"] = `${fechaInicioPartes[2]}-${fechaInicioPartes[1]}-${fechaInicioPartes[0]} ${fechaHoraInicioPartes[1]}`;
        payload["active_until"] = `${fechaFinPartes[2]}-${fechaFinPartes[1]}-${fechaFinPartes[0]} ${fechaHoraFinPartes[1]}`;

        $.ajax({
            url: "ws/web/addTask",
            type: "POST",
            data: payload,
            success: function(response) {
                if(!response.result) {
                    $("#modal-nueva-tarea").modal("hide");
                    return;
                }
    
                let contenidoActivo = sessionStorage.getItem("contenidoactivo");
                let jsonObtenido = JSON.parse(contenidoActivo);
                let data = jsonObtenido.data;

                $("#modal-nueva-tarea").modal("hide");
                jQuery.notify({
                    icon: "fa fa-check",
                    message: "Tarea agregada exitosamente",
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                tareas(data);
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
                $("#modal-nueva-tarea").modal("hide");
            },
        });
    });

    $('#form-nueva-tarea').validate({
        errorClass: 'help-block text-right animated fadeInDown',
        errorElement: 'div',
        errorPlacement: function(error, e) {
            $(e).parents('.form-group .form-material').append(error);
        },
        highlight: function(e) {
            $(e).closest('.form-group').removeClass('has-error').addClass('has-error');
            $(e).closest('.help-block').remove();
        },
        success: function(e) {
            $(e).closest('.form-group').removeClass('has-error');
            $(e).closest('.help-block').remove();
        },
        rules: {
            'title' : {
                required : true,
                minlength : 4,
                maxlength : 100
            },
            'description': {
                required: true,
                minlength : 4,
                maxlength : 250,
            },
            'value': {
                required: true,
                number: true,
            },
            'topic_id': {
                required: true,
            },
            'active_since': {
                required: true,
            },
            'active_until': {
                required: true,
            },
        },
        messages: {
            'title' : {
                required : 'El campo título es obligatorio',
                minlength : 'El nombre debe contener mas de 4 letras',
                maxlength : 'El nombre debe contener menos de 100 letras',
            },
            'description': {
                required : 'El campo descripción es obligatorio',
                minlength : 'La descripción debe contener mas de 4 letras',
                maxlength : 'La descripción debe contener menos de 250 letras'
            },
            'value': {
                required : 'Debe asignar un valor a la tarea',
            },
            'topic_id': {
                required: 'El campo tema es obligatorio',
            },
            'active_since': {
                required: 'El campo fecha de inicio es obligatorio',
            },
            'active_until': {
                required: 'El campo fecha fin es obligatorio',
            },
        }
    });

    $("#contenido-maestro-cursos #regreso-inicio").on("click", grados);
    $("#contenido-maestro-unidades #regreso-inicio").on("click", grados);
    $("#contenido-maestro-temas #regreso-inicio").on("click", grados);
    $("#contenido-maestro-tareas #regreso-inicio").on("click", grados);
    $("#contenido-maestro-detalle-tarea #regreso-inicio").on("click", grados);
    $("#contenido-maestro-tareas-entregadas #regreso-inicio").on("click", grados);
    $("#contenido-maestro-tarea-entregada #regreso-inicio").on("click", grados);
});
