$(document).ready(function() {

    jsonListParent = [];
    processRunning = false;
    uuidParentEdit = '';

    $(window).on('beforeunload', function(e) {
        if(processRunning){
            return "Espere un momento hay un proceso ejecutandose.";
        }
    })

    $('.btn-add-parent').on('click', function(e){
        $('#container-search-parent').hide();
        $("#container-add-parent").show();
    });

    $('#btn-close-frm-parent').on('click', function(e){
        $('#container-search-parent').show();
        $("#container-add-parent").hide();
    });

    $('#search').focus();
    $('#search').on('change', function(e){
        e.preventDefault();
        searchParent($('#search').val());
    });

    $('#btn-search-parent').on('click', function(e) {
        e.preventDefault();
        searchParent($('#search').val());
    });

    $("#btn-save-data-parent").on('click', saveNewParent );

    $("#btn-save-inscription").on('click', saveStudentAndInscription);

    function searchParent(query){
        var spinner = new Spinner().spin()
        $('#list-parents-searched tbody').html(spinner.el)
        $.get("paginate/encargadoInscripcion?search="+query, function(result) {
            if (result.result) {
                InnerHtmlEstudiantes(result.records);
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
                $('#list-parents-searched tbody').html("")
            }
        });
    }

    var InnerHtmlEstudiantes = function(data) {
        $('#list-parents-searched tbody').html("")
        if (data.length > 0) {
            var innerhtml = "";
            $.each(data, function(index, value) {
                innerhtml += '<tr>';
                innerhtml += '<td style="width:40%;">' + value.nombrecompleto + '</td>';
                innerhtml += '<td style="width:20%;">' + value.telefonos + '</td>';
                innerhtml += '<td style="width:20%;">' + value.cui + '</td>';
                innerhtml += '<td style="width:10%;">' + value.chooseManager + '</td>';
                innerhtml += '<td style="width:10%;">' + value.btnEdit + '</td>';
                innerhtml += '</tr>';
            })
            $('#list-parents-searched tbody').html(innerhtml);
        }
    }

    $("#list-parents-searched").on('change','.parent-selected', function(){
        if ($(this).is(":checked")) {
            AddParentListTemp($(this).data("uuid"),$(this).data("name"),$(this).data("cui"),( $(this).data("gender") ? 1 : 2));
        } else {
            delParentListTemp($(this).data('uuid'));
        }
    });

    $("#list-parents-searched").on('click','.btn-edit-parent', function(e){
        uuidParentEdit = $(e.target).closest('a').data('uuid');
        loadFormDataParent(uuidParentEdit);
        e.preventDefault();    
    });

    function AddParentListTemp(uuid, name, cui, gender){
        if(!existParentOnListTemp(uuid)){
            fillListParentsJson(uuid, name, cui, gender, true);
        } else {
            $.notify({
                icon: "fa fa-warning",
                message: "El encargado ya esta seleccionado."
            }, {
                type: "warning",
                z_index: 10000,
                delay: 5000
            });
        }
    }

    function existParentOnListTemp(uuid){
        var result = false;
        if (!emptyListParentsTemp()) {
            $.each($('#table-parents-selected tbody tr'), function(index, value) {
                if($(this).data("uuid") === uuid){
                    result = true;
                    return;
                }
                //result = ($(this).data("uuid") === uuid);
            });
        } 
        return result;
    }

    function emptyListParentsTemp(){
        return $("#table-parents-selected tbody tr").length === 0;
    }

    function addItemToListParentTemp(uuid, name, cui, relationship, isManager){
        $('#relationship-parent-'+uuid).val("");
        var addtr = "<tr data-uuid='"+uuid+"' id='uuid"+uuid+"' class='row-parents-selected'>";
        addtr += "<td style='width: 25%;'>" + name + "</td>";
        addtr += "<td style='width: 25%;'>" + cui + "</td>";
        addtr += "<td style='width: 20%;'><div class='form-material success-material'><select class='form-control selected-relationship' data-placeholder='Seleccione' data-uuid='"+uuid+"' name='relationship-parent' id='relationship-parent-"+uuid+"' style='width:100%' ><option value='0'>Seleccione</option><option value='1'>Padre</option><option value='2'>Madre</option><option value='3'>Hermano(a)</option><option value='4'>Tio(a)</option><option value='5'>Primo(a)</option><option value='6'>Abuelo(a)</option><option value='7'>Tutor(a)</option></select></div></td>";
        addtr += "<td style='width: 20%;'><label class='css-input css-checkbox css-checkbox-lg css-checkbox-success' style='margin-left: 30%;'><input type='checkbox' class='is-manager' id='is-manager-"+uuid+"' data-uuid='"+uuid+"' checked='"+isManager+"'><span></span><label></td>";
        addtr += "<td style='width: 10%;'><a class='btn btn-xs btn-danger btn-delete-parent-from-list-temp' data-uuid='" + uuid + "'><i class='fa fa-trash'></i></a></td>";
        addtr += "</tr>";
        $('#table-parents-selected tbody').append(addtr);
        $('#relationship-parent-'+uuid).val(relationship).trigger("change");
        showBtnCleanListParentSelected();
    }

    function fillListParentsJson(uuid, name, cui, relationship, isManager){
        jsonListParent.push({
            uuid: uuid,
            name: name,
            cui: cui,
            relationship: parseInt(relationship),
            isManager: isManager
        });
        fillTableParentSelected();
    }

    function existElementOnListJson(uuid){
        var result = false;
        if (!emptyJsonListParent()) {
            $.each(jsonListParent, function(index, val){
                if(val.uuid === uuid){
                    result = true;
                }
            });
        } 
        return result;
    }

    function emptyJsonListParent(){
        return !jsonListParent.length;
    }

    function fillTableParentSelected(){
        $('#table-parents-selected tbody').html("");
        $.each(jsonListParent, function(index, val){
            addItemToListParentTemp(val.uuid, val.name, val.cui, val.relationship, val.isManager);
        });
    }

    function showBtnCleanListParentSelected(){
        if(emptyListParentsTemp()){
            $('#table-parents-selected tfoot').hide();
        } else {
            $('#table-parents-selected tfoot').show();
        }
    }

    $('#table-parents-selected').on('change','.selected-relationship', function(){
        for(var i = 0; i < jsonListParent.length; i++){
            if($(this).data("uuid") === jsonListParent[i].uuid){
                jsonListParent[i].relationship = parseInt($('#relationship-parent-'+$(this).data("uuid")).val());
            }
        }
    })
    

    $('#table-parents-selected').on('change', '.is-manager', function() {
        if ($(this).is(":checked")) {
            selectedIsManager($(this).data("uuid"));
        } else {
            deselectedIsManager($(this).data("uuid"));
        }
    });

    function selectedIsManager(uuid){
        for(var i = 0; i < jsonListParent.length; i++){
            if(uuid === jsonListParent[i].uuid){
                jsonListParent[i].isManager = true;
            }
        }
    }

    function deselectedIsManager(uuid){
        for(var i = 0; i < jsonListParent.length; i++){
            if(uuid === jsonListParent[i].uuid){
                jsonListParent[i].isManager = false;
            }
        }
    }

    $('#table-parents-selected').on('click', '.btn-delete-parent-from-list-temp', function() {
        delParentListTemp($(this).data('uuid'));
    });

    $("#btn-clean-list-parents-selected").on('click', function(){
        $('#table-parents-selected tbody .row-parents-selected').each(function() {
            delParentListTemp($(this).data('uuid'));
            searchParent($('#search').val());
        });
    });

    function delParentListTemp(uuid){
        if ($('#uuid' + uuid).remove()) {
            var listParentJsonTemp = '';
            listParentJsonTemp = jsonListParent.filter(function(values) {
                return values.uuid != uuid;
            });
            jsonListParent = listParentJsonTemp;
        }
        showBtnCleanListParentSelected();
    }
    
    function loadFormDataParent(uuid){
        resetForm("#form-edit-parent");
        validateResetForm("#form-edit-parent");
        findDivRemoveClassErrorForm("#form-edit-parent");        
        genericAjax("GET", "crud/users/" + uuid, false, function(result) {
            if (result.result) {
                $.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $("#modal-edit-parent").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit-parent #" + index + "-edit-parent").val(el);
                });
                $("#telefonos-edit-parent").importTags(result.records.telefonos);
                $('#municipio_id-edit-parent').val(result.records.municipio_id).trigger("change");
                if (result.records.genero == 0) $("#form-edit-parent #femenino-edit-parent").prop('checked', true);
                else if (result.records.genero == 1) $("#form-edit-parent #masculino-edit-parent").prop('checked', true);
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

    function resetForm(form){
        $(form)[0].reset();
    }

    function validateResetForm(form){
        $(form).validate().resetForm();
    }

    function findDivRemoveClassErrorForm(form){
        $(form).find('div').removeClass('has-error');
    }

    $("#btn-edit-parent").on('click', editFormDataParent );

    function editFormDataParent(e) {
        if (!processRunning) {
            e.preventDefault();
            $('#modal-edit-parent #btn-edit-parent').button("loading");
            processRunning = true;
            genericAjax("PUT", "crud/users/"+uuidParentEdit, $("#form-edit-parent").serialize(), function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-edit-parent").modal("hide");
                    if(existElementOnListJson(result.records.idhash)){
                        delParentListTemp(result.records.idhash);
                        AddParentListTemp(result.records.idhash, result.records.nombrecompleto, result.records.cui,(result.records.genero ? 1 : 2));
                    }
                    searchParent($('#search').val());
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
                $('#modal-edit-parent #btn-edit-parent').button("reset");
                processRunning = false;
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

    

    function saveNewParent(e){
        if (!processRunning) {
            e.preventDefault();
            $('#btn-save-data-parent').button("loading");
            processRunning = true;
            genericAjax("POST", "ws/web/registroencargado", $("#form-add-parent").serialize(), function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $('#form-add-parent #municipio-id-add-parent').val("").trigger('change');
                    resetForm("#form-add-parent");
                    validateResetForm("#form-add-parent");
                    findDivRemoveClassErrorForm("#form-add-parent");
                    $('#container-search-parent').show();
                    $("#container-add-parent").hide();
                    $('#search').val(result.records.last_name);
                    AddParentListTemp(result.records.idhash, result.records.nombrecompleto, result.records.cui, (result.records.genero ? 1 : 2));
                    searchParent(result.records.last_name);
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
                $('#btn-save-data-parent').button("reset");
                processRunning = false;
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

    function saveStudentAndInscription(e){
        console.log($("#form-add-student").serialize()+"&"+$("#form-add-inscription").serialize()+"&parents="+JSON.stringify(jsonListParent));
        if (!processRunning) {
            e.preventDefault();
            $('#btn-save-inscription').button("loading");
            processRunning = true;
            genericAjax("POST", "ws/web/new-student-and-inscription", $("#form-add-student").serialize()+"&"+$("#form-add-inscription").serialize()+"&parents="+JSON.stringify(jsonListParent), function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    showDataStudent(result.records);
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
                $('#btn-save-inscription').button("reset");
                processRunning = false;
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

    function showDataStudent(inscripcion) {
        console.log(inscripcion);
        var boletainscripciongrado = "#boleta-inscripcion-grado-";
        var boletainscripcionestudiante = "#boleta-inscripcion-estudiante-primera-";
        var boletainscripcionencargado = "#boleta-inscripcion-encargado-primera-";
        var boletainscripcionusuario = "#boleta-inscripcion-usuario-primera-";
        $(boletainscripcionestudiante + "nombre").text("");
        $(boletainscripcionestudiante + "edad").text("");
        $(boletainscripcionestudiante + "direccion").text("");
        $(boletainscripcionestudiante + "email").text("");
        $(boletainscripcionestudiante + "telefono").text("");
        $(boletainscripcionencargado + "nombre").text("");
        $(boletainscripcionencargado + "telefono").text("");
        $(boletainscripcionencargado + "direccion").text("");
        $(boletainscripciongrado + "nombre").text("");
        $(boletainscripciongrado + "seccion").text("");
        $(boletainscripciongrado + "nivel").text("");
        $(boletainscripcionusuario + "nombre").text("")
        $('#tabla-boleta-inscripciones tbody').html("");
        var grado = inscripcion.grado;
        var estudiante = inscripcion.estudiante;
        var encargado = inscripcion.encargado;
        var usuario = inscripcion.registro;
        $(boletainscripcionestudiante + "nombre").text(estudiante.nombres);
        $(boletainscripcionestudiante + "edad").text(estudiante.edad);
        $(boletainscripcionestudiante + "email").text(estudiante.email);
        $(boletainscripcionestudiante + "direccion").text(estudiante.direccion);
        $(boletainscripcionestudiante + "telefono").text(estudiante.telefonos);
        $(boletainscripcionencargado + "nombre").text(encargado.nombres);
        $(boletainscripcionencargado + "direccion").text(encargado.direccion);
        $(boletainscripcionencargado + "telefono").text(encargado.telefonos);
        $(boletainscripciongrado + "nombre").text(grado.nombre);
        $(boletainscripciongrado + "seccion").text(grado.seccion);
        $(boletainscripciongrado + "nivel").text(grado.nivel);
        $(boletainscripcionusuario + "nombre").text(usuario);
        var conttablacargo = 0;
        inscripcion.cargos.forEach(function(valor) {
            conttablacargo++;
            var trcargo = "<tr>";
            trcargo += "<td>" + conttablacargo + "</td>";
            trcargo += "<td class='text-center'>" + valor.descripcion + "</td>";
            trcargo += "<td class='text-center'>" + valor.monto + "</td>"
            trcargo += "</tr>";
            $('#tabla-boleta-inscripciones tbody').append(trcargo);
        });
        sesionStorageStudent("#content-boletainscripcion", JSON.stringify(inscripcion));
    }

    function sesionStorageStudent(content, data) {
        $('#content-addinscripcion,#content-index,#content-pago,#content-boletainscripcion,#content-boletapago,#content-listado,#content-historialestudiante,#content-anularrecibosestudiante,#add-student').hide();
        sessionStorage.removeItem("contenidoactivo");
        var jsoncontenido = {
            contenido: content,
            datos: data
        }
        sessionStorage.setItem("contenidoactivo", JSON.stringify(jsoncontenido));
        $(content).show();
    }
    

});