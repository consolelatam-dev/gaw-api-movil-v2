$(document).ready(function(){
	
	uuidEditar = 0;
	uuidEliminar = 0;
	datatable =	function(){
		ajax =  "paginate/gettipofaltas";
		designtable  = '#tipodefaltas-table';
        ordering = true;
		columns = [
            { data: 'rownum', name: 'rownum', class: "text-center hidden-xs"},
            { data: 'descripcion', name: 'descripcion', class: "text-center hidden-xs"},
	        { data: 'sancion', name: 'sancion', class: "text-center hidden-xs"},
	        { data: 'niveles', name: 'niveles', class: "text-center hidden-xs"},
            { data: 'action', name: 'action', class: "text-center hidden-xs", orderable: false, searchable: false }
        ]
	}();
	
	
	$('#form-add-tipofalta').on('submit',guardar);
	function guardar(e)
	{
		e.preventDefault();
		genericAjax($(this).attr("method"),$(this).attr("action"),$(this).serialize(),function(result)
		{
			if (result.result)
			{
	          $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
			  $('#modal-add-tipofalta').modal("hide");
			  $('#tipodefaltas-table').DataTable().ajax.reload();
			  $('#form-add-tipofalta')[0].reset();
			  $("#form-add-tipofalta").validate().resetForm();
	          $("#form-add-tipofalta").find('div').removeClass('has-error');	  	  	
			}else{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
			}	
		})
	}
	$('#tipodefaltas-table').on('click','a.btn-editar', function( e )
	 {
	    uuidEditar =  $(this).data('idregistro');
	    $("#form-edit-tipofalta")[0].reset();
	    $("#form-edit-tipofalta").validate().resetForm();
	    $("#form-edit-tipofalta").find('div').removeClass('has-error');

	    genericAjax("GET", "crud/tipofalta/"+uuidEditar, false, function(result){
	        if(result.result)
	        {
	            $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
	            $("#modal-edit-tipofalta").modal('show');
	            $.each(result.records, function(index, el) {
	                $("#form-edit-tipofalta #"+index+"_edit").val(el);
	            });
	            

	        }
	        else
	        {
	            $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
	        }
	    });
	});
	$('#form-edit-tipofalta').on('submit', editar);
	function editar(e)
	{
		e.preventDefault();

		genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuidEditar,$(this).serialize() ,function(result)
		{

			if(result.result)
			{
				$.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
		        $("#modal-edit-tipofalta").modal("hide");
		        $('#tipodefaltas-table').DataTable().ajax.reload();	
			}else{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
			}
		});
	}

	$('#tipodefaltas-table').on('click', 'a.btn-eliminar', function( e ){
	    uuidEliminar = $(this).data('idregistro');
	    $("#modal-delete-tipofalta").modal("show");
	});
	
    $('#form-delete-tipofalta').on('submit',eliminar);
    function eliminar( e )
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action")+"/"+uuidEliminar, $(this).serialize() , function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-delete-tipofalta").modal("hide");
                $('#tipodefaltas-table').DataTable().ajax.reload(); 
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }



});