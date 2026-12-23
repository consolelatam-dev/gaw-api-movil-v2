/** El motivo de un pedido rechazado, para mostrarlo. Lo comparten las pantallas de Tareas del docente y del alumno. */
function mensajeDeError(respuesta, siNoSeSabe) {
    if(respuesta.status === 401) return "Tu sesión terminó. Vuelve a entrar para seguir.";
    const error = respuesta.responseJSON && respuesta.responseJSON.error;
    return error && error.mensaje ? error.mensaje : siNoSeSabe;
}

/** Muestra el motivo en un cartel con el botón "Reintentar". */
function mostrarErrorConReintento(lugar, mensaje, reintentar) {
    $(lugar).find("span").text(mensaje);
    $(lugar).find("button").off("click").on("click", reintentar);
    $(lugar).prop("hidden", false);
}
