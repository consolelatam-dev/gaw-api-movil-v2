$(function() {
    // B-21b: el formulario manda cada salto de línea como \r\n, y el servidor lo contaría como 2 caracteres.
    // Con un solo \n, lo que el contador del formulario acepta también lo acepta el servidor.
    function unSaltoPorLinea(texto) {
        return texto.replace(/\r\n/g, "\n");
    }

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

    const listaDeTareas = crearListaDeTareas({
        alMostrar: function() {
            agregarContenidoASesionStorage("#contenido-maestro-tareas", null);
        },
        alElegir: function(data) {
            sessionStorage.setItem("contenidoactivo", JSON.stringify({ contenido: "#contenido-maestro-tareas", data: data }));
        },
        alAbrirTarea: detalleTarea,
        alEditarTema: mostrarModalEditarTema,
    });

    // Al recargar la página se sigue en la tarea abierta. Si no hay ninguna, en la lista
    const contenidoGuardado = JSON.parse(sessionStorage.getItem("contenidoactivo"));
    if(contenidoGuardado && contenidoGuardado.contenido == "#contenido-maestro-detalle-tarea" && contenidoGuardado.data) {
        detalleTarea(contenidoGuardado.data);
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
        $("#contenido-maestro-tareas-entregadas").hide();
        $("#contenido-maestro-tarea-entregada").hide();
        $("#contenido-maestro-vista-contactos").hide();
        $("#contenido-maestro-vista-chat-personal").hide();

        if($("#contenido-maestro-tareas").hasClass("ocultar-pantalla")) {
            $("#contenido-maestro-tareas").removeClass("ocultar-pantalla");
        }

        if($("#contenido-maestro-detalle-tarea").hasClass("ocultar-pantalla")) {
            $("#contenido-maestro-detalle-tarea").removeClass("ocultar-pantalla");
        }

        if($("#contenido-maestro-tareas-entregadas").hasClass("ocultar-pantalla")) {
            $("#contenido-maestro-tareas-entregadas").removeClass("ocultar-pantalla");
        }

        if($("#contenido-maestro-tarea-entregada").hasClass("ocultar-pantalla")) {
            $("#contenido-maestro-tarea-entregada").removeClass("ocultar-pantalla");
        }

        if($("#contenido-maestro-vista-contactos").hasClass("ocultar-pantalla")) {
            $("#contenido-maestro-vista-contactos").removeClass("ocultar-pantalla");
        }

        if($("#contenido-maestro-vista-chat-personal").hasClass("ocultar-pantalla")) {
            $("#contenido-maestro-vista-chat-personal").removeClass("ocultar-pantalla");
        }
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
                tema[val.name] = unSaltoPorLinea(val.value);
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
                    listaDeTareas.mostrar();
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
                maxlength : 128
            },
            'description': {
                required: true,
                minlength : 4,
                maxlength : 2000,
            },
            'credits': {
                required: true,
            },
        },
        messages: {
            'title' : {
                required : 'El campo título es obligatorio',
                minlength : 'El nombre debe contener mas de 4 letras',
                maxlength : 'El título admite hasta 128 letras',
            },
            'description': {
                required : 'El campo descripción es obligatorio',
                minlength : 'La descripción debe contener mas de 4 letras',
                maxlength : 'La descripción admite hasta 2000 letras'
            },
            'credits': {
                required : 'El campo créditos es obligatorio',
            },
        }
    });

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
                                            listaDeTareas.mostrar();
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
            "href": `ws/web/entregas/${asignado.id}/archivo`,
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

                                jQuery.notify({
                                    icon: "fa fa-check",
                                    message: "Tarea calificada exitosamente",
                                }, {
                                    type: "success",
                                    z_index: 10000,
                                    delay: 5000
                                });

                                listaDeTareas.mostrar();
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
                tarea[val.name] = unSaltoPorLinea(val.value);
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
    
    
                listaDeTareas.mostrar();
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
                maxlength : 128
            },
            'description': {
                required: true,
                minlength : 4,
                maxlength : 2000,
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
                maxlength : 'El título admite hasta 128 letras',
            },
            'description': {
                required : 'El campo descripción es obligatorio',
                minlength : 'La descripción debe contener mas de 4 letras',
                maxlength : 'La descripción admite hasta 2000 letras'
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
                payload[val.name] = unSaltoPorLinea(val.value);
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
                listaDeTareas.mostrar();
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
                maxlength : 128
            },
            'description': {
                required: true,
                minlength : 4,
                maxlength : 2000,
            },
            'credits': {
                required: true,
            },
        },
        messages: {
            'title' : {
                required : 'El campo título es obligatorio',
                minlength : 'El nombre debe contener mas de 4 letras',
                maxlength : 'El título admite hasta 128 letras',
            },
            'description': {
                required : 'El campo descripción es obligatorio',
                minlength : 'La descripción debe contener mas de 4 letras',
                maxlength : 'La descripción admite hasta 2000 letras'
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
                payload[val.name] = unSaltoPorLinea(val.value);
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
    

                $("#modal-nueva-tarea").modal("hide");
                jQuery.notify({
                    icon: "fa fa-check",
                    message: "Tarea agregada exitosamente",
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                listaDeTareas.mostrar();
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
                maxlength : 128
            },
            'description': {
                required: true,
                minlength : 4,
                maxlength : 2000,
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
                maxlength : 'El título admite hasta 128 letras',
            },
            'description': {
                required : 'El campo descripción es obligatorio',
                minlength : 'La descripción debe contener mas de 4 letras',
                maxlength : 'La descripción admite hasta 2000 letras'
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

    // Contactos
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
        $("#contenido-maestro-boton-contactos").hide();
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

                $("#maestro-listado-contactos").empty();
                
                const contactos = response.records;
                if(contactos.length <= 0) {
                    const contenedorMensajeListadoVacio = $("<div></div>", {
                        "class": "content text-center"
                    });
                    const mensajeListadoVacio = $("<strong></strong>", {
                        text: "No hay contactos disponibles"
                    });

                    $(mensajeListadoVacio).appendTo(contenedorMensajeListadoVacio);
                    $(contenedorMensajeListadoVacio).appendTo("#maestro-listado-contactos");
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
                    $(contenedorContacto).appendTo("#maestro-listado-contactos");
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

    $("#contenido-maestro-boton-contactos").on("click", function(e) {
        e.preventDefault();

        $("#contenido-maestro-boton-contactos").prop("disabled", true);
        ocultarPantallas();
        $("#maestro-contenedor-pantallas").hide();
        contactos();
        $("#contenido-maestro-boton-contactos").prop("disabled", false);
        $("#contenido-maestro-vista-contactos").show();
    });

    $("input#buscar-contacto").on("keyup", function(e) {
        const filtro = $(this).val().toUpperCase();
        const listadoContactos = $("#maestro-listado-contactos .list-group-item");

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
        $("#maestro-chat-boton-enviar-mensaje").prop("disabled", true);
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
                
                $("#maestro-chat-listado-mensajes").empty();
                let mensajesChat = response.records;

                if(mensajesChat.length <= 0) {
                    const contenedorMensajeListadoVacio = $("<div></div>", {
                        "class": "text-center",
                    });
                    const mensajeListadoVacio = $("<strong></strong>", {
                        text: "No hay mensajes disponibles",
                    });
                    $(mensajeListadoVacio).appendTo(contenedorMensajeListadoVacio);
                    $(contenedorMensajeListadoVacio).appendTo("#maestro-chat-listado-mensajes");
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
                        $(elementoFilaMensajeChat).appendTo("#maestro-chat-listado-mensajes");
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
                        $(elementoFilaMensajeChat).appendTo("#maestro-chat-listado-mensajes");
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

        $("#maestro-chat-nombre-contacto").text(`${contactoSeleccionado.nombrecontacto}`)
        $("#contenido-maestro-vista-chat-personal").show();
    }

    function verificarCargaImagenesContenedor() {
        const elementoMaestroChatListadoMensajes = $("#maestro-chat-listado-mensajes");

        const imagenes = elementoMaestroChatListadoMensajes.find("img");
        let imagenesVerificadas = 0;

        function verificarCargaImagen(event) {
            if(event.type === 'error') {
                event.target.src = "http://xecasoft.gaw/images/imagen_no_disponible.jpg"
            }

            imagenesVerificadas++;
            if(imagenesVerificadas === imagenes.length) {
                elementoMaestroChatListadoMensajes.scrollTop(elementoMaestroChatListadoMensajes.prop("scrollHeight") - elementoMaestroChatListadoMensajes.prop("clientHeight"));
            }
        }
        
        imagenes.on("load", verificarCargaImagen);
        imagenes.on("error", verificarCargaImagen);
        if(imagenes.length === 0) {
            elementoMaestroChatListadoMensajes.scrollTop(elementoMaestroChatListadoMensajes.prop("scrollHeight") - elementoMaestroChatListadoMensajes.prop("clientHeight"));
        }
    }

    $("#maestro-chat-listado-mensajes").on("scroll", function(e) {
        if(this.scrollTop <= 0) {
            const usuarioConectadoChat = JSON.parse(sessionStorage.getItem("datosUsuarioConectadoChat"));
            const contactoSeleccionado = JSON.parse(sessionStorage.getItem("contactoSeleccionado"));
            const mensajesAlmacenadoChatEntre = JSON.parse(sessionStorage.getItem(`mensajesChat_${usuarioConectadoChat.id}${contactoSeleccionado.idcontacto}`));
            const cursor = mensajesAlmacenadoChatEntre[mensajesAlmacenadoChatEntre.length - 1];
            personalChat(cursor);
        }
    });

    $("#maestro-chat-boton-cargar-imagen").on("click", function() {
        $("#maestro-input-imagen-subida").val("");
        $("#maestro-input-imagen-subida").trigger("click");
    });

    $("#maestro-input-imagen-subida").on("change", function() {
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

    $("#maestro-chat-input-mensaje").on("keyup", function(e) {
        const mensaje = $(this).val().trim();

        if(mensaje == null || mensaje == "") {
            $("#maestro-chat-boton-enviar-mensaje").prop("disabled", true);
            return;
        };
        
        $("#maestro-chat-boton-enviar-mensaje").prop("disabled", false);

        const code = e.keyCode ? e.keyCode : e.which;
        if(code != 13) return;
        enviarMensajeTexto(mensaje);
        $(this).val("");
        $("#maestro-chat-boton-enviar-mensaje").prop("disabled", true);
    });

    $("#maestro-chat-boton-enviar-mensaje").on("click", function(e) {
        const mensaje = $("#maestro-chat-input-mensaje").val().trim();

        if(mensaje == null || mensaje == "") {
            $("#maestro-chat-boton-enviar-mensaje").prop("disabled", true);
            return;
        }

        enviarMensajeTexto(mensaje);
        $("#maestro-chat-input-mensaje").val("");
        $("#maestro-chat-boton-enviar-mensaje").prop("disabled", true);
    });

    $("#btn-subir-imagen").on("click", function() {
        $(this).prop("disabled", true);
        enviarMensajeImagen();
    });

    $("#contenido-maestro-detalle-tarea #regreso-inicio").on("click", listaDeTareas.mostrar);
    $("#contenido-maestro-tareas-entregadas #regreso-inicio").on("click", listaDeTareas.mostrar);
    $("#contenido-maestro-tarea-entregada #regreso-inicio").on("click", listaDeTareas.mostrar);
    $("#contenido-maestro-vista-contactos #regreso-inicio").on("click", function() {
        listaDeTareas.mostrar();
        $("#contenido-maestro-boton-contactos").show();
        $("#maestro-contenedor-pantallas").show();
    });
    $("#contenido-maestro-vista-chat-personal #regreso-inicio").on("click", function() {
        listaDeTareas.mostrar();
        $("#contenido-maestro-boton-contactos").show();
        $("#maestro-contenedor-pantallas").show();
    });

    usuarioConectadoChat();

    const URL_SOCKET = sessionStorage.getItem("url_socket").replaceAll("\"", "");
    const socket = io(`${URL_SOCKET}`, {
        autoConnect: true,
        forceNew: true,
        transportOptions: {
            polling: {
                extraHeaders: {
                    "x-token": sessionStorage.getItem("jwt_web"),
                },
            },
        },
    });

    socket.on("usuario conectado", function(id) {
        const listadoContactos = $("#maestro-listado-contactos .list-group-item");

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
        const listadoContactos = $("#maestro-listado-contactos .list-group-item");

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
        const imagen = $("#maestro-input-imagen-subida")[0].files[0];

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
                $("#btn-subir-imagen").prop("disabled", false);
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
