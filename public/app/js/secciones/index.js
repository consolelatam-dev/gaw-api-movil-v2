$(document).ready(function(){

	uuidEditar = 0;
	uuidEliminar = 0;
	datatable =	function(){
		ajax =  "paginate/secciones";
		designtable  = '#secciones-table';
        ordering = true;
		columns = [
            { data: 'rownum', name: 'rownum', class: "text-center hidden-xs"},
            { data: 'letra', name: 'letra', class: "text-center hidden-xs"},
            { data: 'action', name: 'action', class: "text-center hidden-xs", orderable: false, searchable: false }
        ]
	}();

	$('#form-add-seccion').on('submit',guardar);

	function guardar(e)
	{
		e.preventDefault();
		genericAjax($(this).attr("method"),$(this).attr("action"),$(this).serialize(),function(result)
		{
			if (result.result)
			{
	          $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
			  $('#modal-add-seccion').modal("hide");
			  $('#secciones-table').DataTable().ajax.reload();
			  $('#form-add-seccion')[0].reset();
			  $("#form-add-seccion").validate().resetForm();
	          $("#form-add-seccion").find('div').removeClass('has-error');	  	  	
			}else{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
			}	
		})
	}
	$('#secciones-table').on('click','a.btn-editar', function( e )
	 {
	    uuidEditar =  $(this).data('idregistro');
	    $("#form-edit-seccion")[0].reset();
	    $("#form-edit-seccion").validate().resetForm();
	    $("#form-edit-seccion").find('div').removeClass('has-error');

	    genericAjax("GET", "crud/secciones/"+uuidEditar, false, function(result){
	        if(result.result)
	        {
	            $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
	            $("#modal-edit-seccion").modal('show');
	            $.each(result.records, function(index, el) {
	                $("#form-edit-seccion #"+index+"_edit").val(el);
	            });
	            

	        }
	        else
	        {
	            $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
	        }
	    });
	});
	$('#form-edit-seccion').on('submit', editar);
	function editar(e)
	{
		e.preventDefault();

		genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuidEditar,$(this).serialize() ,function(result)
		{

			if(result.result)
			{
				$.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
		        $("#modal-edit-seccion").modal("hide");
		        $('#secciones-table').DataTable().ajax.reload();	
			}else{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
			}
		});
	}

	$('#secciones-table').on('click', 'a.btn-eliminar', function( e ){
	    uuidEliminar = $(this).data('idregistro');
	    $("#modal-delete-seccion").modal("show");
	});
	
    $('#form-delete-seccion').on('submit',eliminar);
    function eliminar( e )
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action")+"/"+uuidEliminar, $(this).serialize() , function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-delete-seccion").modal("hide");
                $('#secciones-table').DataTable().ajax.reload(); 
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }



});