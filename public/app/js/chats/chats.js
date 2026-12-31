$(function() {
    const DOS_COLUMNAS = window.matchMedia("(min-width: 992px)");
    const lista = crearListaDeChats({ alAbrir: abrirConversacion });
    const conversacion = crearConversacionDeChat({ alLeer: lista.anotarLeida, alEnviar: lista.anotarUltimo });
    const contactos = crearContactosDeChat({ alAbrir: abrirConversacion });

    function mostrarAlLado(vista) {
        $("#chats-vista-lista, #chats-vista-contactos").prop("hidden", true);
        $(vista).prop("hidden", false);
    }

    function mostrarConversacion(hay) {
        $("#chats").toggleClass("app-chats-con-una", hay);
        $("#chats-vista-conversacion").prop("hidden", !hay);
        $("#chats-vacia").prop("hidden", hay);
    }

    function abrirConversacion(chat) {
        if(conversacion.esta(chat.id)) {
            volverALaLista();
            return;
        }
        conversacion.siSePuedeSalir(function() {
            volverALaLista();
            mostrarConversacion(true);
            conversacion.abrir(chat);
            lista.elegir(chat.id);
            if(DOS_COLUMNAS.matches) $("#conversacion-texto").focus();
        });
    }

    function volverALaLista() {
        contactos.cerrar();
        mostrarAlLado("#chats-vista-lista");
    }

    $("#chats-nuevo").on("click", function() {
        mostrarAlLado("#chats-vista-contactos");
        contactos.abrir();
    });
    $("#contactos-volver").on("click", volverALaLista);
    $("#conversacion-volver").on("click", function() {
        conversacion.siSePuedeSalir(function() {
            conversacion.cerrar();
            mostrarConversacion(false);
            volverALaLista();
            lista.elegir(null);
            lista.actualizar();
        });
    });

    cuidarLoEscrito(conversacion.hayEscrito, conversacion.siSePuedeSalir, "#/chats");
    vigiaDeChats.ponerOyente({
        alCambiarConexion: conversacion.alCambiarConexion,
        alNovedad: function(chats, todo) {
            conversacion.alNovedad(chats, todo);
            lista.actualizar();
        },
    });
    lista.actualizar();
});
