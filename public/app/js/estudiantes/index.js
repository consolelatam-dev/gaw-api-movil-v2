$(document).ready(function() {
    $(window).on('beforeunload', function(e) {
        if (guardandoestudiante) {
            return "Se esta guardando un estudiante, por favor permatezca en la pagina";
        } else if (editandoestudiante) {
            return "Se esta editando un estudiante, por favor permanezca en la pagina";
        } else if (eliminandoestudiante) {
            return "se esta eliminando un estudiante, por favor permanezca en la pagina";
        }
    })
    uuiEditar = 0;
    uuiEliminar = 0;
    guardandoestudiante = false;
    editandoestudiante = false;
    eliminandoestudiante = false;
    datatable = function() {
        designtable = '#estudiantes-table';
        ajax = "paginate/estudiantes";
        ordering = true;
        //jsonpositionorder = [];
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
    $('#form-add-estudiante').on('submit', guardar);

    function guardar(e) {
        e.preventDefault();
        if (!guardandoestudiante) {
            $('#btn-guardar-estudiante').button("loading");
            guardandoestudiante = true;
            genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize() + "&role=5", function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-add-estudiante").modal("hide");
                    $('#estudiantes-table').DataTable().ajax.reload();
                    $("#form-add-estudiante")[0].reset();
                    $("#form-add-estudiante").validate().resetForm();
                    $("#form-add-estudiante").find('div').removeClass('has-error');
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
                $('#btn-guardar-estudiante').button("reset");
                guardandoestudiante = false;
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
    $('#estudiantes-table').on('click', 'a.btn-editar', function(e) {
        uuiEditar = $(e.target).closest('a').data('idregistro');
        $("#form-edit-estudiante")[0].reset();
        $("#form-edit-estudiante").validate().resetForm();
        $("#form-edit-estudiante").find('div').removeClass('has-error');
        genericAjax("GET", "ws/web/student/" + uuiEditar, false, function(result) {
            if (result.result) {
                jQuery.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $("#modal-edit-estudiante").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit-estudiante #" + index + "_edit_estudiante").val(el);
                });
                $("#telefonos_edit_estudiante").importTags(result.records.telefonos);
                $('#foto-Estudiante').attr("src", result.records.path_profile);
                $('#municipio_id_edit_estudiante').val(result.records.municipio_id).trigger("change");
                result.records.genero == 1 ? $('#masculino_edit_estudiante').prop("checked", true) : $('#femenino_edit_estudiante').prop("checked", true);
                
                var parents = result.records.parents;
                
                if(parents.length > 0){
                    var tr_parents = '';
                    $.each(parents, function(index,value){
                        tr_parents += '<tr>';
                            tr_parents += '<td style="width: 25%;">' + value.parent.nombre_completo  + '</td>';
                            tr_parents += '<td style="width: 25%;">' +  showPhones(value.parent.phones) + '</td>';
                            tr_parents += '<td class="hidden-xs" style="width: 20%;">' + value.relationship + '</td>';
                            tr_parents += '<td class="hidden-xs" style="width: 30%;">' + value.observaciones + '</td>';
                        tr_parents += '</tr>';
                    });
                    $('#table-parents-student-on-modal tbody').html(tr_parents);
                } else {
                    $('#table-parents-student-on-modal tbody').html('<tr><td colspan="5"><h3 class="text-center">No tiene ninguna familiar asociado.</td></h3></tr>');
                }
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
    $('#form-edit-estudiante').on('submit', editar);

    function editar(e) {
        $('#btn-editar-estudiante').button("loading");
        editandoestudiante = true;
        e.preventDefault();
        var form = new FormData($(this)[0]);
        $.ajax({
            url: $(this).attr("action") + "/" + uuiEditar,
            data: form,
            processData: false,
            contentType: false,
            type: "POST",
            success: function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-edit-estudiante").modal("hide");
                    $('#estudiantes-table').DataTable().ajax.reload();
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
                $('#btn-editar-estudiante').button("reset");
                editandoestudiante = false;
            },
            error: function(err) {
                $('#btn-editar-estudiante').button("reset");
                editandoestudiante = false;
                console.error(err);
            }
        });
    }
    $('#estudiantes-table').on('click', 'a.btn-eliminar', function(e) {
        uuiEliminar = $(this).data('idregistro');
        $("#modal-delete-estudiante").modal("show");
        e.preventDefault();
    });
    $('#form-delete-estudiante').on('submit', eliminar);

    function eliminar(e) {
        if (!eliminandoestudiante) {
            $('#btn-delete').button("loading");
            eliminandoestudiante = true;
            genericAjax($(this).attr("method"), $(this).attr("action") + "/" + uuiEliminar, $(this).serialize(), function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-delete-estudiante").modal("hide");
                    $('#estudiantes-table').DataTable().ajax.reload();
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
                $('#btn-delete').button("reset");
                eliminandoestudiante = false;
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
        e.preventDefault();
    }

    $('#estudiantes-table').on('click', 'a.btn-cambiar-contrasena', function(e) {
        userEmail = $(this).data('useremail');
        $("#modal-cambiar-contrasena").modal("show");
        
        if (userEmail.length === 0) {
            $("#btn-cambiar-contrasena").attr('disabled', 'disabled');
            $("#main-text").text("No se puede generar la contraseña, es necesario un correo");
            $("#email_recuperacion").text("");
        } else {
            $("#btn-cambiar-contrasena").removeAttr('disabled');
            $("#main-text").text("La nueva contraseña se enviará al siguiente correo.");
            $("#email_recuperacion").text(userEmail);
        }
        e.preventDefault();
    });

    $("#btn-cambiar-contrasena").on('click', function (e) {
        e.preventDefault();
        $("#btn-cambiar-contrasena").attr('disabled', 'disabled');

        $.ajax({
            type: "POST",
            url: "api/config/solicitarpassword",
            dataType: "json",
            data: {'email_recuperacion': $("#email_recuperacion").text()},
            success:
                function (result) {
                    if (result.result) {
                        $("#email_recuperacion").text("");
                        $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                    }
                    else {
                        $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
                    }
                    $("#modal-cambiar-contrasena").modal("hide");
                    $("btn-cambiar-contrasena").removeAttr('disabled');
                },
            error:
                function (err) {
                    console.error(err);
                    $("#modal-cambiar-contrasena").modal("hide");
                    $("btn-cambiar-contrasena").removeAttr('disabled');
                },
            statusCode:
            {
                422: function (xhr) {
                    var errors = $.parseJSON(xhr.responseText);
                    $.each(errors, function (key, value) {
                        $.notify({ icon: "fa fa-times", message: value }, { type: "danger", z_index: 10000, delay: 5000 });
                    });
                }
            }
        });
    });
});