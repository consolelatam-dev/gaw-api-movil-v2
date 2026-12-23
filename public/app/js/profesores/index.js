$(document).ready(function() {
    uuidEditar = 0;
    uuidEliminar = 0;
    guardandodocente = false;
    editandodocente = false;
    eliminandodocente = false;
    $(window).on('beforeunload', function(e) {
        if (guardandodocente || editandodocente || eliminandodocente) {
            return "Se esta guardando, editando o eliminado un docente, por favor permanezca en la página";
        }
    })
    datatable = function() {
        ajax = "paginate/profesores";
        designtable = '#profesores-table';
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
            class: "text-center ",
            orderable: false,
            searchable: false
        }]
    }();
    $('#form-add-profesor').on('submit', guardar);

    function guardar(e) {
        e.preventDefault();
        if (!guardandodocente) {
            $('#btn-guardar').button("loading");
            guardandodocente = true;
            genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize(), function(result) {
                if (result.result) {
                    jQuery.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-add-profesor").modal("hide");
                    $('#profesores-table').DataTable().ajax.reload();
                    $("#form-add-profesor")[0].reset();
                    $("#form-add-profesor").validate().resetForm();
                    $("#form-add-profesor").find('div').removeClass('has-error');
                } else {
                    jQuery.notify({
                        icon: "fa fa-times",
                        message: result.message
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
                $('#btn-guardar').button("reset");
                guardandodocente = false;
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
    $('#profesores-table').on('click', 'a.btn-editar', function(e) {
        uuidEditar = $(this).data('idregistro');
        $("#form-edit-profesor")[0].reset();
        $("#form-edit-profesor").validate().resetForm();
        $("#form-edit-profesor").find('div').removeClass('has-error');
        genericAjax("GET", "crud/users/" + uuidEditar, false, function(result) {
            if (result.result) {
                jQuery.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $("#modal-edit-profesor").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit-profesor #" + index + "_edit").val(el);
                });
                $('#form-edit-profesor #municipio_idEditar').val(result.records.municipio_id).trigger("change");
                result.records.genero == 1 ? $('#form-edit-profesor #Genero_edit_masculino').prop("checked", true) : $('#form-edit-profesor #Genero_edit_femenino').prop('checked', true);
                result.records.disciplina_tempt == 1 ? $('#form-edit-profesor #Editar-editar_disciplina_tempt').prop("checked", true) : $('#form-edit-profesor #Editar-editar_disciplina_tempt').prop("checked", false);
            } else {
                jQuery.notify({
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
    $('#form-edit-profesor').on('submit', editar);

    function editar(e) {
        e.preventDefault();
        if (!editandodocente) {
            $('#btn-editar').button("loading");
            editandodocente = true;
            genericAjax($(this).attr("method"), $(this).attr("action") + "/" + uuidEditar, $(this).serialize(), function(result) {
                if (result.result) {
                    jQuery.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-edit-profesor").modal("hide");
                    $('#profesores-table').DataTable().ajax.reload();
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
                $('#btn-editar').button("reset");
                editandodocente = false;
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
    $('#profesores-table').on('click', 'a.btn-eliminar', function(e) {
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-profesor").modal("show");
    });
    $('#form-delete-profesor').on('submit', eliminar);

    function eliminar(e) {
        e.preventDefault();
        if (!eliminandodocente) {
            $('#btn-eliminar').button("loading");
            eliminandodocente = true;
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
                    $("#modal-delete-profesor").modal("hide");
                    $('#profesores-table').DataTable().ajax.reload();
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
                eliminandodocente = false;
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
