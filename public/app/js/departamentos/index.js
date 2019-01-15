$(document).ready(function() {
    uuidEditar = 0;
    uuidEliminar = 0;
    datatable = function() {
        ajax = "paginate/departamentos";
        designtable = '#departamentos-table';
        ordering = true;
        columns = [{
            data: 'rownum',
            name: 'rownum',
            class: "text-center"
        }, {
            data: 'nombre',
            name: 'nombre',
            class: "font-w600"
        }, {
            data: 'action',
            name: 'action',
            class: "text-center",
            orderable: false,
            searchable: false
        }]
    }();
    $('#form-add-departamento').on('submit', guardar);

    function guardar(e) {
        e.preventDefault();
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
                $('#modal-add-departamento').modal("hide");
                $('#departamentos-table').DataTable().ajax.reload();
                $('#form-add-departamento')[0].reset();
                $("#form-add-departamento").validate().resetForm();
                $("#form-add-departamento").find('div').removeClass('has-error');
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
        })
    }
    $('#departamentos-table').on('click', 'a.btn-editar', function(e) {
        uuidEditar = $(this).data('idregistro');
        $("#form-edit-departamento")[0].reset();
        $("#form-edit-departamento").validate().resetForm();
        $("#form-edit-departamento").find('div').removeClass('has-error');
        genericAjax("GET", "crud/departamentos/" + uuidEditar, false, function(result) {
            if (result.result) {
                $.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $("#modal-edit-departamento").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit-departamento #" + index + "_edit").val(el);
                });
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
    });
    $('#form-edit-departamento').on('submit', editar);

    function editar(e) {
        e.preventDefault();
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
                $("#modal-edit-departamento").modal("hide");
                $('#departamentos-table').DataTable().ajax.reload();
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
    }
    $('#departamentos-table').on('click', 'a.btn-eliminar', function(e) {
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-departamento").modal("show");
    });
    $('#form-delete-departamento').on('submit', eliminar);

    function eliminar(e) {
        e.preventDefault();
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
                $("#modal-delete-departamento").modal("hide");
                $('#departamentos-table').DataTable().ajax.reload();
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
    }
});