TotalRegistrosEnTablaReporte = 0;
var inProcess = false;

paginatornumeroseleccionado = 1;
App.initHelpers(['datepicker']);
$('#nivel').select2();


ConsultarCiclosActivos();
function ConsultarCiclosActivos() {
	$('#ciclo').html("");
	$.getJSON("ws/web/ciclosactivos", function (result) {
		if (result.result) {
			$(result.records)
			{
				var opt = '';
				$.each(result.records, function (indice, valor) {
					opt += '<option value=' + valor.id + '>' + valor.ciclo + '</option>';
				});
				$('#ciclo').html(opt);
				$('#ciclo').select2();
				ciclosAndNivel();
			}
		}
	})
}

$('#nivel').html('');
let optLevel = '';
gradeLevels.forEach(function (v, i) {
	optLevel += '<option value=' + (i + 1) + '>' + v + '</option>';
});
$('#nivel').append(optLevel);
$('#nivel').select2();

$('#ciclo, #nivel').on('change', ciclosAndNivel);

function ciclosAndNivel() {


	var idciclo = $('#ciclo').val();
	var nivelaplica = $('#nivel').val();

	$.getJSON("ws/web/grados-by-ciclo-nivel",
		{ idciclo: idciclo, nivelaplica: nivelaplica }, function (result) {

			if (result.result) {
				$.notify({ icon: "fa fa-times", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });

				fillGrados(result.records);
			} else {
				fillGrados(null)
				$.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
			}
		})
}

function fillGrados(datos) {
	var optgrad = '';
	if (datos != null) {
		$.each(datos, function (index, valor) {
			optgrad += '<option value=' + valor.id + '>' + valor.name + '</option>';
		});

	} else {
		optgrad += '<option value="0">Sin registro</option>';
	}
	$('#grado').html(optgrad);
	$('#grado').select2();
	fillPagos();
}



$('#grado').on('change', function () {
	fillPagos();
});

function fillPagos() {
	$('#pagos-asignados').html("");
	let grado = $('#grado').val();

	if (grado != 0) {
		$.getJSON("ws/web/consultarcargosxgrado/" + grado, function (result) {
			if (result.result) {
				$.each(result.records, function (index, value) {
					var content = '<div class="form-group">' +
						'<label class="css-input css-checkbox css-checkbox-success">' +
						'<input type="checkbox" name="cargo[]" value=' + value.id + ' checked=""><span></span>' + value.descripcion +
						'</label>' +
						'</div>';

					$('#pagos-asignados').append(content);
				});
			}
		});
	}
}

$('#btn-consultar').on('click', function () {
	let grado = $('#grado').val();
	if (grado != 0) {
		consultar($('#frm-consolidado').serialize());
	}
});

function consultar(datos) {

	if (!inProcess) {
		inProcess = true;
		var botonloading = $("#btn-consultar").button("loading");
		$('#btn-export-excel').attr("disabled", "");

		$.getJSON("reporte/reporteconsolidadocargos", datos, function (result) {
			if (result.result) {
				$.notify({ icon: "fa fa-times", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });

			} else {
				$.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
			}
		}).fail(avisarErrorDeReporte).always(function () {
			inProcess = false;
			botonloading.button("reset");
			$('#btn-export-excel').removeAttr("disabled");
		});
	}
	else {
		$.notify({ icon: "fa fa-times", message: "Informacion : Aun se esta procesando el reporte.." }, { type: "info", z_index: 10000, delay: 5000 });
	}

}



$('#btn-export-excel').on('click', function () {
	let grado = $('#grado').val();
	if (grado != 0) {
		window.location.href = "reporte/reporteexcelconsolidadocargos?" + $('#frm-consolidado').serialize();
	}
});