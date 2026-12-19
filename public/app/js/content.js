var sammy = $.sammy(function()
{
	this.element_selector = '#main-container';

	this.get('#/dashboard', function( context )
	{
		context.app.swap('');	
		context.$element().load('layouts/dashboard', function(){});
		$('#menu').find('.active').removeClass('active');
		$('#menu-dashboard').addClass('active');
	});	
	this.get('#/estudiantes',function(context){
		context.app.swap('');
		context.$element().load('layouts/estudiantes',function(){

			$('li.open').removeClass("open");
			$('a.active').removeClass("active");
			$('#side-li-usuarios').addClass("open");
			$('#side-li-usuarios-externos').addClass("open");
			$('#side-li-usuarios-externos-estudiantes').addClass("active");
		});
	})

	this.get('#/encargados',function(context){
		context.app.swap('');
		context.$element().load('layouts/encargados',function(){
			$('li.open').removeClass("open");
			$('a.active').removeClass("active");
			$('#side-li-usuarios').addClass("open");
			$('#side-li-usuarios-externos').addClass("open");
			$('#side-li-usuarios-externos-encargados').addClass("active");
		});
	})


	this.get('#/admin', function(context)
	{
		context.app.swap('');
		context.$element().load('layouts/admin',function(){});
		$('li.open').removeClass("open");
		$('a.active').removeClass("active");
		$('#side-li-usuarios').addClass("open");
		$('#side-li-usuarios-internos').addClass("open");
		$('#side-li-usuarios-internos-administradores').addClass("active");
	});

	this.get('#/secretarias',function(context){
		context.app.swap('');
		context.$element().load('layouts/secretarias',function(){
		$('li.open').removeClass("open");
		$('a.active').removeClass("active");
		$('#side-li-usuarios').addClass("open");
		$('#side-li-usuarios-internos').addClass("open");
		$('#side-li-usuarios-internos-secretarias').addClass("active");


		});
	});
	this.get('#/profesores',function(context){
		context.app.swap('');
		context.$element().load('layouts/profesores',function(){
		$('li.open').removeClass("open");
		$('a.active').removeClass("active");
		$('#side-li-usuarios').addClass("open");
		$('#side-li-usuarios-internos').addClass("open");
		$('#side-li-usuarios-internos-profesores').addClass("active");

		});		
	});



	this.get('#/inscripcion', function(context)
	{
		context.app.swap('');
		context.$element().load('layouts/inscripcion',function(){});
		$('#menu').find('.active').removeClass('active');
		$('#menu-inscripcion').addClass('active');
	});

	this.get('#/caja', function(context)
	{
		context.app.swap('');
		context.$element().load('layouts/caja',function(){});
		$('#menu').find('.active').removeClass('active');
		$('#menu-caja').addClass('active');
		
	});

	

	this.get('#/secciones',function(context){
		context.app.swap('');
		context.$element().load('layouts/secciones',function(){
			$('li.open').removeClass("open");
			$('a.active').removeClass("active");
			$('#side-li-catalogos').addClass("open");
			$('#side-li-catalogos-secciones').addClass("open");
			
		});
	});


	this.get('#/cargos',function(context){
		context.app.swap('');
		context.$element().load('layouts/cargos',function(){
			$('li.open').removeClass("open");
			$('a.active').removeClass("active");
			$('#side-li-catalogos').addClass("open");
			$('#side-li-catalogos-cargos').addClass("open");
		});
	});		

	this.get('#/grados',function(context){
		context.app.swap('');
		context.$element().load('layouts/grados',function(){
			$('li.open').removeClass("open");
			$('a.active').removeClass("active");
			$('#side-li-catalogos').addClass("open");
			$('#side-li-catalogos-grados').addClass("open");
		});
	});

	this.get('#/jornadas',function(context){
		context.app.swap('');
		context.$element().load('layouts/jornadas',function(){
			$('li.open').removeClass("open");
			$('a.active').removeClass("active");
			$('#side-li-catalogos').addClass("open");
			$('#side-li-catalogos-jornadas').addClass("open");
		});
	});

	this.get('#/cursos',function(context){
		context.app.swap('');
		context.$element().load('layouts/cursos',function(){
			$('li.open').removeClass("open");
			$('a.active').removeClass("active");
			$('#side-li-catalogos').addClass("open");
			$('#side-li-catalogos-cursos').addClass("open");
		});
	});

	this.get('#/municipios',function(context){
		context.app.swap('');
		context.$element().load('layouts/municipios',function(){
			$('li.open').removeClass("open");
			$('a.active').removeClass("active");
			$('#side-li-catalogos').addClass("open");
			$('#side-li-catalogos-municipios').addClass("open");
		});
	});

	this.get('#/ciclos',function(context){
		context.app.swap('');
		context.$element().load('layouts/ciclos',function(){
			$('li.open').removeClass("open");
			$('a.active').removeClass("active");
			$('#side-li-catalogos').addClass("open");
			$('#side-li-catalogos-ciclos').addClass("open");
		});
	});

	this.get('#/cajas',function(context){
		context.app.swap('');
		context.$element().load('layouts/cajas',function(){
			$('li.open').removeClass("open");
			$('a.active').removeClass("active");
			$('#side-li-catalogos').addClass("open");
			$('#side-li-catalogos-cajas').addClass("open");
		});
	});

	this.get('#/gradosxciclo',function(context){
		context.app.swap('');
		context.$element().load('layouts/gradosxciclo',function(){
		});
	});

	this.get('#/cargosxgrado',function(context){
		context.app.swap('');
		context.$element().load('layouts/cargosxgrado',function(){
		});
	});

	this.get('#/docentecursos',function(context){
		context.app.swap('');
		context.$element().load('layouts/docentecursos',function(){
		});
	});

	this.get('#/tipofaltas',function(context){
		context.app.swap('');
		context.$element().load('layouts/tipofaltas',function(){
		});
	})






	this.get('#/inscripcion', function(context)
	{
		context.app.swap('');
		context.$element().load('layouts/inscripcion',function(){});
		$('#menu').find('.active').removeClass('active');
		$('#menu-inscripcion').addClass('active');
	});

	this.get('#/disciplina', function(context)
	{
		context.app.swap('');
		context.$element().load('layouts/disciplina',function(){});
		$('#menu').find('.active').removeClass('active');
		$('#menu-disciplina').addClass('active');
	});


	this.get('#/caja', function(context)
	{
		context.app.swap('');
		context.$element().load('layouts/caja',function(){});
		$('#menu').find('.active').removeClass('active');
		$('#menu-caja').addClass('active');
	});

	this.get('#/solvencia',function(context){
		context.app.swap('');
		context.$element().load('layouts/solvencia',function(){});
		$('#menu').find('.active').removeClass('active');
		$('#menu-solvencia').addClass('active');	
	})


	this.get('#/frases',function(context){
		context.app.swap('');
		context.$element().load('layouts/frases',function(){});
		$('#menu').find('.active').removeClass('active');
		$('#menu-solvencia').addClass('active');	
	})

	this.get('#/gestiongrados',function(context){
		context.app.swap('');
		context.$element().load('layouts/gestiongrados',function(){});
	})

	this.get('#/solicitud_credencial',function(context){
		context.app.swap('');
		context.$element().load('layouts/solicitudescredencial',function(){});
	})

	this.get('#/e_learning',function(context){
		context.app.swap('');
		context.$element().load('layouts/e_learning/dashboard',function(){});
	});

	this.get('#/departamentos', function(context)
	{
		context.app.swap('');
		context.$element().load('layouts/departamentos',function(){});
		$('#menu').find('.active').removeClass('active');
		$('#menu-departamentos').addClass('active');
	});








	/*Reportes    */
	this.get('#/cobros', function(context)
	{
		context.app.swap('');
		context.$element().load('layouts/cobros',function(){});
	});

	this.get('#/asistencias', function(context)
	{
		context.app.swap('');
		context.$element().load('layouts/asistencias',function(){});
	});

	this.get('#/inscripciones',function(context){
		context.app.swap('');
		context.$element().load('layouts/inscripciones',function(){});
	})
	this.get('#/notas',function(context){
		context.app.swap('');
		context.$element().load('layouts/notas',function(){});
	})

	this.get('#/reporte_consolidado_pago',function(context){
		context.app.swap('');
		context.$element().load('layouts/reporteconsolidadopago',function(){});
	});

	this.get('#/cobrossms',function(context){
		context.app.swap('');
		context.$element().load('layouts/cobrossms',function(){});	
	})


	this.get('#/acceso_app',function(context){
		context.app.swap('');
		context.$element().load('acceso-app/pantalla',function(){});
	})


	this.get('#/avisos_pago',function(context){
		context.app.swap('');
		context.$element().load('avisos-pago/pantalla',function(){});
	})


	//Graficas

	this.get('#/graficacuadrodehonor',function(context){
		context.app.swap('');
		context.$element().load('layouts/cuadrodehonor',function(){}); 
	})



	
	

	this.notFound = function(context, url){
		sammy.run('#/dashboard');
	}
	
});

$(function() {
    sammy.run('#/dashboard');
});
