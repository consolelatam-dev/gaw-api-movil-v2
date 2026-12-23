/** La pestaña Faltas del Inicio del alumno (W-16). Llegan junto con las notas, para que sean del mismo ciclo. */
function pintarFaltasDelAlumno(faltas) {
    const hay = faltas.length > 0;
    $("#mis-faltas-mensaje").text(hay ? "" : "No tienes faltas en este ciclo.").prop("hidden", hay);
    $("#Table-faltas-alumnos tbody").empty().append(faltas.map(function(falta, i) {
        const celdas = [i + 1, falta.descripcion, falta.estado, falta.resolucion, falta.registro, falta.resolvio];
        // Con text() lo que alguien escribió en la falta se lee; con html() el navegador lo ejecutaría
        return $("<tr></tr>").append(celdas.map(function(valor) {
            return $("<td></td>", { style: "white-space: normal;", text: valor || "N/T" });
        }));
    }));
    $("#mis-faltas-tabla").prop("hidden", !hay);
}
