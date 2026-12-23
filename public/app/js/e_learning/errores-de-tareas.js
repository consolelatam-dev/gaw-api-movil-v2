/** El motivo de un pedido rechazado, para mostrarlo. Lo comparten las pantallas y ventanas de Tareas del docente. */
function mensajeDeError(respuesta, siNoSeSabe) {
    if(respuesta.status === 401) return "Tu sesión terminó. Vuelve a entrar para seguir.";
    const error = respuesta.responseJSON && respuesta.responseJSON.error;
    return error && error.mensaje ? error.mensaje : siNoSeSabe;
}
