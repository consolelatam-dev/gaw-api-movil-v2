$(document).ready(function() {
    uuidEditar = 0;
    uuidEliminar = 0;
    guardandoadmin = false;
    editandoadmin = false;
    eliminandoadmin = false;
    $(window).on('beforeunload', function(e) {
        if (guardandoadmin || editandoadmin || eliminandoadmin) {
            return "Se esta guardando, editando o eliminado un administrador, por favor permanezca en la página";
        }
    })
    datatable = function() {
        ajax = 'paginate/admin';
        designtable = '#admin-table';
        ordering = true;
        //jsonpositionorder = [1,"asc"];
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
    $("#admin-table").on('click', 'a.btn-editar', function(e) {
        uuidEditar = $(e.target).closest('a').data('idregistro');
        $("#form-edit")[0].reset();
        $("#form-edit").validate().resetForm();
        $("#form-edit").find('div').removeClass('has-error');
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
                $("#modal-edit").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit #" + index).val(el);
                });
                $('#municipio_id_edit_administrador').val(result.records.municipio_id).trigger("change");
                if (result.records.genero == 0) $("#form-edit #femenino").prop('checked', true);
                else if (result.records.genero == 1) $("#form-edit #masculino").prop('checked', true);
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
    $("#admin-table").on('click', 'a.btn-eliminar', function(e) {
        uuidEliminar = $(e.target).closest('a').data('idregistro');
        $("#modal-delete").modal("show");
        e.preventDefault();
    });
    $("#btn-guardar").on('click', guardar);
    $("#btn-editar").on('click', editar);
    $("#btn-eliminar").on('click', eliminar);

    function guardar(e) {
        e.preventDefault();
        if (!guardandoadmin) {
            $('#btn-guardar').button("loading");
            guardandoadmin = true;
            genericAjax("POST", "ws/web/registrarusuariosistema", $("#form-add").serialize() + "&role=1", function(result) {
                if (result.result) {
                    jQuery.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-add").modal("hide");
                    $('#admin-table').DataTable().ajax.reload();
                    $("#form-add")[0].reset();
                    $("#form-add").validate().resetForm();
                    $("#form-add").find('div').removeClass('has-error');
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
                guardandoadmin = false;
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

    function editar(e) {
        e.preventDefault();
        if (!editandoadmin) {
            $('#btn-editar').button("loading");
            guardandoadmin = true;
            genericAjax("PUT", "crud/users/" + uuidEditar, $("#form-edit").serialize(), function(result) {
                if (result.result) {
                    jQuery.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-edit").modal("hide");
                    $('#admin-table').DataTable().ajax.reload();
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
                $('#btn-editar').button("reset");
                guardandoadmin = false;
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

    function eliminar(e) {
        e.preventDefault();
        if (!eliminandoadmin) {
            $('#btn-eliminar').button("loading");
            eliminandoadmin = true;
            genericAjax("DELETE", "crud/users/" + uuidEliminar, $("#form-delete").serialize(), function(result) {
                if (result.result) {
                    jQuery.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-delete").modal("hide");
                    $('#admin-table').DataTable().ajax.reload();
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
                $('#btn-eliminar').button("reset");
                eliminandoadmin = false;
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