$(function() {
    const dias = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
    const meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
    App.initHelpers(['datepicker']);
    $('[data-toggle="tabs"] a, .js-tabs a').click(function(e) {
        e.preventDefault();
        $(this).tab('show');
    });
    const asistencia = crearAsistenciaDelAlumno();
    // El grado y las faltas salen de la misma respuesta que las notas: así son siempre del mismo ciclo
    const notas = crearNotasDelAlumno(function(respuesta) {
        $('#informacion-alumno-grado').text(respuesta.grado + ", " + respuesta.ciclo);
        pintarFaltasDelAlumno(respuesta.faltas);
    });
    $('#ciclo_id').select2();
    notas.mostrar();
    asistencia.mostrar();

    $("#fecha_dashboard").on('change', function() {
        const partes = $(this).val().split("-");
        const dia = new Date(partes[2], partes[1] - 1, partes[0]);
        $('.fecha-consulta-reporte').text(" " + dias[dia.getDay()] + " " + dia.getDate() + " de " + meses[dia.getMonth()]);
        asistencia.mostrar($(this).val());
    });
    $('#ciclo_id, input[name="semestre"]').on('change', function() {
        notas.mostrar($('#ciclo_id').val(), $('input[name="semestre"]:checked').val());
    });
});
