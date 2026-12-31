function crearConversacionDeChat({ alLeer, alEnviar }) {
    const CON_SOCKET = 120000;
    const SIN_SOCKET = 30000;
    const CERCA_DEL_FINAL = 40;
    const ALTO_MAXIMO = 130;
    const cajon = $("#conversacion-caja");
    const cuadro = $("#conversacion-texto");
    const nuevos = $("#conversacion-nuevos");
    const MAXIMO = cuadro.data("maximo");
    let abierta = null;

    function abrir(chat) {
        cerrar();
        const esta = {
            id: chat.id, ruta: "ws/web/chats/" + chat.id + "/", mensajes: [], hayMas: false, soloLectura: false,
            cargada: false, recibidoHasta: 0, leidoHasta: 0, marcando: false, pidiendo: false, otraVez: false, reloj: null, preguntoEn: 0,
        };
        esta.envios = crearEnviosDeChat(esta.ruta + "mensajes", {
            alCambiar: function() { if(esta === abierta) dibujarEnvios(); },
            alGuardar: function(mensaje) {
                alEnviar(chat.id, mensaje);
                if(esta !== abierta) return;
                sumar([mensaje]);
                irAlFinal();
            },
            alCerrarse: function() { if(esta === abierta) ponerSoloLectura(true); },
        });
        abierta = esta;
        $("#conversacion-con").text(chat.con);
        $("#conversacion-iniciales").text(inicialesDeChat(chat.con));
        $("#conversacion-curso").text(chat.curso + (chat.grado ? ", " + chat.grado : ""));
        pedirNuevos();
    }

    function cerrar() {
        if(abierta) clearTimeout(abierta.reloj);
        abierta = null;
        $("#conversacion-con, #conversacion-curso, #conversacion-estado, #conversacion-falla").text("");
        $("#conversacion-mensajes, #conversacion-envios").empty();
        $("#conversacion-anteriores, #conversacion-error").prop("hidden", true);
        nuevos.prop("hidden", true);
        cuadro.val("");
        ponerSoloLectura(false);
        revisarTexto();
    }

    /** No avanzar recibidoHasta al enviar: se saltaría un mensaje ajeno que llegó justo antes. */
    function pedirNuevos() {
        const esta = abierta;
        if(!esta) return;
        if(esta.pidiendo) {
            esta.otraVez = true;
            return;
        }
        esta.pidiendo = true;
        esta.preguntoEn = Date.now();
        clearTimeout(esta.reloj);
        $("#conversacion-error").prop("hidden", true);
        if(!esta.cargada) $("#conversacion-estado").text("Cargando...");
        const desde = esta.recibidoHasta;
        $.getJSON(esta.ruta + "mensajes", desde ? { despues_de: desde } : {}).done(function(pagina) {
            if(esta !== abierta) return;
            recibir(pagina, desde);
        }).fail(function(respuesta) {
            if(esta !== abierta) return;
            $("#conversacion-estado").text("");
            mostrarErrorConReintento("#conversacion-error", mensajeDeError(respuesta, esta.cargada
                ? "Puede haber mensajes más nuevos: no pudimos conectar."
                : "No pudimos conectar. Revisa tu conexión e intenta de nuevo."), pedirNuevos);
        }).always(function() {
            esta.pidiendo = false;
            if(esta !== abierta) return;
            if(esta.otraVez) {
                esta.otraVez = false;
                pedirNuevos();
            } else {
                programar();
            }
        });
    }

    function recibir(pagina, desde) {
        const estabaAbajo = !abierta.cargada || estaAbajo();
        const teniaHasta = abierta.recibidoHasta;
        if(!desde) abierta.hayMas = pagina.hay_mas;
        else if(pagina.hay_mas) abierta.otraVez = true;
        abierta.cargada = true;
        ponerSoloLectura(pagina.solo_lectura);
        if(pagina.mensajes.length > 0) abierta.recibidoHasta = pagina.mensajes[pagina.mensajes.length - 1].id;
        sumar(pagina.mensajes);
        const llegoAlgo = pagina.mensajes.some(function(mensaje) { return !mensaje.mio && mensaje.id > teniaHasta; });
        if(estabaAbajo) irAlFinal();
        else if(llegoAlgo) nuevos.prop("hidden", false);
        marcarLeido();
    }

    /** Cuenta desde la última pregunta: cada intento de conexión llama aquí y, si empezara de cero, sin socket no llegaría nada. */
    function programar() {
        if(!abierta) return;
        clearTimeout(abierta.reloj);
        if(!vigiaDeChats.activo()) return;
        const cadaCuanto = vigiaDeChats.conectado() ? CON_SOCKET : SIN_SOCKET;
        abierta.reloj = setTimeout(function() {
            if(vigiaDeChats.activo() && estaALaVista()) pedirNuevos();
        }, Math.max(0, abierta.preguntoEn + cadaCuanto - Date.now()));
    }

    function estaALaVista() {
        return document.contains(cajon[0]) && cajon.is(":visible");
    }

    function sumar(mensajes) {
        const tengo = abierta.mensajes.map(function(mensaje) { return mensaje.id; });
        const faltan = mensajes.filter(function(mensaje) { return !tengo.includes(mensaje.id); });
        if(faltan.length > 0) {
            abierta.mensajes = abierta.mensajes.concat(faltan.map(function(mensaje) {
                return { id: mensaje.id, texto: mensaje.texto, mio: mensaje.mio, fecha: fechaDeChat(mensaje.fecha) };
            })).sort(function(uno, otro) { return uno.id - otro.id; });
            const arriba = cajon.scrollTop();
            $("#conversacion-mensajes").empty().append(globosDeChat(abierta.mensajes, function(mensaje) {
                return { lado: mensaje.mio ? "mio" : "otro" };
            }));
            cajon.scrollTop(arriba);
        }
        $("#conversacion-anteriores").prop("hidden", !abierta.hayMas);
        $("#conversacion-estado").text(abierta.mensajes.length === 0 ? "Todavía no hay mensajes." : "");
    }

    function verAnteriores() {
        const esta = abierta;
        const boton = $("#conversacion-anteriores").prop("disabled", true);
        $.getJSON(esta.ruta + "mensajes", { antes_de: esta.mensajes[0].id }).done(function(pagina) {
            if(esta !== abierta) return;
            const hastaAbajo = cajon[0].scrollHeight - cajon.scrollTop();
            esta.hayMas = pagina.hay_mas;
            sumar(pagina.mensajes);
            cajon.scrollTop(cajon[0].scrollHeight - hastaAbajo);
        }).fail(function(respuesta) {
            if(esta !== abierta) return;
            mostrarErrorConReintento("#conversacion-error", mensajeDeError(respuesta, "No se pudieron cargar los anteriores."), function() {
                $("#conversacion-error").prop("hidden", true);
                verAnteriores();
            });
        }).always(function() {
            boton.prop("disabled", false);
        });
    }

    function estaAbajo() {
        return cajon[0].scrollHeight - cajon.scrollTop() - cajon[0].clientHeight < CERCA_DEL_FINAL;
    }

    function irAlFinal() {
        cajon.scrollTop(cajon[0].scrollHeight);
        nuevos.prop("hidden", true);
    }

    function marcarLeido() {
        const esta = abierta;
        if(!esta || esta.marcando || esta.recibidoHasta <= esta.leidoHasta) return;
        if(!vigiaDeChats.activo() || !estaALaVista() || !estaAbajo()) return;
        const hasta = esta.recibidoHasta;
        esta.marcando = true;
        $.ajax({ url: esta.ruta + "leido", type: "PUT", contentType: "application/json", data: JSON.stringify({ hasta: hasta }) }).done(function() {
            esta.leidoHasta = hasta;
            alLeer(esta.id, hasta);
            vigiaDeChats.actualizar();
        }).always(function(respuesta, estado) {
            esta.marcando = false;
            if(esta === abierta && estado !== "error") marcarLeido();
        });
    }

    function dibujarEnvios() {
        const envios = abierta.envios.lista();
        const lugar = $("#conversacion-envios").empty();
        lugar.append(envios.map(function(envio) {
            const fallo = envio.estado === "fallo";
            const globo = $("<div>", { "class": "app-mensaje app-mensaje-pendiente" }).append(
                $("<div>", { "class": "app-mensaje-texto", text: envio.texto }),
                $("<small>", { "class": fallo ? "text-danger" : "text-muted", text: fallo ? envio.error : "Enviando..." })
            );
            if(fallo) {
                globo.append(" ", $("<button>", { type: "button", "class": "btn btn-xs btn-default", text: "Descartar" }).on("click", function() {
                    abierta.envios.descartar(envio);
                    cuadro.focus();
                }));
            }
            return globo[0];
        }));
        if(envios.some(function(envio) { return envio.estado === "fallo"; })) {
            lugar.append($("<button>", { type: "button", "class": "btn btn-sm btn-warning push-5-t app-chat-reintentar", text: "Reintentar" }).on("click", function() {
                abierta.envios.reintentar();
                cuadro.focus();
            }));
        }
        if(envios.length > 0) irAlFinal();
    }

    function ponerSoloLectura(cerrada) {
        if(abierta) abierta.soloLectura = cerrada;
        const hayTexto = cuadro.val().trim() !== "";
        $("#conversacion-solo-lectura").prop("hidden", !cerrada);
        $("#conversacion-escribir").prop("hidden", cerrada && !hayTexto);
        $("#conversacion-enviar").prop("hidden", cerrada);
        cuadro.prop("readonly", cerrada);
    }

    function ajustarAlto() {
        const seguirAbajo = estaAbajo();
        cuadro.css("height", "");
        if(cuadro.val() !== "") cuadro.css("height", Math.min(cuadro[0].scrollHeight, ALTO_MAXIMO));
        if(seguirAbajo) irAlFinal();
    }

    function revisarTexto() {
        const texto = cuadro.val().trim();
        const largo = Array.from(texto).length;
        const falla = /[\u{10000}-\u{10FFFF}]/u.test(texto)
            ? "Quita los emojis: el sistema del colegio no los acepta."
            : largo > MAXIMO ? "Son " + largo + " letras y el máximo es " + MAXIMO + "." : "";
        $("#conversacion-falla").text(falla);
        ajustarAlto();
        $("#conversacion-enviar").prop("disabled", texto === "" || falla !== "");
        return texto !== "" && falla === "" ? texto : null;
    }

    function enviar() {
        const texto = revisarTexto();
        if(!abierta || abierta.soloLectura || texto === null) return;
        cuadro.val("").focus();
        revisarTexto();
        abierta.envios.agregar(texto);
    }

    function hayEscrito() {
        return abierta !== null && (cuadro.val().trim() !== "" || abierta.envios.lista().length > 0);
    }

    function siSePuedeSalir(seguir) {
        if(!hayEscrito()) {
            seguir();
            return;
        }
        preguntarSiSePierde("Mensajes sin enviar", "Hay mensajes que todavía no se enviaron.", cerrar, seguir);
    }

    cuadro.on("input", revisarTexto).on("keydown", function(e) {
        if(e.key !== "Enter" || e.shiftKey || e.originalEvent.isComposing) return;
        e.preventDefault();
        enviar();
    });
    $("#conversacion-enviar").on("click", enviar);
    $("#conversacion-anteriores").on("click", verAnteriores);
    nuevos.on("click", function() {
        irAlFinal();
        marcarLeido();
    });
    cajon.on("scroll", function() {
        if(!abierta || !estaAbajo()) return;
        nuevos.prop("hidden", true);
        marcarLeido();
    });

    return {
        abrir: abrir,
        cerrar: cerrar,
        esta: function(id) { return abierta !== null && abierta.id === id; },
        hayEscrito: hayEscrito,
        siSePuedeSalir: siSePuedeSalir,
        alCambiarConexion: programar,
        alNovedad: function(chats, todo) {
            if(abierta && estaALaVista() && (todo || chats.includes(abierta.id))) pedirNuevos();
        },
    };
}
