$(document).ready(function(){

	uuidEditar = 0;
	uuidEliminar = 0;
    idCicloGrados = 0;

    datatable =	function(){
		designtable = "#ciclos-table";
        ajax =   "paginate/ciclos";
        ordering = true;
        columns = [
            { data: 'rownum', name: 'rownum', class: "text-center hidden-xs"},
            { data: 'ciclo',name:'ciclo',class: 'text-center'},
            { data: 'visibilidad',name:'visibilidad',class:'' ,orderable : false, searchable: false},
            { data: 'gradosxciclo' , name : 'gradosxciclo' , class: '', orderable : false, searchable : false},
            { data: 'acciones', name: 'acciones',class: '', orderable : false, searchable : false  }
        ]
	}();


    $('#form-add-ciclo').on('submit',guardar);
    function guardar(e)
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize(), function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-add-ciclo").modal("hide");
                $('#ciclos-table').DataTable().ajax.reload(); 
                $("#form-add-ciclo")[0].reset();
                $("#form-add-ciclo").validate().resetForm();
                $("#form-add-ciclo").find('div').removeClass('has-error');
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }
    
    $('#ciclos-table').on('click','a.btn-editar', function( e )
     {
        uuidEditar =  $(this).data('idregistro');
        $("#form-edit-ciclo")[0].reset();
        $("#form-edit-ciclo").validate().resetForm();
        $("#form-edit-ciclo").find('div').removeClass('has-error');

        genericAjax("GET", "crud/ciclos/"+uuidEditar, false, function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-edit-ciclo").modal('show');
                $("#form-edit-ciclo #ciclo_edit").val(result.records.ciclo);
                result.records.activo == 1 ? $('#form-edit-ciclo #activo_edit').prop("checked",true) :  $('#form-edit-ciclo #activo_edit').prop("checked",false);
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    });
    $('#form-edit-ciclo').on('submit', editar);
    function editar(e)
    {
        e.preventDefault();

        genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuidEditar,$(this).serialize() ,function(result)
        {

            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-edit-ciclo").modal("hide");
                $('#ciclos-table').DataTable().ajax.reload();    
            }else{
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }


    $('#ciclos-table').on('click', 'a.btn-eliminar', function( e ){
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-ciclo").modal("show");
    });
    
    $('#form-delete-ciclo').on('submit',eliminar);
    function eliminar( e )
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action")+"/"+uuidEliminar, null , function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-delete-ciclo").modal("hide");
               $('#ciclos-table').DataTable().ajax.reload(); 
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }


    $("#ciclos-table").on('click', 'a.vergradosxciclo', function( e ){
        idCicloGrados = $(e.target).closest('a').data('idregistro');
        e.preventDefault();
        genericAjax('GET', 'ws/web/obtenersesionciclo/'+idCicloGrados, false, function(result){
            if(result.result)
            { 
              window.location.href = "#/gradosxciclo";
            }
            else
            {
                console.log(result);
            }            
        });
    });


    $('#ciclos-table').on('click','.cargos_gradoxciclos',function(e){
        idcargosxgrado = $(this).data("idregistro");
        e.preventDefault();
        genericAjax('GET','ws/web/obtenersesionciclocargosxgrado/'+idcargosxgrado,false,function(result){
            if (result.result)
            {
                window.location.href = "#/cargosxgrado"
            }else
            {
                console.log(result.message);
            }

        });
    });

});