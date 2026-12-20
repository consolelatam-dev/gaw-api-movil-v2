$(document).ready(function () {
	var ESTADOS = {
		sin_codigo: { texto: 'Sin código', clase: 'label-default' },
		codigo_vigente: { texto: 'Código vigente hasta el ', clase: 'label-info' },
		cuenta_activa: { texto: 'Cuenta activa', clase: 'label-success' }
	};
	var $tabla = $('#acceso-tabla');
	var $botonHoja = $('#acceso-boton-hoja');
	var configurado = $botonHoja.data('configurado') == 1;
	var paginador = crearPaginador($tabla, $('#acceso-paginas'));
	var paginaPendiente = 1; // a cuál volver después de generar un código
	var personas = [];
	var consulta = 0; // para descartar una respuesta vieja si llega después de otra nueva
	var recargar = function () {};
	var alConfirmar = null;

	$('#acceso-ciclo').on('change', cargarSecciones);
	$('#acceso-seccion').on('change', function () {
		paginaPendiente = 1;
		cargarFamilias();
	});
	$('#acceso-form-buscar').on('submit', function (e) {
		e.preventDefault();
		buscar($.trim($('#acceso-texto').val()));
	});
	$botonHoja.on('click', confirmarHoja);
	$tabla.on('click', '.acceso-generar', function () {
		confirmarPersona($(this).data('persona'));
	});
	$('#acceso-confirmar').on('click', function () {
		alConfirmar();
	});
	cargarSecciones();

	function cargarSecciones() {
		var $secciones = $('#acceso-seccion').empty().append($('<option>').val('').text('Seleccione una sección'));
		var ciclo = $('#acceso-ciclo').val();
		limpiar(ciclo ? 'Elige una sección o busca a una persona.' : 'Busca a una persona.');
		if (!ciclo) {
			return; // el ciclo de este año todavía no existe
		}
		pedir('acceso-app/ciclos/' + ciclo + '/secciones', {}, function (secciones) {
			$.each(secciones, function (i, seccion) {
				$secciones.append($('<option>').val(seccion.id).text(seccion.nombre));
			});
		});
	}

	function cargarFamilias() {
		var id = $('#acceso-seccion').val();
		limpiar(id ? 'Cargando...' : 'Elige una sección o busca a una persona.');
		$('#acceso-texto').val('');
		if (!id) {
			return;
		}
		recargar = cargarFamilias;
		pedir('acceso-app/secciones/' + id + '/familias', {}, dibujarFamilias);
	}

	function buscar(texto) {
		if (texto.length < 3) {
			avisar('Escribe al menos 3 letras.', 'danger');
			return;
		}
		$('#acceso-seccion').val('');
		limpiar('Buscando...');
		recargar = function () { buscar(texto); };
		pedir('acceso-app/personas', { texto: texto }, dibujarPersonas);
	}

	function pedir(url, datos, alRecibir) {
		var esta = ++consulta;
		$.getJSON(url, datos).done(function (respuesta) {
			if (esta === consulta) {
				alRecibir(respuesta);
			}
		}).fail(function (xhr) {
			if (esta === consulta) {
				limpiar('No se pudo consultar.');
				avisar(mensajeDe(xhr.status, xhr.responseJSON), 'danger');
			}
		});
	}

	function limpiar(resumen) {
		consulta++;
		personas = [];
		$tabla.find('thead').empty();
		paginador.mostrar([]);
		$botonHoja.prop('disabled', true);
		$('#acceso-cifras').addClass('hidden');
		$('#acceso-resumen').text(resumen).show();
	}

	function dibujarFamilias(familias) {
		var vistas = {};
		encabezado(['#', 'Alumno', 'Encargado']);
		$.each(familias, function (i, familia) {
			$.each([familia.alumno].concat(familia.encargados), function (j, persona) {
				if (!vistas[persona.id]) {
					vistas[persona.id] = true;
					personas.push(persona);
				}
			});
		});
		paginador.mostrar(familias, filaDeFamilia, paginaPendiente);
		paginaPendiente = 1;
		$('#acceso-sin-codigo').text(contar('sin_codigo'));
		$('#acceso-vigentes').text(contar('codigo_vigente'));
		$('#acceso-activas').text(contar('cuenta_activa'));
		$('#acceso-cifras').toggleClass('hidden', !familias.length);
		$('#acceso-resumen').text('Esta sección no tiene alumnos activos.').toggle(!familias.length);
		$botonHoja.prop('disabled', !configurado || contar('sin_codigo') + contar('codigo_vigente') === 0);
	}

	function filaDeFamilia(familia, posicion) {
		var $encargados = $('<td data-titulo="Encargado">').append($.map(familia.encargados, function (encargado) {
			return ficha(encargado)[0];
		}));
		if (!familia.encargados.length) {
			$encargados.append($('<span class="text-danger">').text('Sin encargado marcado. Márcalo en la ficha del alumno.'));
		}
		return $('<tr>').append(
			$('<td class="hidden-xs">').text(posicion + 1),
			$('<td data-titulo="Alumno">').append(ficha(familia.alumno)),
			$encargados
		);
	}

	function dibujarPersonas(encontradas) {
		encabezado(['Persona', 'Quién es']);
		paginador.mostrar(encontradas, function (persona) {
			return $('<tr>').append($('<td>').append(ficha(persona)), $('<td data-titulo="Quién es">').text(persona.detalle));
		});
		$('#acceso-resumen').text(encontradas.length === 20
			? 'Se muestran las primeras 20 personas. Escribe más letras para acercarte.'
			: 'Personas encontradas: ' + encontradas.length + '.');
	}

	function encabezado(titulos) {
		var $fila = $('<tr>');
		$.each(titulos, function (i, titulo) {
			$fila.append($('<th>').text(titulo));
		});
		$tabla.find('thead').html($fila);
	}

	// Siempre con text(): un nombre nunca se interpreta como HTML
	function ficha(persona) {
		var estado = ESTADOS[persona.estado];
		var texto = estado.texto + (persona.estado === 'codigo_vigente' ? persona.vence : '');
		var $boton = $('<button type="button" class="btn btn-xs btn-default acceso-generar">')
			.text(persona.estado === 'sin_codigo' ? 'Generar código' : 'Generar otro')
			.prop('disabled', !configurado)
			.data('persona', persona);

		return $('<div class="app-persona">').append(
			$('<div>').append(
				$('<div class="font-w600">').text(persona.nombre),
				$('<span class="label">').addClass(estado.clase).text(texto)
			),
			$boton
		);
	}

	function contar(estado) {
		return $.grep(personas, function (persona) { return persona.estado === estado; }).length;
	}

	function confirmarHoja() {
		var id = $('#acceso-seccion').val();
		var nombre = $('#acceso-seccion option:selected').text();
		var vigentes = contar('codigo_vigente');
		confirmar('Hoja de ' + nombre, [
			'Códigos nuevos: ' + contar('sin_codigo') + '.',
			'Ya tienen un código vigente: ' + vigentes + '. No cambia.',
			'Ya activaron su cuenta: ' + contar('cuenta_activa') + '. No salen.'
		], vigentes > 0, function () {
			generar('acceso-app/secciones/' + id + '/hoja', 'codigos ' + nombre);
		});
	}

	function confirmarPersona(persona) {
		var detalle = [persona.nombre];
		if (persona.estado === 'codigo_vigente') {
			detalle.push('El papel que ya tiene deja de servir.');
		} else if (persona.estado === 'cuenta_activa') {
			detalle.push('Ya tiene cuenta. Sirve si olvidó su contraseña: al usarlo, pone una nueva.');
		}
		confirmar('Generar código', detalle, false, function () {
			generar('acceso-app/personas/' + persona.id + '/codigo', 'codigo ' + persona.nombre);
		});
	}

	function confirmar(titulo, detalle, hayVigentes, accion) {
		var $detalle = $('#acceso-modal-detalle').empty();
		$.each(detalle, function (i, linea) {
			$detalle.append($('<li>').text(linea));
		});
		$('#acceso-modal-titulo').text(titulo);
		$('#acceso-cambiar-vigentes').prop('checked', false);
		$('#acceso-modal-vigentes').toggle(hayVigentes);
		alConfirmar = accion;
		$('#acceso-modal').modal('show');
	}

	function generar(url, nombre) {
		var $confirmar = $('#acceso-confirmar').button('loading');
		fetch(url, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
			body: new URLSearchParams({ cambiar_vigentes: $('#acceso-cambiar-vigentes').is(':checked') ? '1' : '0' })
		}).then(function (respuesta) {
			if (respuesta.ok) {
				return respuesta.blob();
			}
			return respuesta.json().catch(function () { return null; }).then(function (cuerpo) {
				throw new Error(mensajeDe(respuesta.status, cuerpo));
			});
		}).then(function (pdf) {
			descargar(pdf, nombre.replace(/[^\wáéíóúüñÁÉÍÓÚÜÑ]+/g, '-') + '.pdf');
			avisar('Listo. Revisa la descarga e imprímela.', 'success');
		}).catch(function (error) {
			avisar(error instanceof TypeError ? 'No hay conexión con el servidor.' : error.message, 'danger');
		}).then(function () {
			$confirmar.button('reset');
			$('#acceso-modal').modal('hide');
			paginaPendiente = paginador.pagina();
			recargar();
		});
	}

	function descargar(pdf, nombre) {
		var url = window.URL.createObjectURL(pdf);
		var enlace = document.createElement('a');
		enlace.href = url;
		enlace.download = nombre;
		document.body.appendChild(enlace);
		enlace.click();
		document.body.removeChild(enlace);
		setTimeout(function () { window.URL.revokeObjectURL(url); }, 1000);
	}

	function mensajeDe(estado, cuerpo) {
		if (cuerpo && cuerpo.error && cuerpo.error.mensaje) {
			return cuerpo.error.mensaje;
		}
		return estado === 401 ? 'Tu sesión terminó. Vuelve a entrar.' : 'Ocurrió un error. Intenta de nuevo.';
	}

	function avisar(mensaje, tipo) {
		$.notify({ icon: tipo === 'success' ? 'fa fa-check' : 'fa fa-times', message: $('<i>').text(mensaje).html() }, { type: tipo, z_index: 10000, delay: 5000 });
	}
});
