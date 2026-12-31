function globosDeChat(mensajes, quienEs) {
    const MESES = ["enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"];
    const piezas = [];
    let anterior = null;

    function diaLargo(dia) {
        const partes = dia.split("/");
        return parseInt(partes[0], 10) + " de " + MESES[partes[1] - 1] + " de " + partes[2];
    }

    mensajes.forEach(function(mensaje) {
        const autor = quienEs(mensaje);
        const [dia, hora] = mensaje.fecha.split(" ");
        const cambiaDia = !anterior || anterior.dia !== dia;
        if(cambiaDia) piezas.push($("<div>", { "class": "app-chat-dia" }).append($("<span>", { text: diaLargo(dia) }))[0]);

        const globo = $("<div>", { "class": "app-mensaje app-mensaje-" + autor.lado }).data("id", mensaje.id);
        if(cambiaDia || anterior.lado !== autor.lado) {
            globo.addClass("app-mensaje-primero");
            if(autor.nombre) globo.append($("<div>", { "class": "app-mensaje-quien", text: autor.nombre }));
        }
        piezas.push(globo.append(
            $("<span>", { "class": "app-mensaje-texto", text: mensaje.texto }),
            $("<span>", { "class": "app-mensaje-hora", text: hora })
        )[0]);
        anterior = { dia: dia, lado: autor.lado };
    });

    return piezas;
}
