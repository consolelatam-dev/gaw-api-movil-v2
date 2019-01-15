$(document).ready(function() {
    uuidEditar = 0;
    uuidEliminar = 0;
    datatable = function() {
        ajax = "paginate/municipios";
        designtable = '#municipios-table';
        ordering = true;
        columns = [{
            data: 'rownum',
            name: 'rownum',
            class: "text-center"
        }, {
            data: 'descripcion',
            name: 'descripcion',
            class: "font-w600"
        }, {
            data: 'action',
            name: 'action',
            class: "text-center",
            orderable: false,
            searchable: false
        }]
    }();
    $('#form-add-municipio').on('submit', guardar);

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
                $('#modal-add-municipio').modal("hide");
                $('#municipios-table').DataTable().ajax.reload();
                $('#form-add-municipio')[0].reset();
                $("#form-add-municipio").validate().resetForm();
                $("#form-add-municipio").find('div').removeClass('has-error');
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
    $('#municipios-table').on('click', 'a.btn-editar', function(e) {
        uuidEditar = $(this).data('idregistro');
        $("#form-edit-municipio")[0].reset();
        $("#form-edit-municipio").validate().resetForm();
        $("#form-edit-municipio").find('div').removeClass('has-error');
        genericAjax("GET", "crud/municipios/" + uuidEditar, false, function(result) {
            if (result.result) {
                $.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $("#modal-edit-municipio").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit-municipio #" + index + "_edit").val(el);
                });
                $('#departamento_id_edit').val(result.records.departamento_id).trigger("change");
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
    $('#form-edit-municipio').on('submit', editar);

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
                $("#modal-edit-municipio").modal("hide");
                $('#municipios-table').DataTable().ajax.reload();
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
    $('#municipios-table').on('click', 'a.btn-eliminar', function(e) {
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-municipio").modal("show");
    });
    $('#form-delete-municipio').on('submit', eliminar);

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
                $("#modal-delete-municipio").modal("hide");
                $('#municipios-table').DataTable().ajax.reload();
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