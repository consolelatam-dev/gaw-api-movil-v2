$(document).ready(function(){

	uuidEditar = 0;
	uuidEliminar = 0;
	datatable =	function(){
		ajax = "paginate/secretarias";
        designtable  = '#secretarias-table';
        ordering = true;
		columns = [
            { data: 'rownum', name: 'rownum', class: "text-center hidden-xs"},
            { data: 'nombrecompleto', name: 'nombrecompleto', class: "font-w600 hidden-xs" },
            { data: 'telefonos', name: 'telefonos', class: "hidden-xs" },
            { data: 'email', name: 'email', class: "hidden-xs" },
            { data: 'direccion', name: 'direccion', class: "hidden-xs" },
            { data: 'action', name: 'action', class: "text-center hidden-xs", orderable: false, searchable: false }
        ]
	}();

	$('#form-add-secretaria').on('submit',guardar);
    function guardar(e)
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action")+"?role=2", $(this).serialize(), function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-add-secretaria").modal("hide");
                $('#secretarias-table').DataTable().ajax.reload(); 
                $("#form-add-secretaria")[0].reset();
                $("#form-add-secretaria").validate().resetForm();
                $("#form-add-secretaria").find('div').removeClass('has-error');
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }


    $('#secretarias-table').on('click','a.btn-editar', function( e )
    {
        uuidEditar =  $(this).data('idregistro'); 
        $("#form-edit-secretaria")[0].reset();
        $("#form-edit-secretaria").validate().resetForm();
        $("#form-edit-secretaria").find('div').removeClass('has-error');

        genericAjax("GET", "crud/users/"+uuidEditar, false, function(result){
            if(result.result)
            {
                
                jQuery.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-edit-secretaria").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit-secretaria #"+index+"_edit").val(el);
                });
                $('#form-edit-secretaria #municipio_id_edit').trigger("change");
                
            }
            else
            {
                jQuery.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
        e.preventDefault();
	});	


	$('#form-edit-secretaria').on('submit', editar);
	function editar(e)
	{
		e.preventDefault();

		genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuidEditar,$(this).serialize() ,function(result)
		{
            if(result.result)
            {

    			jQuery.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-edit-secretaria").modal("hide");
                $('#secretarias-table').DataTable().ajax.reload();	
		    }else{
                 $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});    
            }
        });
	}
	$('#secretarias-table').on('click', 'a.btn-eliminar', function( e ){
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-secretaria").modal("show");
    });


    $('#form-delete-secretaria').on('submit',eliminar);
    function eliminar( e )
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action")+"/"+uuidEliminar, $(this).serialize() , function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-delete-secretaria").modal("hide");
                $('#secretarias-table').DataTable().ajax.reload(); 
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }

});