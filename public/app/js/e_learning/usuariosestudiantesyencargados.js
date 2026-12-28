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

    // Al recargar la página se sigue en la tarea abierta. Si no hay ninguna, en la lista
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
        $("#contenido-estudiante-tareas, #contenido-estudiante-una-tarea, #contenido-estudiante-vista-contactos, #contenido-estudiante-vista-chat-personal")
            .hide().removeClass("ocultar-pantalla");
    }

    // Al volver del chat
    $("#contenido-estudiante-vista-contactos #regreso-inicio, #contenido-estudiante-vista-chat-personal #regreso-inicio").on("click", function() {
        listaDeTareas.mostrar();
        $("#contenido-estudiante-boton-contactos").show();
        $("#estudiante-contenedor-pantallas").show();
    });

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
        pantallaDeTarea.siSePuedeSalir(function() {
            $("#contenido-estudiante-boton-contactos").prop("disabled", true);
            ocultarPantallas();
            $("#estudiante-contenedor-pantallas").hide();
            contactos();
            $("#contenido-estudiante-boton-contactos").prop("disabled", false);
            $("#contenido-estudiante-vista-contactos").show();
        });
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

        // personalChat() tapa la pantalla: un mensaje que llega no puede llevarse un archivo elegido o un comentario
        if(pantallaDeTarea.hayEscrito()) return;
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
