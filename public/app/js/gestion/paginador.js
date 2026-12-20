/**
 * Muestra una lista larga en una tabla, de 25 en 25. Lo usan Cobranza y Acceso a la app.
 * Solo dibuja: la lista completa la conserva cada pantalla, para que sus totales no dependan de la página.
 */
function crearPaginador($tabla, $controles) {
	var POR_PAGINA = 25;
	var lista = [];
	var filaDe = null;
	var pagina = 1;
	var $texto = $('<span class="app-paginas-texto">');
	var $anterior = boton('Anterior', -1);
	var $siguiente = boton('Siguiente', 1);

	$controles.empty().append($anterior, $texto, $siguiente);
	dibujar();

	function boton(texto, paso) {
		return $('<button type="button" class="btn btn-default">').text(texto).on('click', function () {
			pagina += paso;
			dibujar();
			$tabla.parent()[0].scrollIntoView();
		});
	}

	function dibujar() {
		var paginas = Math.max(1, Math.ceil(lista.length / POR_PAGINA));
		pagina = Math.min(Math.max(pagina, 1), paginas);
		var desde = (pagina - 1) * POR_PAGINA;
		var visibles = lista.slice(desde, desde + POR_PAGINA);

		$tabla.find('tbody').empty().append($.map(visibles, function (elemento, i) {
			return filaDe(elemento, desde + i)[0];
		}));
		$texto.text((desde + 1) + ' a ' + (desde + visibles.length) + ' de ' + lista.length);
		$anterior.prop('disabled', pagina === 1);
		$siguiente.prop('disabled', pagina === paginas);
		$controles.toggleClass('hidden', paginas === 1);
	}

	return {
		// fila(elemento, posicion) devuelve el <tr>. Sin paginaInicial empieza en la primera
		mostrar: function (nuevaLista, fila, paginaInicial) {
			lista = nuevaLista;
			filaDe = fila;
			pagina = paginaInicial || 1;
			dibujar();
		},
		pagina: function () { return pagina; }
	};
}
