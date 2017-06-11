$(document).ready(function(){

	uuidEditar = 0;
	uuidEliminar = 0;

    designtable = "#docentecursos-table";
	datatable =	function(){
        ordering = true;
        ajax =   "paginate/getdocentecursos/"+$('#idcurso').val();
		columns = [
            { data: 'rownum', name: 'rownum', class: "text-center hidden-xs"},
            { data : 'docente.first_name' , name: 'docente.first_name', class:'text-center'},
            { data : 'grado.id', name : 'gradol.id' , class : 'text-center'},
            { data : 'curso.nombre' , name : 'curso.nombre' , class : 'text-center'},
            { data : 'acciones' , name : 'acciones' , class: '', orderable : false, searchable : false}    
        ]
	}();

    $('#form-add-docentecursos').on('submit',guardar);
    function guardar(e)
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize(), function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-add-docentecursos").modal("hide");
                $('#docentecursos-table').DataTable().ajax.reload(); 
                $("#form-add-docentecursos")[0].reset();
                $("#form-add-docentecursos").validate().resetForm();
                $("#form-add-docentecursos").find('div').removeClass('has-error');
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }


    /*$('#docentecursos-table').on('click','a.btn-editar', function( e )
    {
            uuidEditar =  $(this).data('idregistro'); 
            $("#form-edit-docentecursos")[0].reset();
            $("#form-edit-docentecursos").validate().resetForm();
            $("#form-edit-docentecursos").find('div').removeClass('has-error');
            genericAjax("GET","crud/docentecursos/"+uuidEditar, false, function(result){
                if(result.result)
                {
                    $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                    $("#modal-edit-docentecursos").modal('show');
                    $('#grado_id_edit').val(result.records.grado_id).trigger("change");
                    $('#cargo_id_edit').val(result.records.cargo_id).trigger("change");
                    $('#monto_edit').val(result.records.monto);
                }
                else
                {
                    $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                }
            });
            e.preventDefault();
    }); 



    $('#form-edit-docentecursos').on('submit', editar);
    function editar(e)
    {
        e.preventDefault();
        genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuidEditar,$(this).serialize() ,function(result)
        {
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-edit-docentecursos").modal("hide");
                $('#docentecursos-table').DataTable().ajax.reload(); 
            
            }
            else
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                
            }
        });
    }


    $('#docentecursos-table').on('click', 'a.btn-eliminar', function( e ){
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-docentecursos").modal("show");
    });

    $('#form-delete-docentecursos').on('submit',eliminar);
    function eliminar( e )
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action")+"/"+uuidEliminar, $(this).serialize() , function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-delete-docentecursos").modal("hide");
                $('#docentecursos-table').DataTable().ajax.reload(); 
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                
            }
        });
    }*/



});