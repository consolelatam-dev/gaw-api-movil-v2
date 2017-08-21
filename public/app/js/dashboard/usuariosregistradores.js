$(document).ready(function(){



    var dias = new Array ("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
    var meses = new Array ("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
	
    App.initHelpers(['datepicker']);
	dashboard(null);

	$("#fecha_dashboard").on('change', function( e ){
		e.preventDefault();
        var new_date = new Date();
        var fechaformat = $(this).val().split("-");
        new_date.setFullYear(fechaformat[2],fechaformat[1]-1,fechaformat[0]);
        var fecha = " "+dias[new_date.getDay()] +" "+new_date.getDate() +" de "+meses[new_date.getMonth()];
        $('.fecha-consulta-reporte').text(fecha);
		
        dashboard($(this).val());
	});

	function dashboard(fecha)
	{
		genericAjax("GET", "ws/web/dashboard", {fecha: fecha}, function(result){
            if(result.result)
            {
                //jQuery.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#cobros").text(result.records.cobros);
                $("#total_cobros").text(result.records.total_cobros);
                $("#asistencias").text(result.records.asistencias);
                $("#cajeros_alta").text(result.records.cajeros_alta);
                $("#cajeros_activos").text(result.records.cajeros_activos);
                $("#cajeros_hibernando").text(result.records.cajeros_hibernando);
                $("#cajeros_baja").text(result.records.cajeros_baja);
                $("#estudiantes_activos").text(result.records.estudiantes_activos);
                $("#estudiantes_baja").text(result.records.estudiantes_baja);
                $("#estudiantes_expulsados").text(result.records.estudiantes_expulsados);
                 
            }
            else
            {
                jQuery.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
	}

    //var grafica = $('#graficaventassemana');
    var graficalineassemana  = $('#graficaventassemana')[0].getContext('2d');
    var graficapieanuales = $('#graficaventasanuales')[0].getContext('2d');        

    // Set Chart and Chart Data variables
    var grafica;
    var graficalineal;

    // Set global chart options
    var opcionesglobales = {
        scaleFontFamily: "'Open Sans', 'Helvetica Neue', Helvetica, Arial, sans-serif",
        scaleFontColor: '#999',
        scaleFontStyle: '600',
        tooltipTitleFontFamily: "'Open Sans', 'Helvetica Neue', Helvetica, Arial, sans-serif",
        tooltipCornerRadius: 3,
        maintainAspectRatio: false,
        responsive: true
    };

    // Lines/Bar/Radar Chart Data
    var graficalineal = {
        labels: ['Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab', 'Dom'],
        datasets: [
            {
                label: 'Last Week',
                fillColor: '#44b4a6',
                strokeColor: 'rgba(220,220,220,1)',
                pointColor: 'rgba(220,220,220,1)',
                pointStrokeColor: '#fff',
                pointHighlightFill: '#fff',
                pointHighlightStroke: 'rgba(220,220,220,1)',
                data: [30, 32, 40, 45, 43, 38, 100]
            },
        ]
    };
    var graficapie = [
         {
            value: 56,
            color: 'rgba(171, 227, 125, 1)',
            highlight: 'rgba(171, 227, 125, .75)',
            label: 'Enero'
        },
        {
            value: 22,
            color: 'rgba(250, 219, 125, 1)',
            highlight: 'rgba(250, 219, 125, .75)',
            label: 'Febrero'
        },
        {
            value: 2,
            color: 'rgba(250, 212, 125, 1)',
            highlight: 'rgba(250, 114, 125, .75)',
            label: 'Febrero'
        }
    ]



    // Init Charts
    grafica = new Chart(graficalineassemana).Line(graficalineal, opcionesglobales);
    dounut = new Chart(graficapieanuales).Pie(graficapie,opcionesglobales);

});