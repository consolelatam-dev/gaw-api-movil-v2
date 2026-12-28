/**
 * La ventana que reemplaza a confirm(): muestra una pregunta y espera la respuesta.
 *
 * preguntar({ titulo, texto, boton, peligro }, alAceptar)
 *   texto      cada \n empieza un renglón
 *   boton      lo que hace, no "Aceptar": "Quitar", "Anular"
 *   botones    en lugar de boton, para elegir entre varios: [{ texto, valor }]. alAceptar recibe el valor del elegido
 *   peligro    true si no se puede deshacer o se pierde algo: el botón sale en rojo
 *   alAceptar  se llama una sola vez, y solo con un botón que confirma. Cancelar, Esc, la X, un clic afuera y Atrás valen como No
 *
 * confirm() detenía el código hasta que la persona contestaba; esta ventana no. Por eso lo que depende del sí va dentro
 * de alAceptar, y no en la línea de abajo.
 *
 * Hay una sola pregunta a la vez: si ya hay una abierta, la segunda no sale. preguntar.cerrar(seguir) contesta No a la que
 * esté abierta y después llama a seguir.
 */
var preguntar = (function() {
    let ventana = null;
    let pregunta = null; // La que está abierta. Hay una sola a la vez
    let lista = false;   // Si ya terminó de aparecer

    function crear() {
        ventana = $('<div class="modal fade" id="ventana-pregunta" tabindex="-1" role="alertdialog" aria-labelledby="ventana-pregunta-titulo" aria-describedby="ventana-pregunta-texto">'
            + '<div class="modal-dialog"><div class="modal-content">'
            + '<div class="block block-themed block-transparent remove-margin-b">'
            + '<div class="block-header">'
            + '<ul class="block-options"><li><button data-dismiss="modal" type="button" aria-label="Cerrar"><i class="si si-close"></i></button></li></ul>'
            + '<h3 class="block-title text-center" id="ventana-pregunta-titulo"></h3>'
            + '</div>'
            + '<div class="block-content"><p id="ventana-pregunta-texto" style="white-space: pre-line"></p></div>'
            + '</div>'
            + '<div class="modal-footer">'
            + '<button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cancelar</button>'
            + '</div>'
            + '</div></div></div>').appendTo("body");

        ventana.on("click", function(e) {
            // El segundo clic de un doble clic cae afuera mientras la ventana aparece: no es una respuesta
            if(e.target === this && !lista) e.stopImmediatePropagation();
        });
        ventana.on("click", "[data-confirmar]", function() {
            ventana.find("[data-confirmar]").prop("disabled", true);
            pregunta.acepto = true;
            pregunta.valor = $(this).data("valor");
            ventana.modal("hide");
        });
        ventana.on("shown.bs.modal", function() {
            lista = true;
            ventana.find("[data-confirmar]").prop("disabled", false);
            ventana.find(".modal-footer [data-dismiss]").focus();
        });
        ventana.on("hidden.bs.modal", terminar);
    }

    /** Se espera a que la ventana se vaya: así lo que sigue puede abrir otra. */
    function terminar() {
        const contestada = pregunta;
        pregunta = null;
        // Bootstrap no espera dos ventanas: al cerrar esta, la de abajo dejaba de deslizarse y de retener el cursor
        const abajo = $(".modal.in").last();
        if(abajo.length) {
            $("body").addClass("modal-open");
            abajo.data("bs.modal").enforceFocus();
        }
        $(contestada.cursor).focus();
        if(contestada.acepto) contestada.alAceptar(contestada.valor);
    }

    /** Nacen bloqueados: se habilitan cuando la ventana termina de aparecer. */
    function ponerBotones(botones, peligro) {
        ventana.find("[data-confirmar]").remove();
        ventana.find(".modal-footer").append(botones.map(function(boton) {
            return $('<button class="btn btn-sm" type="button" data-confirmar disabled></button>')
                .addClass(peligro ? "btn-danger" : "btn-info").text(boton.texto).data("valor", boton.valor);
        }));
    }

    function abrir(opciones, alAceptar) {
        if(pregunta) return;
        if(!ventana) crear();
        pregunta = { alAceptar: alAceptar, acepto: false, cursor: document.activeElement };
        lista = false;
        ventana.find(".block-header").toggleClass("bg-danger", !!opciones.peligro).toggleClass("bg-info", !opciones.peligro);
        ventana.find("#ventana-pregunta-titulo").text(opciones.titulo);
        ventana.find("#ventana-pregunta-texto").text(opciones.texto);
        ponerBotones(opciones.botones || [{ texto: opciones.boton }], opciones.peligro);
        ventana.modal("show");
        // Si hay otra ventana abierta (1050), el fondo oscuro tiene que taparla también a ella
        ventana.css("z-index", 1061).data("bs.modal").$backdrop.css("z-index", 1060);
    }

    abrir.cerrar = function(seguir) {
        if(!pregunta) return seguir();
        ventana.one("hidden.bs.modal", seguir).modal("hide");
    };

    return abrir;
})();
