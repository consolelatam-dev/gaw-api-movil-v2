$(document).ready(function () {
	var ESTADOS = {
		en_espera: { texto: 'En espera', clase: 'label-info' },
		enviado: { texto: 'Enviado', clase: 'label-success' },
		fallo: { texto: 'Falló', clase: 'label-danger' },
		cancelado: { texto: 'Cancelado', clase: 'label-default' }
	};
	var $cuerpo = $('#avisos-tabla tbody');
	var familias = [];
	var marcados = {}; // id del encargado => true

	// Al cambiar un filtro se desmarca todo: nunca se avisa a alguien que no está a la vista
	$('#avisos-cobros, #avisos-anteriores').on('change', filtrar);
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
	$('#avisos-actualizar').on('click', cargar);
	cargar();

	function cargar() {
		familias = [];
		$('#avisos-resumen').text('Cargando...');
		$.getJSON('avisos-pago/familias').done(function (respuesta) {
			familias = respuesta;
			filtrar();
		}).fail(function (xhr) {
			filtrar();
			$('#avisos-resumen').text('No se pudo consultar.');
			notificar(mensajeDe(xhr), 'danger');
		});
	}

	function filtrar() {
		var visibles = filtradas();
		marcados = {};
		$cuerpo.empty();
		$.each(visibles, function (i, familia) { $cuerpo.append(fila(familia)); });
		$('#avisos-resumen').text(resumen(visibles));
		contarMarcados();
	}

	function filtradas() {
		var limites = $('#avisos-cobros').val().split('-');
		var maximo = limites[1] === '' ? Infinity : Number(limites[1]);
		var conAnteriores = $('#avisos-anteriores').is(':checked');
		var palabras = sinTildes($('#avisos-texto').val()).split(/\s+/);

		return $.grep(familias, function (familia) {
			var nombres = sinTildes(nombresDe(familia));
			return (familia.de_este_anio || conAnteriores)
				&& familia.cobros_vencidos >= Number(limites[0]) && familia.cobros_vencidos <= maximo
				&& $.grep(palabras, function (palabra) { return nombres.indexOf(palabra) === -1; }).length === 0;
		});
	}

	function avisables() {
		return $.grep(filtradas(), function (familia) { return familia.se_puede_avisar; });
	}

	function nombresDe(familia) {
		var nombres = $.map(familia.hijos, function (hijo) { return hijo.nombre; });
		return (familia.encargado ? [familia.encargado.nombre] : []).concat(nombres).join(' ');
	}

	// "perez" también encuentra "Pérez": se separa cada tilde de su letra y se quita
	function sinTildes(texto) {
		return $.trim(texto).toLowerCase().normalize('NFD').replace(/\p{M}/gu, '');
	}

	function resumen(visibles) {
		if (!visibles.length) {
			return familias.length ? 'Nadie con estos filtros.' : 'Nadie tiene pagos vencidos.';
		}
		var conEncargado = $.grep(visibles, function (familia) { return familia.encargado; });
		var leLlega = $.grep(conEncargado, function (familia) { return familia.encargado.le_llega; }).length;
		var solos = visibles.length - conEncargado.length;
		return 'Encargados: ' + conEncargado.length + '. Total vencido: ' + quetzales(totalVencido(visibles))
			+ '. Les llega el aviso: ' + leLlega + '.'
			+ (solos ? ' Alumnos sin encargado: ' + solos + ', al final de la lista.' : '');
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
			celdaMarcar(familia),
			familia.encargado
				? $('<td class="font-w600">').text(familia.encargado.nombre)
				: $('<td class="text-danger">').text('Sin encargado marcado. Márcalo en la ficha del alumno.'),
			$('<td>').append($.map(familia.hijos, hijo)),
			$('<td class="text-right font-w600">').text(quetzales(familia.centavos_vencidos)),
			celdaLeLlega(familia.encargado),
			celdaUltimoAviso(familia)
		);
	}

	function celdaMarcar(familia) {
		var $celda = $('<td>');
		if (familia.se_puede_avisar) {
			$('<input type="checkbox" class="avisos-marcar">')
				.data('id', familia.encargado.id)
				.attr('aria-label', 'Avisar a ' + familia.encargado.nombre)
				.appendTo($celda);
		}
		return $celda;
	}

	function hijo(alumno) {
		return $('<div>').append(
			$('<span>').text(alumno.nombre),
			$('<small class="text-muted">').text(' ' + alumno.cobros_vencidos
				+ (alumno.cobros_vencidos === 1 ? ' cobro' : ' cobros') + ', desde el ' + fecha(alumno.vencido_desde))
		)[0];
	}

	function celdaLeLlega(encargado) {
		if (!encargado) {
			return $('<td>').text('No');
		}
		if (encargado.le_llega) {
			return $('<td>').append($('<span class="label label-success">').text('Sí'));
		}
		return $('<td>').append(
			$('<div>').text('No. No tiene la app o no aceptó avisos.'),
			$('<small class="text-muted">').text(encargado.telefonos ? 'Tel. ' + encargado.telefonos : 'Sin teléfono registrado')
		);
	}

	function celdaUltimoAviso(familia) {
		var aviso = familia.ultimo_aviso;
		if (!aviso) {
			return $('<td class="text-muted">').text('Ninguno');
		}
		var estado = ESTADOS[aviso.estado] || { texto: aviso.estado, clase: 'label-default' };
		var $celda = $('<td>').append(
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
