$(document).ready(function(){

	uuidEditar = 0;
	uuidEliminar = 0;
	idcargosxgrado = 0;
	datatable =	function(){
		ajax =  "paginate/grados";
		designtable  = '#grados-table';
        ordering = true;
		columns = [
            { data: 'rownum', name: 'rownum', class: "text-center hidden-xs"},
            { data: 'nombre', name: 'nombre', class: "font-w600 hidden-xs" },
            { data: 'nivelparseado', name: 'nivelparseado', class: "font-w600 hidden-xs" },
            { data: 'visibilidad', name: 'visibilidad', class: "text-center hidden-xs", orderable: false, searchable: false },
            { data: 'action', name: 'action', class: "text-center hidden-xs", orderable: false, searchable: false }
        ]
	}();
	$('#form-add-grado').on('submit',guardar);
	function guardar(e)
	{
		e.preventDefault();
		genericAjax($(this).attr("method"),$(this).attr("action"),$(this).serialize(),function(result)
		{
			if(result.result){
	          $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
			  $('#modal-add-grado').modal("hide");
			  $('#grados-table').DataTable().ajax.reload();
			  $('#form-add-grado')[0].reset();
			  $("#form-add-grado").validate().resetForm();
	          $("#form-add-grado").find('div').removeClass('has-error');	  	  	
			  $('#form-add-grado #nivel').val("").trigger("change");
			}
			else
			{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
			}
		})
	}


	$('#grados-table').on('click','a.btn-editar', function( e )
	 {
	    uuidEditar =  $(this).data('idregistro');
	    $("#form-edit-grado")[0].reset();
	    $("#form-edit-grado").validate().resetForm();
	    $("#form-edit-grado").find('div').removeClass('has-error');

	    genericAjax("GET", "crud/grados/"+uuidEditar, false, function(result){
	        if(result.result)
	        {
	        	console.log(result.records);
	            $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
	            $("#modal-edit-grado").modal('show');
	            $.each(result.records, function(index, el) {
	                $("#form-edit-grado #"+index+"_edit").val(el);
	            });

				
	            $('#nivel_edit').val(result.records.nivel).trigger("change");
	            result.records.acepta_menores == 1 ? $('#form-edit-grado #acepta_menores_si').prop("checked",true)  : $('#form-edit-grado #acepta_menores_no').prop("checked",true) 
	            result.records.es_semestral == 1 ? $('#form-edit-grado #es_semestral_si').prop("checked",true) : $('#form-edit-grado #es_semestral_no').prop("checked",true);
	        	result.records.activo == 1 ? $('#form-edit-grado #Editar-activo').prop("checked",true) : $('#form-edit-grado #Editar-activo').prop("checked",false);
	        }	
	        else
	        {
	            $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
	        }
	    });
	});
	$('#form-edit-grado').on('submit', editar);
	function editar(e)
	{
		e.preventDefault();

		genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuidEditar,$(this).serialize() ,function(result)
		{
			if(result.result)
			{
				$.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
		        $("#modal-edit-grado").modal("hide");
		        $('#grados-table').DataTable().ajax.reload();	
			}
			else
			{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
			}
		});
	}

	$('#grados-table').on('click', 'a.btn-eliminar', function( e ){
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-grado").modal("show");
    });
	$('#form-delete-grado').on('submit',eliminar);
    function eliminar( e )
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action")+"/"+uuidEliminar, $(this).serialize() , function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-delete-grado").modal("hide");
                $('#grados-table').DataTable().ajax.reload(); 
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }



    

});