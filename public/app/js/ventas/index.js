$(document).ready(function(){
    App.initHelpers(['datepicker']);
	$('#fecha_fin').on('change',function() {
		ValidarFechas();
	})



	function ValidarFechas()
	{
		var fechainicio = $('#fecha_inicio').val();
		var fechafin = $('#fecha_fin').val();
		if(fechainicio != "" && fechainicio != null && fechainicio != undefined)
		{
			if(IntervaloFechaValido(fechainicio,fechafin))
			{
				$('#BotonConsultarReporte').removeClass('disabled');
			}
			else
			{
				$.notify({icon: "fa fa-times" , message: "Por favor seleccione un intervalo logico"},{type: "danger", z_index: 10000, delay: 5000});				
			}
		}
		else
		{
			$.notify({icon: "fa fa-times" , message: "Por favor seleccione la fecha inicio"},{type: "danger", z_index: 10000, delay: 5000});
		}


	}

	function IntervaloFechaValido(fechi,fechf){
	      var f1=new Date();
	      var f2= new Date();

	      var fechainicio = fechi.split("-");
	      var fechafin    = fechf.split("-");
	      f1.setFullYear(fechainicio[2],fechainicio[1]-1,fechainicio[0]);
	      f2.setFullYear(fechafin[2],fechafin[1]-1,fechafin[0]);
	
	      if (f2 >= f1)
	        return true;
	      else
	        return false;
	}


});