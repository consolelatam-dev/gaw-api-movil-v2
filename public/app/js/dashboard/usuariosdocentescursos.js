$(document).ready(function() {
    var dias = new Array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado");
    var meses = new Array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
    App.initHelpers(['datepicker']);
    dashboard(null);
    $("#fecha_dashboard").on('change', function(e) {
        e.preventDefault();
        var new_date = new Date();
        var fechaformat = $(this).val().split("-");
        new_date.setFullYear(fechaformat[2], fechaformat[1] - 1, fechaformat[0]);
        var fecha = " " + dias[new_date.getDay()] + " " + new_date.getDate() + " de " + meses[new_date.getMonth()];
        $('.fecha-consulta-reporte').text(fecha);
        dashboard($(this).val());
    });

    function dashboard(fecha) {
        genericAjax("GET", "ws/web/dashboard", {
            fecha: fecha
        }, function(result) {
            if (result.result) {
                //jQuery.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $('#grados_asignados').text("");
                $('#cursos_asignados').text("");
                $('#estudiantes_asignados').text("");
                $('#faltas_creadas').text("");
                var datos = result.records;
                $('#grados_asignados').text(datos.total_grados);
                $('#cursos_asignados').text(datos.total_cursos);
                $('#estudiantes_asignados').text(datos.total_estudiantes);
                $('#faltas_creadas').text(datos.total_faltas);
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
    window.setInterval(function() {
        $.getJSON('ws/web/mostrarfrasesaleatorios', {
            cantidaddatos: '1'
        }, function(result) {
            if (result.result) {
                var dato = result.records[0];
                $('#frase-texto').text(dato.frase);
                $('#frase-autor').text(dato.autor);
            }
        });
    }, 10000);
})