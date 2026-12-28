/**
 * Las ventanas de crear y editar temas y tareas, y la de asignar (W-12). Las reglas están en el servidor: aquí se revisa
 * solo lo que falta o no se entiende, y se muestra en su campo lo que el servidor rechaza.
 *
 * alGuardar()              algo cambió en el servidor: hay que volver a pedir la lista
 * alAsignarTarde(tareaId)  se asignó, pero la ventana ya se había cerrado
 */
function crearVentanasDeTareas(alGuardar, alAsignarTarde) {
    const RUTA = "ws/web/tareas-docente/";

    function redondear(numero) {
        return Math.round(numero * 100) / 100;
    }

    /** "2026-12-23T08:05:30" -> "23/12/2026 08:05" */
    function mostrarFecha(iso) {
        const partes = /^(\d{4})-(\d\d)-(\d\d)T(\d\d:\d\d)/.exec(iso || "");
        return partes ? partes[3] + "/" + partes[2] + "/" + partes[1] + " " + partes[4] : "";
    }

    /** "23/12/2026 08:05" -> "2026-12-23T08:05:00". Null si no es una fecha. */
    function leerFecha(texto) {
        const partes = /^(\d\d)\/(\d\d)\/(\d{4}) (\d\d:\d\d)$/.exec(texto);
        return partes ? partes[3] + "-" + partes[2] + "-" + partes[1] + "T" + partes[4] + ":00" : null;
    }

    function avisar(texto, tipo) {
        jQuery.notify({ icon: tipo === "danger" ? "fa fa-times" : "fa fa-check", message: texto }, { type: tipo, z_index: 10000, delay: 5000 });
    }

    /** Lo que comparten las ventanas de tema y de tarea: errores por campo, guardar una sola vez y no perder lo escrito. */
    function crearFormulario(ventana, form) {
        const boton = ventana.find("button[type=submit]");
        let alAbrir = "";
        let guardando = false;
        let guardado = false;

        function escrito() {
            return JSON.stringify(form.serializeArray());
        }

        function hayCambios() {
            return ventana.hasClass("in") && !guardado && escrito() !== alAbrir;
        }

        function limpiarErrores() {
            form.find(".has-error").removeClass("has-error");
            // Con show y hide: el estilo de help-block le gana al atributo hidden, y vacío ocuparía lugar
            form.find("[data-error]").hide().text("");
            form.find("[data-error-general]").prop("hidden", true).text("");
        }

        function marcar(campo, mensaje) {
            const lugar = form.find("[data-error='" + campo + "']");
            if(lugar.length === 0) {
                form.find("[data-error-general]").text(mensaje).prop("hidden", false);
                return;
            }
            lugar.text(mensaje).show().closest(".form-group").addClass("has-error");
        }

        function ocupado(si) {
            guardando = si;
            boton.prop("disabled", si).find("span").text(si ? "Guardando..." : "Guardar");
        }

        /** Llama a seguir si no hay cambios, o si la persona acepta perderlos. */
        function siSePuedeSalir(seguir) {
            if(!hayCambios()) return seguir();
            preguntarSiSePierde("Falta guardar", "Hay cambios sin guardar.", function() {
                guardado = true;
            }, seguir);
        }

        function abrir(titulo) {
            // Los temas pueden llegar cuando ya se fue a otra pantalla
            if(!$.contains(document, ventana[0])) return;
            limpiarErrores();
            ocupado(false);
            guardado = false;
            ventana.find(".block-title").text(titulo);
            alAbrir = escrito();
            ventana.modal("show");
        }

        function guardar(metodo, ruta, datos, mensaje) {
            ocupado(true);
            $.ajax({ url: RUTA + ruta, type: metodo, contentType: "application/json", dataType: "json", data: JSON.stringify(datos) })
                .done(function() {
                    ocupado(false);
                    guardado = true;
                    ventana.modal("hide");
                    avisar(mensaje, "success");
                    alGuardar();
                })
                .fail(function(respuesta) {
                    ocupado(false);
                    const error = respuesta.responseJSON && respuesta.responseJSON.error;
                    marcar(error && error.campo, mensajeDeError(respuesta, respuesta.status === 0 && metodo === "POST"
                        ? "Se cortó la conexión. Antes de guardar otra vez, revisa en la lista si ya aparece."
                        : "No se pudo guardar. Revisa tu conexión e intenta de nuevo."));
                });
        }

        ventana.on("hide.bs.modal", function(e) {
            // El calendario también avisa "hide" y llega hasta aquí
            if(e.target !== ventana[0]) return;
            if(!guardando && !hayCambios()) return;
            e.preventDefault();
            if(guardando) return;
            siSePuedeSalir(function() {
                ventana.modal("hide");
            });
        });

        return {
            abrir: abrir,
            marcar: marcar,
            hayCambios: hayCambios,
            siSePuedeSalir: siSePuedeSalir,
            campo: function(nombre) { return form.find("[name='" + nombre + "']"); },
            /** revisar() devuelve los errores por campo; enviar() se llama solo si no hay ninguno. */
            alEnviar: function(revisar, enviar) {
                form.on("submit", function(e) {
                    e.preventDefault();
                    if(guardando) return;
                    limpiarErrores();
                    const errores = revisar();
                    Object.keys(errores).forEach(function(campo) { marcar(campo, errores[campo]); });
                    if(Object.keys(errores).length === 0) enviar(guardar);
                });
            },
        };
    }

    // ---------- Tema

    const formDeTema = crearFormulario($("#modal-tema"), $("#form-tema"));
    let guardarTema = null;

    function abrirTema(titulo, tema, alEnviar) {
        formDeTema.campo("titulo").val(tema.titulo);
        formDeTema.campo("descripcion").val(tema.descripcion);
        formDeTema.campo("puntos").val(tema.creditos);
        guardarTema = alEnviar;
        formDeTema.abrir(titulo);
    }

    formDeTema.alEnviar(function() {
        const errores = {};
        const puntos = Number(formDeTema.campo("puntos").val());
        if(formDeTema.campo("titulo").val().trim() === "") errores.titulo = "Escribe un título.";
        if(!Number.isInteger(puntos) || puntos < 1) errores.puntos = "Escribe un número entero, de 1 en adelante.";
        return errores;
    }, function(guardar) {
        guardarTema(guardar, {
            titulo: formDeTema.campo("titulo").val(),
            descripcion: formDeTema.campo("descripcion").val(),
            puntos: Number(formDeTema.campo("puntos").val()),
        });
    });

    function nuevoTema(unidadId) {
        abrirTema("Nuevo tema", { titulo: "", descripcion: "", creditos: "" }, function(guardar, datos) {
            guardar("POST", "unidades/" + unidadId + "/temas", datos, "Tema agregado exitosamente");
        });
    }

    function editarTema(tema) {
        abrirTema("Editar tema", tema, function(guardar, datos) {
            guardar("PUT", "temas/" + tema.id, datos, "Tema editado exitosamente");
        });
    }

    // ---------- Tarea

    const formDeTarea = crearFormulario($("#modal-tarea"), $("#form-tarea"));
    // La tarea que se edita, como la mandó el servidor. En una nueva, solo trae la fecha de inicio propuesta
    let original = null;
    let guardarTarea = null;

    ["abre", "vence"].forEach(function(nombre) {
        // Sin forceParse: al cerrarse, el calendario pisaría una fecha pegada con el mouse
        formDeTarea.campo(nombre).datetimepicker({ format: "dd/mm/yyyy hh:ii", autoclose: true, forceParse: false });
    });

    function ponerFecha(nombre, iso) {
        // Sin "update", el calendario se abriría en la fecha de la vez anterior
        formDeTarea.campo(nombre).val(mostrarFecha(iso)).datetimepicker("update");
    }

    /** La ventana muestra minutos. Si no se tocó, vuelve la fecha exacta: así una tarea vencida se puede corregir. */
    function fechaElegida(nombre) {
        const texto = formDeTarea.campo(nombre).val().trim();
        return texto !== "" && texto === mostrarFecha(original[nombre]) ? original[nombre] : leerFecha(texto);
    }

    /** Pide los temas al abrir, para que los créditos que quedan sean los de ahora. */
    function conTemas(unidadId, usar) {
        $.ajax({ url: RUTA + "unidades/" + unidadId + "/temas", dataType: "json" })
            .done(usar)
            .fail(function(respuesta) {
                avisar(mensajeDeError(respuesta, "No se pudieron cargar los temas. Revisa tu conexión e intenta de nuevo."), "danger");
            });
    }

    function pintarTemas(temas, tema, valor) {
        const opciones = temas.map(function(uno) {
            // Lo que ya vale la tarea que se edita vuelve a estar disponible en su propio tema
            const quedan = redondear(uno.creditos - uno.creditos_usados + (uno === tema ? valor : 0));
            return $("<option></option>", {
                value: uno.id,
                text: uno.titulo + " (" + (quedan === 1 ? "queda 1 crédito" : "quedan " + quedan + " créditos") + ")",
            });
        });
        formDeTarea.campo("tema_id").empty()
            .append($("<option></option>", { value: "", text: "Seleccione un tema" }), opciones)
            .val(tema ? tema.id : temas.length === 1 ? temas[0].id : "");
    }

    function abrirTarea(titulo, tarea, alEnviar) {
        original = tarea;
        formDeTarea.campo("titulo").val(tarea.titulo);
        formDeTarea.campo("instrucciones").val(tarea.instrucciones);
        formDeTarea.campo("valor").val(tarea.valor);
        formDeTarea.campo("acepta_atrasos").prop("checked", tarea.acepta_atrasos);
        ponerFecha("abre", tarea.abre);
        ponerFecha("vence", tarea.vence);
        guardarTarea = alEnviar;
        avisarDeNotas();
        formDeTarea.abrir(titulo);
    }

    /** Decisión C: se puede cambiar el valor con notas puestas, avisando antes. */
    function avisarDeNotas() {
        const cuantas = original.calificadas || 0;
        const cambio = formDeTarea.campo("valor").val() !== String(original.valor);
        $("#form-tarea [data-ayuda=valor]").prop("hidden", cuantas === 0 || !cambio).text(cuantas === 1
            ? "1 alumno ya tiene nota y no cambia."
            : cuantas + " alumnos ya tienen nota y no cambia.");
    }
    formDeTarea.campo("valor").on("input", avisarDeNotas);

    formDeTarea.alEnviar(function() {
        const errores = {};
        const valor = Number(formDeTarea.campo("valor").val());
        if(formDeTarea.campo("titulo").val().trim() === "") errores.titulo = "Escribe un título.";
        if(!formDeTarea.campo("tema_id").val()) errores.tema_id = "Elige un tema.";
        if(!(valor > 0) || Math.abs(redondear(valor) - valor) > 0.000001) errores.valor = "Escribe un número mayor que 0, con 2 decimales como máximo.";
        ["abre", "vence"].forEach(function(nombre) {
            if(!fechaElegida(nombre)) errores[nombre] = "Escribe la fecha así: 31/12/2026 23:59";
        });
        return errores;
    }, function(guardar) {
        guardarTarea(guardar, {
            tema_id: Number(formDeTarea.campo("tema_id").val()),
            titulo: formDeTarea.campo("titulo").val(),
            instrucciones: formDeTarea.campo("instrucciones").val(),
            valor: Number(formDeTarea.campo("valor").val()),
            abre: fechaElegida("abre"),
            vence: fechaElegida("vence"),
            acepta_atrasos: formDeTarea.campo("acepta_atrasos").prop("checked"),
        });
    });

    function nuevaTarea(unidadId) {
        conTemas(unidadId, function(respuesta) {
            pintarTemas(respuesta.temas, null, 0);
            abrirTarea("Nueva tarea", { titulo: "", instrucciones: "", valor: "", acepta_atrasos: false, abre: respuesta.ahora, vence: null }, function(guardar, datos) {
                guardar("POST", "temas/" + datos.tema_id + "/tareas", datos, "Tarea agregada exitosamente");
            });
        });
    }

    function editarTarea(unidadId, tareaId) {
        conTemas(unidadId, function(respuesta) {
            let tema = null;
            let tarea = null;
            respuesta.temas.forEach(function(uno) {
                uno.tareas.forEach(function(una) {
                    if(una.id === tareaId) {
                        tema = uno;
                        tarea = una;
                    }
                });
            });
            if(!tarea) {
                avisar("No encontramos esa tarea entre tus cursos.", "danger");
                alGuardar();
                return;
            }
            pintarTemas(respuesta.temas, tema, tarea.valor);
            abrirTarea("Editar tarea", $.extend({ titulo: tarea.titulo, valor: tarea.valor }, tarea.edicion), function(guardar, datos) {
                guardar("PUT", "tareas/" + tareaId, datos, "Tarea editada exitosamente");
            });
        });
    }

    // ---------- Asignar

    const ventanaDeAsignar = $("#modal-asignar-tarea");
    let tareaPorAsignar = null;
    let seAsigno = false;

    function asignar(tareaId) {
        tareaPorAsignar = tareaId;
        seAsigno = false;
        $("#asignar-tarea-faltan, #asignar-tarea-asignados").prop("hidden", true);
        errorAlAsignar(null);
        ventanaDeAsignar.modal("show");
        cargarAlumnos();
    }

    function errorAlAsignar(mensaje) {
        ventanaDeAsignar.find("[data-error-general]").text(mensaje || "").prop("hidden", !mensaje);
    }

    function cargarAlumnos() {
        const tareaId = tareaPorAsignar;
        $("#asignar-tarea-aviso").text("Cargando alumnos...").prop("hidden", false);
        $.ajax({ url: RUTA + "tareas/" + tareaId + "/alumnos", dataType: "json" })
            .done(function(respuesta) {
                if(tareaId !== tareaPorAsignar) return;
                $("#asignar-tarea-aviso")
                    .text(respuesta.asignados.length === 0 ? "No hay alumnos inscritos en esta sección." : "Todos los alumnos de la sección ya la tienen.")
                    .prop("hidden", respuesta.faltan.length > 0);
                pintarAlumnos("#asignar-tarea-faltan", "Falta asignarla a " + respuesta.faltan.length, respuesta.faltan, true);
                pintarAlumnos("#asignar-tarea-asignados", "Ya la tienen " + respuesta.asignados.length, respuesta.asignados, false);
            })
            .fail(function(respuesta) {
                if(tareaId !== tareaPorAsignar) return;
                $("#asignar-tarea-aviso").prop("hidden", true);
                errorAlAsignar(mensajeDeError(respuesta, "No se pudo cargar la lista. Cierra la ventana e intenta de nuevo."));
            });
    }

    function pintarAlumnos(lugar, titulo, alumnos, conBoton) {
        $(lugar).prop("hidden", alumnos.length === 0).find("h4").text(titulo);
        $(lugar).find("button").prop("disabled", false);
        $(lugar).find("ul").empty().append(alumnos.map(function(alumno) {
            const fila = $("<li></li>", { "class": "list-group-item clearfix", text: alumno.nombre });
            if(!conBoton) return fila;
            return fila.append($("<button></button>", {
                type: "button",
                "class": "btn btn-xs btn-default pull-right",
                text: "Asignar",
                "aria-label": "Asignar a " + alumno.nombre,
            }).on("click", function() {
                enviarAsignacion("/" + alumno.id);
            }));
        }));
    }

    function enviarAsignacion(aQuien) {
        errorAlAsignar(null);
        const tareaId = tareaPorAsignar;
        const botones = $("#asignar-tarea-faltan button").prop("disabled", true);
        $.ajax({ url: RUTA + "tareas/" + tareaId + "/alumnos" + aQuien, type: "PUT", dataType: "json" })
            .done(function() {
                if(tareaId !== tareaPorAsignar) {
                    avisar("Tarea asignada.", "success");
                    alAsignarTarde(tareaId);
                    return;
                }
                seAsigno = true;
                cargarAlumnos();
            })
            .fail(function(respuesta) {
                const mensaje = mensajeDeError(respuesta, "No se pudo asignar. Revisa tu conexión e intenta de nuevo.");
                if(tareaId !== tareaPorAsignar) {
                    avisar(mensaje, "danger");
                    return;
                }
                botones.prop("disabled", false);
                errorAlAsignar(mensaje);
            });
    }

    $("#asignar-tarea-a-todos").on("click", function() {
        enviarAsignacion("");
    });

    ventanaDeAsignar.on("hidden.bs.modal", function() {
        tareaPorAsignar = null;
        if(seAsigno) alGuardar();
    });

    function hayCambios() {
        return formDeTema.hayCambios() || formDeTarea.hayCambios();
    }

    /** Solo puede haber una ventana abierta. */
    function siSePuedeSalir(seguir) {
        formDeTema.siSePuedeSalir(function() {
            formDeTarea.siSePuedeSalir(seguir);
        });
    }

    return { hayCambios: hayCambios, siSePuedeSalir: siSePuedeSalir, nuevoTema: nuevoTema, editarTema: editarTema, nuevaTarea: nuevaTarea, editarTarea: editarTarea, asignar: asignar };
}
