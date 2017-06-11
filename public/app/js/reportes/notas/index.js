$(document).ready(function(){
	TotalRegistrosEnTablaReporte = 0;
	generandoreporteconsulta = false;
	$('[data-toggle="tabs"] a, .js-tabs a').click(function(e){
	    e.preventDefault();
	    $(this).tab('show');

	    switch($(this).data('action')){
	    	case 'consolidados':
				$.getScript("app/js/reportes/notas/consolidado.js",function(){});
	    	break;
	    	case 'notas':
				$.getScript("app/js/reportes/notas/notas.js",function(){});
	    	break;
	    }
	});
})