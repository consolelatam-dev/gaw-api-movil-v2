$(document).ready(function () {
	var RUTA = 'ws/web/chat-revision/';
	var $tabla = $('#revision-tabla');
	var $motivo = $('#revision-motivo');
	var consulta = 0; // para descartar una respuesta vieja si llega después de otra nueva
	var CERCA_DEL_INICIO = 150; // píxeles que faltan para llegar arriba cuando se piden los anteriores
	var MESES = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
	var $caja = $('#revision-caja');
	var $mensajes = $('#revision-mensajes');
	var encontrados = [];
	var mensajes = []; // los que están a la vista, del más viejo al más nuevo
	var quedanAnteriores = false;
	var cargando = false;
	var alumno = null;
	var elegida = null;
	var revision = null;

	$('#revision-form-buscar').on('submit', function (e) {
		e.preventDefault();
		buscar($.trim($('#revision-texto').val()));
	});
	$tabla.on('click', '.revision-ver', function () {
		alumno = $(this).data('alumno');
		verConversaciones();
	});
	$tabla.on('click', '.revision-leer', function () {
		pedirMotivo($(this).data('chat'));
	});
	$tabla.on('click', '.revision-mas', function () {
		$(this).siblings('.app-revision').removeClass('hidden');
		$(this).remove();
	});
	$('#revision-form-motivo').on('submit', function (e) {
		e.preventDefault();
		abrir();
	});
	$('#revision-modal').on('shown.bs.modal', function () {
		$motivo.focus();
	});
	$('#revision-otros').on('click', mostrarAlumnos);
	$caja.on('scroll', pedirSiEstaArriba);
	$('#revision-aviso').on('click', 'button', verAnteriores);
	$('#revision-volver').on('click', function () {
		cerrarChat();
		verConversaciones();
	});

	function buscar(texto) {
		if (texto.length < 3) {
			avisar('Escribe al menos 3 letras.');
			return;
		}
		limpiar('Buscando...');
		pedir('alumnos', { texto: texto }, function (alumnos) {
			encontrados = alumnos;
			mostrarAlumnos();
		});
	}

	function mostrarAlumnos() {
		limpiar(encontrados.length === 20
			? 'Se muestran los primeros 20 alumnos. Escribe más letras para acercarte.'
			: 'Alumnos encontrados: ' + encontrados.length + '.');
		if (encontrados.length) {
			encabezado(['Alumno', 'Carnet', 'Conversaciones', '']);
		}
		$tabla.find('tbody').append($.map(encontrados, function (encontrado) { return filaDeAlumno(encontrado)[0]; }));
	}

	function verConversaciones() {
		limpiar('Cargando...');
		$('#revision-otros').removeClass('hidden');
		pedir('alumnos/' + alumno.id, {}, function (chats) {
			encabezado(['Curso', 'Docente', 'Mensajes', 'Último', 'Revisiones', '']);
			$tabla.find('tbody').append($.map(chats, function (chat) { return filaDeChat(chat)[0]; }));
			$('#revision-resumen').text(chats.length
				? 'Conversaciones de ' + alumno.nombre + '.'
				: alumno.nombre + ' no tiene conversaciones con mensajes.');
		});
	}

	// Siempre con text(): un nombre, un motivo o un mensaje nunca se interpretan como HTML
	function filaDeAlumno(encontrado) {
		var $nombre = $('<td>').append($('<span class="font-w600">').text(encontrado.nombre));
		if (encontrado.de_baja) {
			$nombre.append(' ', $('<span class="label label-default">').text('De baja'));
		}
		return $('<tr>').append(
			$nombre,
			$('<td data-titulo="Carnet">').text(encontrado.carnet || 'Sin carnet'),
			$('<td data-titulo="Conversaciones">').text(encontrado.conversaciones),
			$('<td>').append(boton('Ver conversaciones', 'revision-ver', 'alumno', encontrado)
				.prop('disabled', encontrado.conversaciones === 0))
		);
	}

	function filaDeChat(chat) {
		var $revisiones = $('<td data-titulo="Revisiones">');
		$.each(chat.revisiones, function (i, hecha) {
			$revisiones.append($('<div class="app-revision">').append(
				$('<div class="font-w600">').text((hecha.quien || 'Cuenta borrada') + ', ' + hecha.fecha),
				$('<div>').text(hecha.motivo)
			).toggleClass('hidden', i > 0));
		});
		if (chat.revisiones.length > 1) {
			$revisiones.append($('<button type="button" class="btn btn-xs btn-default push-5-t revision-mas">')
				.text('Ver ' + (chat.revisiones.length - 1) + ' más'));
		}
		if (!chat.revisiones.length) {
			$revisiones.text('Nadie la revisó');
		}
		return $('<tr>').append(
			$('<td>').append(
				$('<div class="font-w600">').text(chat.curso),
				$('<div>').text(chat.grado + ', ' + chat.ciclo)
			),
			$('<td data-titulo="Docente">').text(chat.docente),
			$('<td data-titulo="Mensajes">').text(chat.mensajes),
			$('<td data-titulo="Último">').text(chat.ultimo),
			$revisiones,
			$('<td>').append(boton('Leer', 'revision-leer', 'chat', chat))
		);
	}

	function boton(texto, clase, nombre, dato) {
		return $('<button type="button" class="btn btn-xs btn-default">').addClass(clase).text(texto).data(nombre, dato);
	}

	function pedirMotivo(chat) {
		elegida = chat;
		$('#revision-modal-cual').text(chat.curso + ' (' + chat.grado + ', ' + chat.ciclo + '): '
			+ alumno.nombre + ' y ' + chat.docente + '.');
		$motivo.val('');
		mostrarError('');
		$('#revision-modal').modal('show');
	}

	function abrir() {
		var motivo = $.trim($motivo.val());
		var $abrir = $('#revision-abrir');
		if ($abrir.prop('disabled')) {
			return;
		}
		if (motivo.replace(/\s/g, '').length < $motivo.data('minimo')) {
			mostrarError('Escribe el motivo, con al menos ' + $motivo.data('minimo') + ' letras.');
			return;
		}
		mostrarError('');
		$abrir.button('loading');
		$.ajax({ url: RUTA + elegida.id, method: 'POST', dataType: 'json', data: { motivo: motivo } }).done(function (abierta) {
			$('#revision-modal').modal('hide');
			mostrarChat(abierta, motivo);
		}).fail(function (xhr) {
			mostrarError(mensajeDe(xhr));
		}).always(function () {
			$abrir.button('reset');
		});
	}

	function mostrarChat(abierta, motivo) {
		revision = abierta.revision;
		mensajes = [];
		cargando = false;
		$('#revision-chat-titulo').text(elegida.curso + ', ' + elegida.grado + ', ' + elegida.ciclo);
		$('#revision-chat-motivo').text('Revisión registrada: ' + motivo);
		$('#revision-chat-alumno').text(alumno.nombre);
		$('#revision-chat-docente').text(elegida.docente);
		$('#revision-lista').addClass('hidden');
		$('#revision-chat').removeClass('hidden');
		agregarAnteriores(abierta);
		$caja.focus();
	}

	function cerrarChat() {
		revision = null;
		mensajes = [];
		$mensajes.empty();
		$('#revision-chat').addClass('hidden');
		$('#revision-lista').removeClass('hidden');
	}

	function pedirSiEstaArriba() {
		if (revision !== null && quedanAnteriores && !cargando && $caja.scrollTop() < CERCA_DEL_INICIO) {
			verAnteriores();
		}
	}

	function verAnteriores() {
		var esta = revision;
		cargando = true;
		$('#revision-aviso').text('Cargando mensajes anteriores...');
		$.getJSON(RUTA + 'revisiones/' + esta + '/mensajes', { antes_de: mensajes[0].id }).done(function (pagina) {
			if (esta === revision) {
				cargando = false;
				agregarAnteriores(pagina);
			}
		}).fail(function (xhr) {
			if (esta === revision) {
				// Sigue en "cargando": solo vuelve a pedir con el botón, no con cada movimiento
				$('#revision-aviso').empty().append(
					$('<div class="text-danger">').text(mensajeDe(xhr)),
					$('<button type="button" class="btn btn-xs btn-default">').text('Reintentar')
				);
			}
		});
	}

	function agregarAnteriores(pagina) {
		var caja = $caja[0];
		var hastaAbajo = caja.scrollHeight - caja.scrollTop;
		var primeraVez = !mensajes.length;
		mensajes = pagina.mensajes.concat(mensajes);
		quedanAnteriores = pagina.hay_mas;
		dibujarMensajes();
		$('#revision-aviso').text(quedanAnteriores ? 'Sube para ver los anteriores' : 'Inicio de la conversación');
		// Empieza en el último; después, lo que se estaba leyendo no se mueve de lugar
		caja.scrollTop = primeraVez ? caja.scrollHeight : caja.scrollHeight - hastaAbajo;
		pedirSiEstaArriba();
	}

	function dibujarMensajes() {
		var anterior = null;
		$mensajes.empty().append($.map(mensajes, function (mensaje) {
			var dia = mensaje.fecha.split(' ')[0];
			var piezas = [];
			var cambiaDia = !anterior || anterior.fecha.split(' ')[0] !== dia;
			if (cambiaDia) {
				piezas.push($('<div class="app-chat-dia">').append($('<span>').text(diaLargo(dia)))[0]);
			}
			piezas.push(globo(mensaje, cambiaDia || anterior.de !== mensaje.de)[0]);
			anterior = mensaje;
			return piezas;
		}));
	}

	function globo(mensaje, empiezaGrupo) {
		var $globo = $('<div class="app-mensaje">').addClass('app-mensaje-' + mensaje.de).data('id', mensaje.id);
		if (empiezaGrupo) {
			$globo.addClass('app-mensaje-primero').append(
				$('<div class="app-mensaje-quien">').text(mensaje.de === 'alumno' ? alumno.nombre : elegida.docente)
			);
		}
		return $globo.append(
			$('<span class="app-mensaje-texto">').text(mensaje.texto),
			$('<span class="app-mensaje-hora">').text(mensaje.fecha.split(' ')[1])
		);
	}

	function diaLargo(dia) {
		var partes = dia.split('/');
		return parseInt(partes[0], 10) + ' de ' + MESES[partes[1] - 1] + ' de ' + partes[2];
	}

	function pedir(ruta, datos, alRecibir) {
		var esta = ++consulta;
		$.getJSON(RUTA + ruta, datos).done(function (respuesta) {
			if (esta === consulta) {
				alRecibir(respuesta);
			}
		}).fail(function (xhr) {
			if (esta === consulta) {
				limpiar('No se pudo consultar.');
				avisar(mensajeDe(xhr));
			}
		});
	}

	function limpiar(resumen) {
		consulta++;
		$tabla.find('thead, tbody').empty();
		$('#revision-resumen').text(resumen);
		$('#revision-otros').addClass('hidden');
	}

	function encabezado(titulos) {
		$tabla.find('thead').html($('<tr>').append($.map(titulos, function (titulo) {
			return $('<th>').text(titulo)[0];
		})));
	}

	function mostrarError(mensaje) {
		$('#revision-grupo-motivo').toggleClass('has-error', mensaje !== '');
		$('#revision-error').text(mensaje);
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

	function avisar(mensaje) {
		$.notify({ icon: 'fa fa-times', message: $('<i>').text(mensaje).html() }, { type: 'danger', z_index: 10000, delay: 5000 });
	}
});
