function avisarEnDisciplina(mensaje, salioBien) {
    $.notify({icon: salioBien ? "fa fa-check" : "fa fa-times", message: mensaje}, {type: salioBien ? "success" : "danger", z_index: 10000, delay: 5000});
}

$(document).ready(function(){
	
    App.initHelpers('magnific-popup');
	$('.js-wizard-simple').bootstrapWizard({
            'tabClass': '',
            'firstSelector': '.wizard-first',
            'previousSelector': '.wizard-prev',
            'nextSelector': '.wizard-next',
            'lastSelector': '.wizard-last',
            'onTabShow': function($tab, $navigation, $index) {
				var $total      = $navigation.find('li').length;
				var $current    = $index + 1;
				var $percent    = ($current/$total) * 100;
	            var $wizard     = $navigation.parents('.block');
	            var $progress   = $wizard.find('.wizard-progress > .progress-bar');
	            var $btnPrev    = $wizard.find('.wizard-prev');
	            var $btnNext    = $wizard.find('.wizard-next');
	            var $btnFinish  = $wizard.find('.wizard-finish');

				if ($progress) {
	                    $progress.css({ width: $percent + '%' });
	            }

				if($current >= $total){
		                    $btnNext.hide();
		                    $btnFinish.show();
				} else {
		                    $btnNext.show();
		                    $btnFinish.hide();
		             
				}
            }
    });

	$.getJSON("crud/ciclos",function(result){
        $('#id_ciclo').html("");
        if(result.result)
        {
            var optciclo = '<option></option>';
            result.records.forEach(function(valor){
                 optciclo += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
            });
            $('#id_ciclo').html(optciclo);
        }
    },$('#id_ciclo').select2());

    $('#id_ciclo').on('change',function(){
        $.post("ws/web/cambiarciclosesiondisciplina/"+$(this).val(), null, null, "json").done(function(result){
            avisarEnDisciplina(result.message, result.result);
            if(result.result) window.location.reload();
        }).fail(function(respuesta){
            avisarEnDisciplina(mensajeDeError(respuesta, "No se pudo cambiar el ciclo. Revisa tu conexión e intenta de nuevo."), false);
        });
    });

    /* Qué se está viendo. Se guarda solo cuál falta es, no sus datos: al recargar la página se piden otra vez */

    var PARTES = '#content-index,#content-asignarfalta,#content-boletadedisciplina';

    function mostrarParte(parte, idfalta){
        $(PARTES).hide();
        $(parte).show();
        sessionStorage.setItem("faltaabierta", idfalta || "");
    }

    /* Listas */

    // En un teléfono quedan el alumno, la infracción y el botón: las demás columnas llevan hidden-xs, también en la vista
    var COLUMNAS = {
        rownum: { data: 'rownum', name: 'rownum', class: "text-center hidden-xs"},
        estudiante: { data: 'estudiante', name: 'estudiante', class: "font-w600" },
        registro: { data: 'registro', name: 'registro', class: "hidden-xs" },
        descripcion: { data: 'descripcion', name: 'descripcion' },
        resolucion: { data: 'resolucion', name: 'resolucion', class: "hidden-xs"},
        resolvio: { data: 'resolvio', name: 'resolvio', class: "hidden-xs"},
        fechahora: { data: 'fechahora', name: 'fechahora', class: "hidden-xs" },
        action: { data: 'action', name: 'action', class: "text-center", orderable: false, searchable: false }
    };
    var LISTAS = {
        sancionespendientes: { estado: 1, columnas: ['rownum','estudiante','registro','descripcion','fechahora','action'] },
        sancionesresueltas: { estado: 2, columnas: ['rownum','estudiante','registro','descripcion','resolucion','resolvio','fechahora','action'] },
        sancionesanuladas: { estado: 3, columnas: ['rownum','estudiante','registro','descripcion','resolucion','resolvio','fechahora','action'] }
    };

    function cargarLista(nombre){
        var lista = LISTAS[nombre];
        // Estas cuatro variables las lee base_tables_datatables.js
        designtable = '#'+nombre+'-table';
        ordering = false;
        columns = lista.columnas.map(function(columna){ return COLUMNAS[columna]; });
        var tabla = designtable;
        ajax = function(datos, mostrar){
            $.getJSON("paginate/getfaltas?estado="+lista.estado, datos).done(mostrar).fail(function(respuesta){
                mostrar({draw: datos.draw, recordsTotal: 0, recordsFiltered: 0, data: []});
                // Sin esto diría "Ningún dato disponible", como si no hubiera faltas
                $(tabla+' tbody td').text(mensajeDeError(respuesta, "No se pudo cargar la lista. Revisa tu conexión y vuelve a tocar la pestaña."));
            });
        };
        $.getScript("assets/js/pages/base_tables_datatables.js");
    }

    function verListas(){
        mostrarParte('#content-index');
        cargarLista($('#tab li.active a').data('action'));
    }

    $('#tab a').on('click', function(e){
        e.preventDefault();
        $(this).tab('show');
        cargarLista($(this).data('action'));
    });

    $('.boton-regresar-index-faltas').on('click', verListas);

    prepararCrearFalta(function(){
        $('#sancionespendientes-table').DataTable().ajax.reload();
    });

    /* Una falta: si está pendiente se resuelve, y si ya se cerró se ve su boleta */

    $('#content-index,#tabla-historial-faltas').on('click','.btn-darseguimieno,.btn-verboleta,.btn-show-falta,.btn-show-boleta',function(){
        abrirFalta($(this).data('idregistro'));
    });

    var idfaltaabierta = '';

    function abrirFalta(idfalta, siFalla){
        $.getJSON("crud/faltas/"+idfalta).done(function(result){
            if(!result.result){
                avisarEnDisciplina(result.message, false);
                if(siFalla) siFalla();
                return;
            }
            idfaltaabierta = idfalta;
            if(result.records.informacionfalta.estado == 1){
                pintarResolver(result.records);
                mostrarParte('#content-asignarfalta', idfalta);
            }else{
                pintarBoleta(result.records);
                mostrarParte('#content-boletadedisciplina', idfalta);
            }
        }).fail(function(respuesta){
            avisarEnDisciplina(mensajeDeError(respuesta, "No se pudo abrir la falta. Revisa tu conexión e intenta de nuevo."), false);
            if(siFalla) siFalla();
        });
    }

    function pintarPersona(prefijo, persona){
        $(prefijo+'-nombres').text(persona.nombres);
        $(prefijo+'-direccion').text(persona.direccion);
        $(prefijo+'-telefono').html(showPhones(persona.telefonos));
        $(prefijo+'-email').text(persona.email);
    }

    function direccionDeFoto(detalle){
        return 'disciplina/'+encodeURIComponent(detalle.archivo);
    }

    /* Resolver una falta */

    var NIVELES = {
        1: { nombre: "Leve", color: "info" },
        2: { nombre: "Medio", color: "warning" },
        3: { nombre: "Grave", color: "danger" }
    };

    function etiquetaDeNivel(nivel){
        return NIVELES[nivel] ? $('<span></span>', { class: "label label-"+NIVELES[nivel].color, text: NIVELES[nivel].nombre }) : '';
    }

    // Todo lo que se escribe o elige al resolver. Sin esto, lo de una falta pasaba a la siguiente
    function vaciarResolver(){
        $('#sancionesasignadas,#sancionesdisponibles').empty();
        $('#busquedadesancionesdisponibles,#busquedadesancionesasignadas,#resolucion-crear').val('');
        $('#es_reincidente-crear').prop('checked', false);
        $('#estado-crear').val('2');
        $('.js-wizard-simple a[data-toggle="tab"]').first().tab('show');
    }

    function pintarResolver(datos){
        vaciarResolver();
        pintarPersona('#informacion-alumno', datos.informacionestudiante.estudiante);
        pintarPersona('#informacion-encargado', datos.informacionestudiante.encargado);

        var historial = datos.informacionestudiante.historialfaltas.map(function(falta){
            return $('<tr></tr>').append(
                $('<td></td>', { style: "width: 50%;", text: falta.foul }),
                $('<td></td>', { style: "width: 25%;", text: falta.resolve }),
                $('<td></td>', { style: "width: 20%;", text: falta.status }),
                $('<td></td>', { style: "width: 5%;" }).html(falta.show)
            );
        });
        $('#tabla-historial-faltas tbody').empty().append(historial.length ? historial
            : '<tr><td colspan="4"><h3 class="text-center">No tiene ninguna falta.</h3></td></tr>');

        $('#informacion-falta-registro').text(datos.informacionfalta.registro.nombres);
        $('#informacion-falta-descripcion').text(datos.informacionfalta.descripcion);
        $('#DetalleSancionFotos').empty().append(datos.informacionfalta.detalles.map(function(detalle){
            return $('<div class="col-sm-5 animated fadeIn"></div>').append(
                $('<a></a>', { class: "img-link img-thumb", href: direccionDeFoto(detalle) }).append(
                    $('<img>', { class: "img-responsive", src: direccionDeFoto(detalle), alt: "" })));
        }));

        $('#sancionesdisponibles').append(datos.tiposanciones.sinasignar.map(function(sancion){
            return $('<a></a>', {
                class: "list-group-item infomracionsancion" + (NIVELES[sancion.nivel] ? " list-group-item-"+NIVELES[sancion.nivel].color : ""),
                href: "javascript:void(0);",
                text: sancion.descripcion
            }).data('informacion', sancion);
        }));
    }

    $('#sancionesdisponibles,#sancionesasignadas').on('click','.infomracionsancion',function(){
        var sancion = $(this).data('informacion');
        $('#header-informacionsancion').removeClass("bg-info bg-warning bg-danger").addClass(NIVELES[sancion.nivel] ? "bg-"+NIVELES[sancion.nivel].color : "");
        $('.nivelmodalinformacionsancion').empty().append(etiquetaDeNivel(sancion.nivel));
        $('.nombresancionmodalinformacionsancion').text(sancion.descripcion);
        $('.sancionmodalinformacion').text(sancion.sancion);
        $('#modal-add-informacionsancion').modal("show");
    });

		dragula([document.querySelector('#sancionesdisponibles'),document.querySelector('#sancionesasignadas')],{ //plugin dragula facilita el uso de drag and droop
	            isContainer: function (el) {
	                return false; 
	            },
	            moves: function (el, source, handle, sibling) {                    
	                return true;
	            },
	            accepts: function (el, target, source, sibling) {
	                return true;
	            },
	            invalid: function (el, handle) {
	                return false;
	            },
	            direction: 'vertical',            
	            copy: false,                      
	            copySortSource: false,            
	            revertOnSpill: false,              
	            removeOnSpill: false,              
	            mirrorContainer: document.body,    
	            ignoreInputTextSelection: true     
	    });

    function buscarEn(campo, lista){
        $(campo).on('input',function(){
            var buscado = $.trim($(this).val()).toUpperCase();
            $(lista+' .infomracionsancion').each(function(){
                $(this).toggle($(this).text().toUpperCase().indexOf(buscado) > -1);
            });
        });
    }
    buscarEn('#busquedadesancionesdisponibles', '#sancionesdisponibles');
    buscarEn('#busquedadesancionesasignadas', '#sancionesasignadas');

    $('#form-resolver-falta').on('submit',function(e){
        e.preventDefault(); // Enter en un buscador no recarga la página ni cierra la falta
    });

    $('#boton-resolver-falta').on('click',function(){
        if($(this).prop('disabled')) return;
        // Lo que está a la vista en "Sanciones asignadas" es lo que se guarda
        var sanciones = $('#sancionesasignadas .infomracionsancion').map(function(){
            return { id: $(this).data('informacion').id };
        }).get();
        var resolucion = $.trim($('#resolucion-crear').val());
        if(resolucion || sanciones.length) return cerrarFalta(resolucion, sanciones);
        preguntar({
            titulo: "Cerrar falta",
            texto: "No escribiste una resolución ni elegiste sanciones. ¿Cerrarla igual?",
            boton: "Cerrar falta",
            peligro: true // Una falta cerrada no se vuelve a abrir
        }, function(){ cerrarFalta(resolucion, sanciones); });
    });

    function cerrarFalta(resolucion, sanciones){
        var boton = $('#boton-resolver-falta'), idfalta = idfaltaabierta;
        boton.prop('disabled', true);
        $.post("ws/web/resolverfalta/"+idfalta, {
            sanciones: JSON.stringify(sanciones),
            resolucion: resolucion,
            es_reincidente: $('#es_reincidente-crear').prop("checked") ? 1 : 0,
            estado: $('#estado-crear').val()
        }, null, "json").done(function(result){
            avisarEnDisciplina(result.message, result.result);
            if(result.result) abrirFalta(idfalta, verListas);
        }).fail(function(respuesta){
            avisarEnDisciplina(mensajeDeError(respuesta, "No se pudo guardar. Revisa tu conexión e intenta de nuevo."), false);
        }).always(function(){
            boton.prop('disabled', false);
        });
    }

    /* Boleta */

    function pintarBoleta(datos){
        var estudiante = datos.informacionestudiante.estudiante, falta = datos.informacionfalta;
        $('#boleta-disciplina-estudiante-nombre').text(estudiante.nombres);
        $('#boleta-disciplina-estudiante-direccion').text(estudiante.direccion);
        $("#boleta-disciplina-estudiante-email").text(estudiante.email);
        $('#boleta-disciplina-estudiante-telefono').html(showPhones(estudiante.telefonos));

        $('#boleta-disciplina-informacionfalta-descripcion').text(falta.descripcion);
        $('#boleta-disciplina-informacionfalta-registro').text(falta.registro.nombres);
        $('#boleta-disciplina-informacionfalta-resolucion').text(falta.resolucion || "");
        $('#boleta-disciplina-informacionfalta-resolvio').text(falta.resolvio.nombres);
        $('#boleta-disciplina-informacionfalta-detalles').empty().append(falta.detalles.map(function(detalle){
            return $('<img>', { src: direccionDeFoto(detalle), width: 150, height: 150 });
        }));

        $('#boleta-disciplina-informacionfalta-sanciones tbody').empty().append(datos.tiposanciones.asignadas.map(function(sancion, i){
            return $('<tr></tr>').append(
                $('<td></td>', { text: i + 1 }),
                $('<td></td>', { text: sancion.descripcion }),
                $('<td></td>', { text: sancion.sancion }),
                $('<td></td>').append(etiquetaDeNivel(sancion.nivel))
            );
        }));

        $('#ListaEstadosYsiesreincidente').html(
            (falta.es_reincidente == 1 ? '<li><i class="fa fa-check"></i> Es reincidente</li>' : '')
            + (falta.estado == 2 ? '<li><i class="fa fa-check"></i>La falta fue resuelta</li>' : '')
            + (falta.estado == 3 ? '<li><i class="fa fa-check"></i><del>La falta fue anulada</del></li>' : ''));
    }

		$('#Boton-imprimir-boletadisciplina').on('click',function(){
		 	html2canvas($('#Contenido-impresion-boletadisciplina'), 
	        {
	          onrendered: function(canvas) {
	            var imagen = canvas.toDataURL()
	            var ventana = window.open('','imprimirinscripcion');		           	
	           	 var img = ventana.document.createElement("img");
	                img.setAttribute("src",imagen);
	                ventana.document.body.appendChild(img);
	             	
	             	ventana.document.close();
	             	
	             	ventana.focus();
	             	setTimeout(function(){
	             		ventana.window.print();
	             	},300);
	          	}
	        });
		})

    /* Al entrar o recargar: la falta que estaba abierta, o las listas */

    var abierta = sessionStorage.getItem("faltaabierta");
    if(abierta) abrirFalta(abierta, verListas);
    else verListas();
});
