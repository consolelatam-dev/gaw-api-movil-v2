$(document).ready(function(){

	uuidEditar = 0;
	uuidEliminar = 0;
    idCicloGrados = 0;
    guardandocargoxgrado = false;
    editandocargoxgrado = false;
    eliminandocargoxgrado = false;

    $(window).on('beforeunload',function(e){
        if(guardandocargoxgrado || editandocargoxgrado || eliminandocargoxgrado){
            return "Se esta guardando, editando o eliminado un encargado, por favor permanezca en la página";
        }
    })
    $.getJSON("crud/ciclos",function(result){
        $('#id_ciclo').html("");
        if(result.result)
        {
            var optciclo = '<option>Seleccione un ciclo</option>';
            result.records.forEach(function(valor){
                 optciclo += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
            });
            $('#id_ciclo').html(optciclo);
        }
    },$('#id_ciclo').select2());

    cargosxgradoxciclo();
    function cargosxgradoxciclo(){
        designtable = ".tablacargos";
        ajax =   "paginate/getcargosxgradoxciclo?grado_id="+$('#grado_id').val()+"&ciclo_id="+$('#ciclo_id').val();
        ordering = true;
        columns = [
            { data: 'rownum', name: 'rownum', class: "text-center"},
            { data: 'ciclo.ciclo', name: 'ciclo.ciclo', class: "font-w600"},
            { data: 'cargo.descripcion', name: 'cargo.descripcion', class: 'hidden-xs'},
            { data: 'nivel', name: 'nivel', class: 'hidden-xs hidden-sm'},
            { data: 'monto', name: 'monto', class: 'text-center hidden-xs'},
            { data: 'acciones', name: 'acciones', class: 'text-center', orderable : false, searchable : false}    
        ];
        $.getScript("assets/js/pages/base_tables_datatables.js",function(){ 
        });
    }

    $('#Boton-abrir-modal-add-cargosxgradoxciclo').on('click',function(){
        //obtenercicloactivoencargosxgradoxciclo();
        $("#modal-add-cargosxgradoxciclo").modal("show");
    });

    function obtenercicloactivoencargosxgradoxciclo()
    {
        $.get("ws/web/obtenercicloactivoencargosxgradoxciclo",function(result){
                if(result.result)
                {
                    $('#mostrarcicloenagregargradoxcargoxciclo').text("");
                    $('#add_ciclo_id').val("");
                    var resultado = result.records;
                    
                    $('#mostrarcicloenagregargradoxcargoxciclo').text(resultado.ciclo);
                    $('#add_ciclo_id').val(resultado.id);
                }
        });
    }


    $('#form-add-cargosxgradoxciclo').on('submit',guardar);
    function guardar(e)
    {
        e.preventDefault();
        if(!guardandocargoxgrado){
            $('#btn-guardar').button("loading")
            guardandocargoxgrado = true;
            genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize(), function(result){
                if(result.result)
                {
                    $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                    $("#modal-add-cargosxgradoxciclo").modal("hide");
                    $('#cargosxgradoxciclo-table').DataTable().ajax.reload(); 
                    $("#form-add-cargosxgradoxciclo")[0].reset();
                    $("#form-add-cargosxgradoxciclo").validate().resetForm();
                    $("#form-add-cargosxgradoxciclo").find('div').removeClass('has-error');

                }
                else
                {
                    $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                }
                $('#btn-guardar').button("reset")
                guardandocargoxgrado = false;
            });
        }else{
            $.notify({icon: "fa fa-info" , message: "Espere . Hay una petición procesandose."},{type: "info", z_index: 10000, delay: 5000});
        }
    }


     $('#cargosxgradoxciclo-table').on('click','a.btn-editar', function( e )
     {
        uuidEditar =  $(this).data('idregistro'); 
        $("#form-edit-cargosxgradoxciclo")[0].reset();
        $("#form-edit-cargosxgradoxciclo").validate().resetForm();
        $("#form-edit-cargosxgradoxciclo").find('div').removeClass('has-error');

        genericAjax("GET","crud/cargosxgradoxciclo/"+uuidEditar, false, function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-edit-cargosxgradoxciclo").modal('show');
                $('#monto_edit').val(result.records.monto);
                
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
        e.preventDefault();
    }); 



    $('#form-edit-cargosxgradoxciclo').on('submit', editar);
    function editar(e)
    {
        e.preventDefault();
        if(!editandocargoxgrado){
            $('#btn-editar').button("loading");
            editandocargoxgrado = true;
            genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuidEditar,$(this).serialize() ,function(result)
            {
                if(result.result)
                {
                    $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                    $("#modal-edit-cargosxgradoxciclo").modal("hide");
                    $('#cargosxgradoxciclo-table').DataTable().ajax.reload(); 
                
                }
                else
                {
                    $.notify({icon: "fa fa-check" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                }
                $('#btn-editar').button("reset");
                editandocargoxgrado = false;
            });
        }else{
            $.notify({icon: "fa fa-info" , message: "Espere . Hay una petición procesandose."},{type: "info", z_index: 10000, delay: 5000});   
        }
    }


    $('#cargosxgradoxciclo-table').on('click', 'a.btn-eliminar', function( e ){
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-cargosxgradoxciclo").modal("show");
    });

    $('#form-delete-cargosxgradoxciclo').on('submit',eliminar);
    function eliminar( e )
    {
        e.preventDefault();
        if(!eliminandocargoxgrado){
            $('#btn-eliminar').button("loading");
            eliminandocargoxgrado = true;
            genericAjax($(this).attr("method"), $(this).attr("action")+"/"+uuidEliminar, $(this).serialize() , function(result){
                if(result.result)
                {
                    $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                    $("#modal-delete-cargosxgradoxciclo").modal("hide");
                    $('#cargosxgradoxciclo-table').DataTable().ajax.reload(); 
                }
                else
                {
                    $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                    
                }
                $('#btn-eliminar').button("reset");
                eliminandocargoxgrado = false;
            });
        }else{
            $.notify({icon: "fa fa-info" , message: "Espere . Hay una petición procesandose."},{type: "info", z_index: 10000, delay: 5000});
        }
    }



});