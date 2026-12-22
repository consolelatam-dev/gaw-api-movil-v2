$(document).ready(function () {
	var ESTADOS = {
		en_espera: { texto: 'En espera', clase: 'label-info' },
		enviado: { texto: 'Enviado', clase: 'label-success' },
		fallo: { texto: 'Falló', clase: 'label-danger' },
		cancelado: { texto: 'Cancelado', clase: 'label-default' }
	};
	var $cuerpo = $('#avisos-tabla tbody');
	var sePuedeAvisar = $('#avisos-boton').length > 0; // con los avisos apagados, la vista no trae el botón
	var paginador = crearPaginador($('#avisos-tabla'), $('#avisos-paginas'));
	var consulta = 0; // para descartar una respuesta vieja si llega después de otra nueva
	var familias = [];
	var marcados = {}; // id del encargado => true

	// Al cambiar un filtro se desmarca todo: nunca se avisa a alguien que quedó fuera de la lista
	$('#avisos-cobros, #avisos-llega').on('change', filtrar);
	$('#avisos-texto').on('input', filtrar);
	$('#avisos-todos').on('change', function () {
		marcados = {};
		if (this.checked) {
			$.each(avisables(), function (i, familia) { marcados[familia.encargado.id] = true; });
		}
		$cuerpo.find('.avisos-marcar').prop('checked', this.checked);
		contarMarcados();
	});
	$cuerpo.on('change', '.avisos-marcar', function () {
		var id = $(this).data('id');
		if (this.checked) {
			marcados[id] = true;
		} else {
			delete marcados[id];
		}
		contarMarcados();
	});
	$('#avisos-boton').on('click', confirmar);
	$('#avisos-confirmar').on('click', avisar);
	$('#avisos-ciclo').on('change', cargar);
	$('#avisos-actualizar').on('click', cargar);
	cargar();

	function cargar() {
		var esta = ++consulta;
		revisarEnvio();
		familias = [];
		filtrar();
		$('#avisos-cifras').addClass('hidden');
		$('#avisos-resumen').text('Cargando...').show();
		$.getJSON('avisos-pago/familias', { ciclo: $('#avisos-ciclo').val() }).done(function (respuesta) {
			if (esta !== consulta) {
				return;
			}
			familias = respuesta;
			filtrar();
		}).fail(function (xhr) {
			if (esta !== consulta) {
				return;
			}
			$('#avisos-resumen').text('No se pudo consultar.').show();
			notificar(mensajeDe(xhr), 'danger');
		});
	}

	// Si no se puede consultar no se dice nada: la lista ya muestra ese error
	function revisarEnvio() {
		if (!sePuedeAvisar) {
			return;
		}
		$.getJSON('avisos-pago/envio').done(function (envio) {
			var partes = (envio.ultima_corrida || '').split(' ');
			$('#avisos-ultima-corrida').text(envio.ultima_corrida
				? 'El último envío automático corrió el ' + partes[0] + ' a las ' + partes[1] + '.'
				: 'El envío automático todavía no ha corrido.');
			$('#avisos-detenido').toggleClass('hidden', !envio.detenido);
		});
	}

	function filtrar() {
		var visibles = filtradas();
		marcados = {};
		paginador.mostrar(visibles, fila);
		resumir(visibles);
		contarMarcados();
	}

	function filtradas() {
		var limites = $('#avisos-cobros').val().split('-');
		var maximo = limites[1] === '' ? Infinity : Number(limites[1]);
		var llega = $('#avisos-llega').val();
		var palabras = sinTildes($('#avisos-texto').val()).split(/\s+/);

		return $.grep(familias, function (familia) {
			var nombres = sinTildes(nombresDe(familia));
			return (!llega || (llega === 'si') === recibeAvisos(familia))
				&& familia.cobros_vencidos >= Number(limites[0]) && familia.cobros_vencidos <= maximo
				&& $.grep(palabras, function (palabra) { return nombres.indexOf(palabra) === -1; }).length === 0;
		});
	}

	function avisables() {
		return $.grep(filtradas(), function (familia) { return familia.se_puede_avisar; });
	}

	function recibeAvisos(familia) {
		return !!familia.encargado && familia.encargado.le_llega;
	}

	function nombresDe(familia) {
		var nombres = $.map(familia.hijos, function (hijo) { return hijo.nombre; });
		return (familia.encargado ? [familia.encargado.nombre] : []).concat(nombres).join(' ');
	}

	// "perez" también encuentra "Pérez": se separa cada tilde de su letra y se quita
	function sinTildes(texto) {
		return $.trim(texto).toLowerCase().normalize('NFD').replace(/\p{M}/gu, '');
	}

	function resumir(visibles) {
		var ciclo = $('#avisos-ciclo').val();
		var encargados = $.grep(visibles, function (familia) { return familia.encargado; }).length;
		var solos = visibles.length - encargados;
		var nota = solos ? 'Alumnos sin encargado: ' + solos + ', al final de la lista.' : '';
		if (!visibles.length) {
			nota = familias.length ? 'Nadie con estos filtros.' : 'Nadie tiene pagos vencidos'
				+ (ciclo === 'todos' ? '.' : ' del ciclo ' + ciclo + '. Puedes elegir otro ciclo.');
		}
		$('#avisos-total').text(quetzales(totalVencido(visibles)));
		$('#avisos-total-texto').text(ciclo === 'todos' ? 'Total vencido, todos los ciclos' : 'Total vencido del ciclo ' + ciclo);
		$('#avisos-encargados').text(encargados);
		$('#avisos-reciben').text($.grep(visibles, recibeAvisos).length);
		$('#avisos-cifras').toggleClass('hidden', !visibles.length);
		$('#avisos-resumen').text(nota).toggle(nota !== '');
	}

	// Un alumno con dos encargados sale en dos filas: su deuda se cuenta una vez
	function totalVencido(visibles) {
		var porAlumno = {};
		$.each(visibles, function (i, familia) {
			$.each(familia.hijos, function (j, alumno) { porAlumno[alumno.id] = alumno.centavos_vencidos; });
		});
		return Object.keys(porAlumno).reduce(function (total, id) { return total + porAlumno[id]; }, 0);
	}

	// Siempre con text(): un nombre nunca se interpreta como HTML
	function fila(familia) {
		return $('<tr>').append(
			sePuedeAvisar ? celdaMarcar(familia) : null,
			familia.encargado
				? $('<td class="font-w600">').text(familia.encargado.nombre)
				: $('<td class="text-danger">').text('Sin encargado marcado. Márcalo en la ficha del alumno.'),
			$('<td data-titulo="Alumnos que deben">').append($.map(familia.hijos, hijo)),
			$('<td class="text-right font-w600" data-titulo="Total vencido">').text(quetzales(familia.centavos_vencidos)),
			celdaContacto(familia.encargado),
			celdaUltimoAviso(familia)
		);
	}

	function celdaMarcar(familia) {
		var $celda = $('<td data-titulo="Avisar">');
		if (familia.se_puede_avisar) {
			$('<input type="checkbox" class="avisos-marcar">')
				.data('id', familia.encargado.id)
				.prop('checked', !!marcados[familia.encargado.id]) // al volver a una página, sigue marcada
				.attr('aria-label', 'Avisar a ' + familia.encargado.nombre)
				.appendTo($celda);
		}
		return $celda;
	}

	function hijo(alumno) {
		return $('<div>').append(
			$('<span>').text(alumno.nombre),
			$('<small class="text-muted" style="display: block">').text(alumno.cobros_vencidos
				+ (alumno.cobros_vencidos === 1 ? ' cobro' : ' cobros') + ', desde el ' + fecha(alumno.vencido_desde))
		)[0];
	}

	function celdaContacto(encargado) {
		var $celda = $('<td data-titulo="Contacto">');
		if (!encargado) {
			return $celda.text('Sin encargado');
		}
		return $celda.append(
			$('<span class="label">')
				.addClass(encargado.le_llega ? 'label-success' : 'label-default')
				.attr('title', encargado.le_llega ? '' : 'No tiene la app o no aceptó avisos')
				.text(encargado.le_llega ? 'Recibe avisos' : 'No recibe avisos'),
			$('<div>').append(telefonos(encargado.telefonos))
		);
	}

	// Cada número es un enlace: en el teléfono, tocarlo abre la llamada
	function telefonos(texto) {
		if (!texto) {
			return $('<small class="text-muted">').text('Sin teléfono registrado');
		}
		return $.map(texto.split(','), function (numero) {
			return $('<a class="push-10-r">').attr('href', 'tel:' + numero.replace(/[^\d+]/g, '')).text($.trim(numero))[0];
		});
	}

	function celdaUltimoAviso(familia) {
		var aviso = familia.ultimo_aviso;
		if (!aviso) {
			return $('<td class="text-muted" data-titulo="Último aviso">').text('Ninguno');
		}
		var estado = ESTADOS[aviso.estado] || { texto: aviso.estado, clase: 'label-default' };
		var $celda = $('<td data-titulo="Último aviso">').append(
			$('<span class="label">').addClass(estado.clase).text(estado.texto),
			$('<div>').append($('<small class="text-muted">').text(aviso.fecha + (aviso.pedido_por ? ', ' + aviso.pedido_por : '')))
		);
		var detalle = detalleDe(aviso);
		if (detalle) {
			$celda.append($('<div>').append($('<small>').text(detalle)));
		}
		if (aviso.se_repite_desde && !familia.se_puede_avisar) {
			$celda.append($('<small>').text('Se puede repetir desde el ' + aviso.se_repite_desde));
		}
		return $celda;
	}

	function detalleDe(aviso) {
		switch (aviso.estado) {
			case 'en_espera': return 'Sale en unos minutos, entre las 7:00 y las 19:00.';
			case 'enviado': return aviso.enviado_en ? 'Salió el ' + aviso.enviado_en + '.' : '';
			case 'fallo': return 'No le llegó.';
			case 'cancelado': return 'Ya no debía nada cuando iba a salir.';
			default: return '';
		}
	}

	function contarMarcados() {
		var cantidad = Object.keys(marcados).length;
		var posibles = avisables().length;
		$('#avisos-marcados').text(cantidad);
		$('#avisos-boton').prop('disabled', cantidad === 0);
		$('#avisos-todos-texto').text(posibles
			? 'Marcar a todos los que se puede avisar (' + posibles + ')'
			: 'En esta lista no hay a quién avisar');
		$('#avisos-todos').prop({ disabled: posibles === 0, checked: posibles > 0 && cantidad === posibles });
	}

	function confirmar() {
		var cantidad = Object.keys(marcados).length;
		$('#avisos-modal-titulo').text('Avisar a ' + cantidad + (cantidad === 1 ? ' encargado' : ' encargados'));
		$('#avisos-modal').modal('show');
	}

	function avisar() {
		var $confirmar = $('#avisos-confirmar').button('loading');
		$.ajax({
			type: 'POST',
			url: 'avisos-pago',
			dataType: 'json',
			// En JSON: como formulario, PHP descarta sin avisar lo que pase de mil datos
			contentType: 'application/json',
			data: JSON.stringify({ encargados: $.map(Object.keys(marcados), Number) })
		}).done(function (respuesta) {
			notificar(resultado(respuesta), respuesta.avisados ? 'success' : 'danger');
		}).fail(function (xhr) {
			notificar(mensajeDe(xhr), 'danger');
		}).always(function () {
			$confirmar.button('reset');
			$('#avisos-modal').modal('hide');
			cargar();
		});
	}

	function resultado(respuesta) {
		return 'Avisos en espera de salir: ' + respuesta.avisados + '.' + (respuesta.omitidos
			? ' Sin avisar: ' + respuesta.omitidos + ', porque ya no deben, ya tenían un aviso o ya no los reciben.'
			: '');
	}

	function quetzales(centavos) {
		return 'Q ' + (centavos / 100).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
	}

	function fecha(texto) {
		return texto.split('-').reverse().join('/');
	}

	function mensajeDe(xhr) {
		if (xhr.responseJSON && xhr.responseJSON.error && xhr.responseJSON.error.mensaje) {
			return xhr.responseJSON.error.mensaje;
		}
		if (xhr.status === 0) {
			return 'No hay conexión con el servidor.';
		}
		return xhr.status === 401 ? 'Tu sesión terminó. Vuelve a entrar.' : 'Ocurrió un error. Intenta de nuevo.';
	}

	function notificar(mensaje, tipo) {
		$.notify({ icon: tipo === 'success' ? 'fa fa-check' : 'fa fa-times', message: $('<i>').text(mensaje).html() }, { type: tipo, z_index: 10000, delay: 5000 });
	}
});
