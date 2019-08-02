$(document).ready(function() {
    uuidEditar = 0;
    uuidEliminar = 0;
    guardandoencargado = false;
    editandoencargado = false;
    eliminandoencargado = false;
    $(window).on('beforeunload', function(e) {
        if (guardandoencargado || editandoencargado || eliminandoencargado) {
            return "Se esta guardando, editando o eliminado un encargado, por favor permanezca en la página";
        }
    })
    datatable = function() {
        designtable = '#encargados-table';
        ajax = "paginate/encargados";
        ordering = true;
        columns = [{
            data: 'rownum',
            name: 'rownum',
            class: "text-center"
        }, {
            data: 'nombre_completo',
            name: 'nombre_completo',
            class: "font-w600"
        }, {
            data: 'telefonos',
            name: 'telefonos',
            class: "hidden-xs hidden-sm"
        }, {
            data: 'email',
            name: 'email',
            class: "hidden-xs hidden-sm hidden-md"
        }, {
            data: 'direccion',
            name: 'direccion',
            class: "hidden-xs hidden-sm"
        }, {
            data: 'action',
            name: 'action',
            class: "text-center",
            orderable: false,
            searchable: false
        }]
    }();
    $('#form-add-encargado').on('submit', guardar);

    function guardar(e) {
        e.preventDefault();
        if (!guardandoencargado) {
            $('#btn-guardar-encargado').button("loading");
            guardandoencargado = true;
            genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize(), function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-add-encargado").modal("hide");
                    $('#encargados-table').DataTable().ajax.reload();
                    $("#form-add-encargado")[0].reset();
                    $("#form-add-encargado").validate().resetForm();
                    $("#form-add-encargado").find('div').removeClass('has-error');
                    $('#form-add-encargado #municipio_id').val("").trigger('change');
                } else {
                    $.notify({
                        icon: "fa fa-times",
                        message: result.message
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
                $('#btn-guardar-encargado').button("reset");
                guardandoencargado = false;
            });
        } else {
            $.notify({
                icon: "fa fa-info",
                message: "Espere . Hay una petición procesandose."
            }, {
                type: "info",
                z_index: 10000,
                delay: 5000
            });
        }
    }
    $('#encargados-table').on('click', 'a.btn-editar', function(e) {
        uuidEditar = $(e.target).closest('a').data('idregistro');
        $("#form-edit-encargado")[0].reset();
        $("#form-edit-encargado").validate().resetForm();
        $("#form-edit-encargado").find('div').removeClass('has-error');
        genericAjax("GET", "ws/web/parent/" + uuidEditar, false, function(result) {
            if (result.result) {
                $.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $("#modal-edit-encargado").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit-encargado #" + index + "_edit").val(el);
                });
                $("#telefonos_edit").importTags(result.records.telefonos);
                $('#municipio_id_edit').val(result.records.municipio_id).trigger("change");
                if (result.records.genero == 0) $("#form-edit-encargado #femenino_edit").prop('checked', true);
                else if (result.records.genero == 1) $("#form-edit-encargado #masculino_edit").prop('checked', true);
                
                var students = result.records.students;
                
                if(students.length > 0){
                    var tr_student = '';
                    $.each(students, function(index,value){
                        tr_student += '<tr>';
                            tr_student += '<td style="width: 75%;">' + value.student.nombre_completo  + '</td>';
                            tr_student += '<td style="width: 25%;">' +  showPhones(value.student.phones) + '</td>';
                        tr_student += '</tr>';
                    });
                    $('#table-students-parent-on-modal tbody').html(tr_student);
                } else {
                    $('#table-students-parent-on-modal tbody').html('<tr><td colspan="5"><h3 class="text-center">No tiene ninguna estudiante asociado.</td></h3></tr>');
                }
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
        e.preventDefault();
    });
    $('#form-edit-encargado').on('submit', editar);

    function editar(e) {
        if (!editandoencargado) {
            e.preventDefault();
            $('#btn-editar-encargado').button("loading");
            editandoencargado = true;
            genericAjax($(this).attr("method"), $(this).attr("action") + "/" + uuidEditar, $(this).serialize(), function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-edit-encargado").modal("hide");
                    $('#encargados-table').DataTable().ajax.reload();
                } else {
                    $.notify({
                        icon: "fa fa-times",
                        message: result.message
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
                $('#btn-editar-encargado').button("reset");
                editandoencargado = false;
            });
        } else {
            $.notify({
                icon: "fa fa-info",
                message: "Espere . Hay una petición procesandose."
            }, {
                type: "info",
                z_index: 10000,
                delay: 5000
            });
        }
    }
    $('#encargados-table').on('click', 'a.btn-eliminar', function(e) {
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-encargado").modal("show");
    });
    $('#form-delete-encargado').on('submit', eliminar);

    function eliminar(e) {
        if (!eliminandoencargado) {
            e.preventDefault();
            $('#btn-eliminar').button("loading");
            eliminandoencargado = true;
            genericAjax($(this).attr("method"), $(this).attr("action") + "/" + uuidEliminar, $(this).serialize(), function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-delete-encargado").modal("hide");
                    $('#encargados-table').DataTable().ajax.reload();
                } else {
                    $.notify({
                        icon: "fa fa-times",
                        message: result.message
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
                $('#btn-eliminar').button("reset");
                eliminandoencargado = false;
            });
        } else {
            $.notify({
                icon: "fa fa-info",
                message: "Espere . Hay una petición procesandose."
            }, {
                type: "info",
                z_index: 10000,
                delay: 5000
            });
        }
    }
});