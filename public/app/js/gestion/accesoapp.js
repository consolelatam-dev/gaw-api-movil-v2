$(document).ready(function () {
	var ESTADOS = {
		sin_codigo: { texto: 'Sin código', clase: 'label-default' },
		codigo_vigente: { texto: 'Código vigente hasta el ', clase: 'label-info' },
		cuenta_activa: { texto: 'Cuenta activa', clase: 'label-success' }
	};
	var $tabla = $('#acceso-tabla');
	var $botonHoja = $('#acceso-boton-hoja');
	var configurado = $botonHoja.data('configurado') == 1;
	var personas = [];
	var consulta = 0; // para descartar una respuesta vieja si llega después de otra nueva
	var recargar = function () {};
	var alConfirmar = null;

	$('#acceso-ciclo').on('change', cargarSecciones);
	$('#acceso-seccion').on('change', cargarFamilias);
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
		limpiar('Elige una sección o busca a una persona.');
		pedir('acceso-app/ciclos/' + $('#acceso-ciclo').val() + '/secciones', {}, function (secciones) {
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
		$tabla.find('thead, tbody').empty();
		$botonHoja.prop('disabled', true);
		$('#acceso-resumen').text(resumen);
	}

	function dibujarFamilias(familias) {
		var vistas = {};
		encabezado(['#', 'Alumno', 'Encargado']);
		$.each(familias, function (i, familia) {
			var $encargados = $('<td>');
			$.each([familia.alumno].concat(familia.encargados), function (j, persona) {
				if (!vistas[persona.id]) {
					vistas[persona.id] = true;
					personas.push(persona);
				}
			});
			$.each(familia.encargados, function (j, encargado) {
				$encargados.append(ficha(encargado));
			});
			if (!familia.encargados.length) {
				$encargados.append($('<span class="text-danger">').text('Sin encargado marcado. Márcalo en la ficha del alumno.'));
			}
			fila([$('<td>').text(i + 1), $('<td>').append(ficha(familia.alumno)), $encargados]);
		});
		$('#acceso-resumen').text(familias.length
			? 'Sin código: ' + contar('sin_codigo') + '. Con código vigente: ' + contar('codigo_vigente') + '. Con cuenta activa: ' + contar('cuenta_activa') + '.'
			: 'Esta sección no tiene alumnos activos.');
		$botonHoja.prop('disabled', !configurado || contar('sin_codigo') + contar('codigo_vigente') === 0);
	}

	function dibujarPersonas(encontradas) {
		encabezado(['Persona', 'Quién es']);
		$.each(encontradas, function (i, persona) {
			fila([$('<td>').append(ficha(persona)), $('<td>').text(persona.detalle)]);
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

	function fila(celdas) {
		$('<tr>').append(celdas).appendTo($tabla.find('tbody'));
	}

	// Siempre con text(): un nombre nunca se interpreta como HTML
	function ficha(persona) {
		var estado = ESTADOS[persona.estado];
		var texto = estado.texto + (persona.estado === 'codigo_vigente' ? persona.vence : '');
		var $boton = $('<button type="button" class="btn btn-xs btn-default pull-right acceso-generar">')
			.text(persona.estado === 'sin_codigo' ? 'Generar código' : 'Generar otro')
			.prop('disabled', !configurado)
			.data('persona', persona);

		return $('<div class="clearfix push-5">').append(
			$boton,
			$('<div class="font-w600">').text(persona.nombre),
			$('<span class="label">').addClass(estado.clase).text(texto)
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
