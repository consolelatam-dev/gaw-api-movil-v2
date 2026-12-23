/** Muestra el motivo en un cartel con el botón "Reintentar". */
function mostrarErrorConReintento(lugar, mensaje, reintentar) {
    $(lugar).find("span").text(mensaje);
    $(lugar).find("button").off("click").on("click", reintentar);
    $(lugar).prop("hidden", false);
}
