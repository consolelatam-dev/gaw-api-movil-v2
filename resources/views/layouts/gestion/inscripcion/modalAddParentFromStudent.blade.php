<style type="text/css">
    .search-container {
        margin-top: 50px;
      }
      .search-container .search-heading {
        display: block;
        margin-bottom: 50px;
      }
      .search-container input,
      .search-container input:focus {
        padding: 16px 16px 16px;
        border: none;
        background: rgb(255, 255, 255);
        box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.2), 0 25px 50px 0 rgba(0, 0, 0, 0.1) !important;
      }

      .results-container {
        margin-top: 50px;
      }
      .results-container .list-group .list-group-item {
        background-color: transparent;
        border-top: none !important;
        border-bottom: 1px solid rgba(236, 229, 229, 0.64);
      }

      .float-bottom-right {
        position: fixed;
        bottom: 20px;
        left: 20px;
        font-size: 20px;
        font-weight: 700;
        z-index: 1000;
      }
      .float-bottom-right .info-container .card {
        display: none;
      }
      .float-bottom-right .info-container:hover .card,
      .float-bottom-right .info-container .card:hover {
        display: block;
      }


</style>
<div class="modal fade" id="modal-add-parent-from-student"  role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Asociar familiar al estudiante</small></h3>
                </div>
                <div class="block-content">
                    <div class="row">
                        <div class="form-group">
                            <label class="col-xs-12">Buscar familiar</label>
                            <div class="col-xs-12">
                                <div class="input-group-lg has-success">
                                    <input class="form-control" type="text" id="search-input" placeholder="Buscar familiar por nombres, apellidos, cui o número de télefono" aria-label="Buscar familiar por nombres, apellidos, cui o número de télefono" onclick="select()" autofocus autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <!-- Results -->
                        <div class="form-group results-container">
                            <div class="col-xs-12">
                                <ul id="response-list" class="list-group list-group-flush"></ul>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label class="col-xs-12">Familiares seleccionados</label>
                            <div class="col-xs-12">
                                <table class="table table-hover " id="modal-table-student-parents-selected">
                                    <thead>
                                        <tr>
                                            <th class="hidden-xs" style="width: 25%;">Nombres</th>
                                            <th class="hidden-xs" style="width: 25%;">CUI</th>
                                            <th class="hidden-xs" style="width: 20%;">Parentesco</th>
                                            <th class="hidden-xs" style="width: 20%;">Encargado</th>
                                            <th style="width: 10%;"></th>
                                        </tr>
                                    </thead>
                                    <tbody> 
                                    </tbody>
                                    <tfoot hidden="">
                                        <tr>
                                            <th colspan="4"></th>
                                            <th style="width: 100%;"><a class="btn btn btn-warning col-sm-12" id="modal-btn-clean-list-parents-selected"><i class="fa fa-eraser fa-2x"></i></a></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-add-parent-by-student" class="btn btn-sm btn-info" type="button" data-loading-text="Editando familiar.."><i class="fa fa-user-plus"></i> Agregar</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    arrayListParent = [];
    const output = document.getElementById("response-list");

    function showResults(result) {
        var items = result.records;
        output.innerHTML = "";
        animationDelay = 0;
        if (items.length == 0) {
            $.notify({
                icon: "fa fa-times",
                message: result.message
            }, {
                type: "danger",
                z_index: 10000,
                delay: 5000
            });
            //output.innerHTML = "Could not find any :(";
        } else {
            items.forEach(item => {
                resultItem = '<div class="list-group-item animated fadeInUp" style="animation-delay: "'+animationDelay+'s;"><div class="row"><div class="col-xs-1">'+item.chooseManager+'</div><div class="col-xs-11"> <div class="d-flex w-100 justify-content-between"><h5 class="mb-1">'+ item.nombre_completo +' | '+ item.cui +'</h5><p class="mb-1">'+item.telefonos+'</p></div></div></div></div>';
                output.insertAdjacentHTML("beforeend", resultItem);
                animationDelay += 0.1; 
            });
        }
    }

    let searchInput = document.getElementById("search-input");
    Rx.Observable.fromEvent(searchInput, 'input')
        .pluck('target', 'value')
        //.filter(searchTerm => searchTerm.length > 2)
        .debounceTime(500)
        .distinctUntilChanged()
        .switchMap(searchKey => Rx.Observable.ajax('paginate/encargadoInscripcion?search_empty=0&limit=2&search='+searchKey)
            .map(resp => ({
                "status" : resp["status"] == 200,
                "details" : resp["status"] == 200 ? resp["response"] : [],
                "result_hash": Date.now()
                })
            )
        )
        .filter(resp => resp.status !== false)
        .distinctUntilChanged((a, b) => a.result_hash === b.result_hash)
        .subscribe(resp => showResults(resp.details));

    $("#response-list").on('change','.parent-selected', function(){
        if ($(this).is(":checked")) {
            AddParentListTemp($(this).data("uuid"),$(this).data("name"),$(this).data("cui"),( $(this).data("gender") ? 1 : 2));
        } else {
            delParentListTemp($(this).data('uuid'));
        }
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
            $.each($('#modal-table-student-parents-selected tbody tr'), function(index, value) {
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
        return $("#modal-table-student-parents-selected tbody tr").length === 0;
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
        $('#modal-table-student-parents-selected tbody').append(addtr);
        $('#relationship-parent-'+uuid).val(relationship).trigger("change");
        showBtnCleanListParentSelected();
    }

    function fillListParentsJson(uuid, name, cui, relationship, isManager){
        arrayListParent.push({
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
        if (!emptyArrayListParent()) {
            $.each(arrayListParent, function(index, val){
                if(val.uuid === uuid){
                    result = true;
                }
            });
        } 
        return result;
    }

    function emptyArrayListParent(){
        return !arrayListParent.length;
    }

    function fillTableParentSelected(){
        $('#modal-table-student-parents-selected tbody').html("");
        $.each(arrayListParent, function(index, val){
            addItemToListParentTemp(val.uuid, val.name, val.cui, val.relationship, val.isManager);
        });
    }

    function showBtnCleanListParentSelected(){
        if(emptyListParentsTemp()){
            $('#modal-table-student-parents-selected tfoot').hide();
        } else {
            $('#modal-table-student-parents-selected tfoot').show();
        }
    }

    $('#modal-table-student-parents-selected').on('change','.selected-relationship', function(){
        for(var i = 0; i < arrayListParent.length; i++){
            if($(this).data("uuid") === arrayListParent[i].uuid){
                arrayListParent[i].relationship = parseInt($('#relationship-parent-'+$(this).data("uuid")).val());
            }
        }
    })
    

    $('#modal-table-student-parents-selected').on('change', '.is-manager', function() {
        if ($(this).is(":checked")) {
            selectedIsManager($(this).data("uuid"));
        } else {
            deselectedIsManager($(this).data("uuid"));
        }
    });

    function selectedIsManager(uuid){
        for(var i = 0; i < arrayListParent.length; i++){
            if(uuid === arrayListParent[i].uuid){
                arrayListParent[i].isManager = true;
            }
        }
    }

    function deselectedIsManager(uuid){
        for(var i = 0; i < arrayListParent.length; i++){
            if(uuid === arrayListParent[i].uuid){
                arrayListParent[i].isManager = false;
            }
        }
    }

    $('#modal-table-student-parents-selected').on('click', '.btn-delete-parent-from-list-temp', function() {
        delParentListTemp($(this).data('uuid'));
    });

    $("#modal-btn-clean-list-parents-selected").on('click', function(){
        $('#modal-table-student-parents-selected tbody .row-parents-selected').each(function() {
            delParentListTemp($(this).data('uuid'));
        });
    });

    function delParentListTemp(uuid){
        if ($('#uuid' + uuid).remove()) {
            var listParentJsonTemp = '';
            listParentJsonTemp = arrayListParent.filter(function(values) {
                return values.uuid != uuid;
            });
            arrayListParent = listParentJsonTemp;
        }
        showBtnCleanListParentSelected();
    }

});
</script>
