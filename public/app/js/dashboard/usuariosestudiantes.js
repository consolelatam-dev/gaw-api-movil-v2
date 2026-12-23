$(function() {
    var dias = new Array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado");
    var meses = new Array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
    App.initHelpers(['datepicker']);
    $('[data-toggle="tabs"] a, .js-tabs a').click(function(e) {
        e.preventDefault();
        $(this).tab('show');
    });
    // Hasta que el alumno elija un ciclo, el panel muestra el de este año, y las notas, el que decide el servidor
    let cicloElegido = null;
    let gradoDeLasNotas = "";
    const notas = crearNotasDelAlumno(function(respuesta) {
        gradoDeLasNotas = respuesta.grado;
        if($('#informacion-alumno-grado').text().trim() === "") $('#informacion-alumno-grado').text(gradoDeLasNotas);
    });
    $('#ciclo_id').select2();
    notas.mostrar();
    dashboard();
    $("#fecha_dashboard").on('change', function(e) {
        e.preventDefault();
        var new_date = new Date();
        var fechaformat = $(this).val().split("-");
        new_date.setFullYear(fechaformat[2], fechaformat[1] - 1, fechaformat[0]);
        var fecha = " " + dias[new_date.getDay()] + " " + new_date.getDate() + " de " + meses[new_date.getMonth()];
        $('.fecha-consulta-reporte').text(fecha);
        dashboard();
    });
    $('#ciclo_id').on('change', function() {
        cicloElegido = $(this).val();
        mostrarNotas();
        dashboard();
    })
    $('input[name="semestre"]').on('change', mostrarNotas);

    function mostrarNotas() {
        notas.mostrar($('#ciclo_id').val(), $('input[name="semestre"]:checked').val());
    }

    function dashboard() {
        var fecha = $("#fecha_dashboard").val();
        genericAjax("GET", "ws/web/dashboard", {
            ciclo: cicloElegido,
            fecha: fecha
        }, function(result) {
            if (result.result) {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $('#informacion-alumno-grado').html("");
                $('#informacion-alumno-carnet').html("");
                $('#contenido-asistencias').hide();
                $('#asistencias-asistio').hide();
                $('#asistencias-salio').hide();
                $('#hora-asistio').text("");
                $('#hora-salio').text("");
                
                $('#Table-faltas-alumnos tbody').html("");
                $('#informacion-alumno-grado').text(result.records.grado || gradoDeLasNotas);
                // Sin inscripción en este ciclo no llega nada más
                if (!result.records.asistencias) return;
                $('#informacion-alumno-carnet').html(result.records.carnet);
                if (result.records.asistencias.length > 0) {
                    $.each(result.records.asistencias, function(index, value) {
                        switch (value.estado) {
                            case 1:
                                $('#hora-asistio').text(value.fechahora);
                                $('#asistencias-asistio').show();
                                break;
                            case 2:
                                $('#hora-salio').text(value.fechahora);
                                $('#asistenicas-salio').show();
                                break;
                        }
                    })
                    $('#contenido-asistencias').show();
                }
                if (result.records.faltas.length > 0) {
                    agregarInformacionFaltas(result.records);
                } else {}
            } else {
                jQuery.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
    }

    function agregarInformacionFaltas(datos) {
        var faltas = '';
        var cont = 0;
        $.each(datos.faltas, function(index, value) {
            faltas += '<tr>';
            faltas += '<td>' + (++cont) + '</td>';
            faltas += '<td>' + (value.descripcion) + '</td>';
            faltas += '<td>' + (value.resolucion) + '</td>';
            faltas += '<td>' + (value.registro) + '</td>';
            faltas += '<td>' + (value.resolvio) + '</td>';
            faltas += '</tr>';
        });
        $('#Table-faltas-alumnos tbody').html(faltas);
    }
});