$(document).ready(function () {

    uuidEditar = 0;
    uuidEliminar = 0;
    guardandopago = false;
    editandopago = false;
    eliminandopago = false;

    $(window).on('beforeunload', function (e) {
        if (guardandopago || editandopago || eliminandopago) {
            return "Se esta guardando, editando o eliminado un pago, por favor permanezca en la página";
        }

    })



    datatable = function () {
        ajax = "paginate/cargos";
        designtable = '#cargos-table';
        ordering = true;
        columns = [
            { data: 'rownum', name: 'rownum', class: "text-center" },
            { data: 'descripconconnivel', name: 'descripconconnivel', class: "font-w600" },
            { data: 'colmonto', name: 'colmonto', class: 'hidden-xs' },
            { data: 'colaplica_becados', name: 'colaplica_becados', class: 'text-center hidden-xs hidden-sm', orderable: false, searchable: false },
            { data: 'action', name: 'action', class: "text-center", orderable: false, searchable: false }
        ]
    }();

    $('#form-add-cargo').on('submit', guardar);
    function guardar(e) {
        e.preventDefault();
        if (!guardandopago) {
            $('#btn-guardar').button("loading")
            guardandopago = true;
            var form = new FormData($(this)[0]);
            $.ajax({
                url: $(this).attr("action"),
                data: form,
                processData: false,
                contentType: false,
                type: $(this).attr("method"),
                success: function (result) {
                    if (result.result) {
                        $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                        $("#modal-add-cargo").modal("hide");
                        $('#cargos-table').DataTable().ajax.reload();
                        $("#form-add-cargo")[0].reset();
                        $("#form-add-cargo").validate().resetForm();
                        $("#form-add-cargo").find('div').removeClass('has-error');
                        $('#Contenidodinamicoaplica_becados').html("");
                        $('#Contenidodinamocoes_promocion').html("");
                        $('#contenidocheckboxescargodelestudiante').html("");
                        $('#Contenidodinamicoes_cargo').html("");
                        $('#contenidomesdepago').html("");

                        ContenidosDinamicosCambioDePromocion();
                    } else {
                        $.notify({ icon: "fa fa-check", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });

                    }
                    $('#btn-guardar').button("reset")
                    guardandopago = false;

                },
                error: function (err) {
                    console.error(err);
                },
                statusCode: {
                    422: function (xhr) {
                        var errors = $.parseJSON(xhr.responseText);
                        $.each(errors, function (key, value) {
                            jQuery.notify({ icon: "fa fa-times", title: 'Error ', message: value }, { type: "danger", z_index: 10000, delay: 5000 });
                        });
                    }
                },
                complete: function (xhr, status) {
                    console.log(status);
                }
            });
        } else {
            $.notify({ icon: "fa fa-info", message: "Espere . Hay una petición procesandose." }, { type: "info", z_index: 10000, delay: 5000 });
        }

    }


    $('#cargos-table').on('click', 'a.btn-editar', function (e) {
        uuidEditar = $(this).data('idregistro');
        $("#form-edit-cargo")[0].reset();
        $("#form-edit-cargo").validate().resetForm();
        $("#form-edit-cargo").find('div').removeClass('has-error');
        $('#Contenidodinamocoes_promocion_edit').hide();
        $('#Contenidodinamicoaplica_becados_edit').hide();
        $('#Contenidodinamicoes_cargo_edit').hide();
        $('#contenido_dinamico_aplicar_moratoria_edit').hide();



        $('#form-edit-cargo select #cargoossinpromo_edit').val("");

        $('#form-edit-cargo  #Contenidodinamicoes_cargo_edit #tipo_cargo_edit').val("").trigger('change');
        $('#form-edit-cargo #mes_pago_edit').val("").trigger("change");
        $('#form-edit-cargo #nivel_aplica_edit').val("").trigger("change");
        $('#form-edit-cargo select #cargoossinpromo_edit').val("").trigger("change")
        $('#form-edit-cargo #dia_vencimiento_pago_edit').val("").trigger("change")
        $('#form-edit-cargo #frecuencia_moratoria_edit').val("").trigger("change")
        $('#descripcion_pago').html("");

        $('.contenidoocultosiespromocion').show();
        $('.contenidoocultosinoespromocion').show();

        genericAjax("GET", "crud/cargos/" + uuidEditar, false, function (result) {
            if (result.result) {
                $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                $("#modal-edit-cargo").modal('show');

                $('#descripcion_pago').html(result.records.descripcion + ' ' + ConvertirNiveles(result.records.nivel_aplica));
                $('#form-edit-cargo #descripcion_edit').val(result.records.descripcion)
                $('#form-edit-cargo #monto_edit').val(result.records.monto);
                $('#form-edit-cargo #mes_pago_edit').val(result.records.mes_pago).trigger("change");
                $('#form-edit-cargo #nivel_aplica_edit').val(result.records.nivel_aplica).trigger("change");



                if (result.records.aplica_becados == 1) {
                    $('#form-edit-cargo #aplica_becados_edit').attr("checked", false)
                    $('#form-edit-cargo #aplica_becados_edit').click();
                    $('#form-edit-cargo #monto_becado_edit').val(result.records.monto_becado);

                } else {
                    $('#aplica_becados_edit').prop("checked", false)
                }
                if (result.records.es_promocion == 1) {
                    $('#form-edit-cargo #es_promocion_edit').prop("checked", false);
                    $('#form-edit-cargo #es_promocion_edit').click();
                    $('#form-edit-cargo #fecha_inicia_promo_edit').val(result.records.fecha_inicia_promo);
                    $('#form-edit-cargo #fecha_fin_promo_edit').val(result.records.fecha_fin_promo);
                    $('#form-edit-cargo #cargoossinpromo_edit').val(result.records.id_cargo_sin_promo).trigger("change")
                }
                else {
                    $('#form-edit-cargo #es_promocion_edit').prop("checked", false);

                }

                if (result.records.aplicar_moratoria == 1) {
                    $('#form-edit-cargo #aplicar_moratoria_edit').prop("checked", false);
                    $('#form-edit-cargo #aplicar_moratoria_edit').click();
                    $("#form-edit-cargo #dia_vencimiento_pago_edit").html("");
                    let days = everyDayOfMonth( result.records.mes_pago );
                    let optDay = '';
                    days.forEach(function (v, i) {
                        optDay += '<option value=' + v + '>' + v + '</option>';
                    });
                    $('#form-edit-cargo #dia_vencimiento_pago_edit').append(optDay);
                    $('#form-edit-cargo #dia_vencimiento_pago_edit').select2();

                    $('#form-edit-cargo #dia_vencimiento_pago_edit').val(result.records.dia_vencimiento_pago).trigger("change")
                    $('#form-edit-cargo #frecuencia_moratoria_edit').val(result.records.frecuencia_moratoria).trigger("change")
                    $('#form-edit-cargo #monto_frecuencia_edit').val(result.records.monto_frecuencia);

                } else {
                    $('#form-edit-cargo #aplicar_moratoria_edit').prop("checked", false);
                }

                if (result.records.es_cargo == 1) {
                    $('#form-edit-cargo #es_cargo_edit').val(result.records.es_cargo).prop("checked", false);
                    $('#form-edit-cargo #es_cargo_edit').click();
                    $('#form-edit-cargo #tipo_cargo_edit').val(result.records.tipo_cargo).trigger('change');
                }
                result.records.activo == 1 ? $('#form-edit-cargo #activo_edit').prop("checked", true) : $('#form-edit-cargo #activo_edit').prop("checked", false);

                if (result.records.es_promocion == 1) {
                    $('.contenidoocultosiespromocion').hide();
                }
                else {
                    $('.contenidoocultosinoespromocion').hide();
                }

            }
            else {
                $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
            }
        });
        e.preventDefault();
    });


    $('#form-edit-cargo').on('submit', editar);
    function editar(e) {
        console.log($(this).serialize());
        e.preventDefault();
        if (!editandopago) {
            $('#btn-editar').button("loading");
            editandopago = true;
            genericAjax($(this).attr("method"), $(this).attr("action") + "/" + uuidEditar, $(this).serialize(), function (result) {
                if (result.result) {

                    $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                    $("#modal-edit-cargo").modal("hide");
                    $('#cargos-table').DataTable().ajax.reload();
                } else {
                    $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
                }
                $('#btn-editar').button("reset");
                editandopago = false;
            });
        } else {
            $.notify({ icon: "fa fa-info", message: "Espere . Hay una petición procesandose." }, { type: "info", z_index: 10000, delay: 5000 });
        }
    }

    $('#cargos-table').on('click', 'a.btn-eliminar', function (e) {
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-cargo").modal("show");
    });

    $('#form-delete-cargo').on('submit', eliminar);
    function eliminar(e) {
        e.preventDefault();
        if (!eliminandopago) {
            $('#btn-eliminar').button("loading");
            eliminandopago = true;
            genericAjax($(this).attr("method"), $(this).attr("action") + "/" + uuidEliminar, $(this).serialize(), function (result) {
                if (result.result) {
                    $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                    $("#modal-delete-cargo").modal("hide");
                    $('#cargos-table').DataTable().ajax.reload();
                }
                else {
                    $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
                }
                $('#btn-eliminar').button("reset");
                eliminandopago = false;
            });
        } else {
            $.notify({ icon: "fa fa-info", message: "Espere . Hay una petición procesandose." }, { type: "info", z_index: 10000, delay: 5000 });
        }
    }
});