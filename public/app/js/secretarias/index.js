$(document).ready(function(){

	uuidEditar = 0;
	uuidEliminar = 0;
    guardandosecretaria = false;
    editandosecretaria = false;
    eliminandosecretaria = false;

    $(window).on('beforeunload',function(e){
        if(guardandosecretaria || editandosecretaria || eliminandosecretaria){
            return "Se esta guardando, editando o eliminado un encargado, por favor permanezca en la página";
        }

    })


	datatable =	function(){
		ajax = "paginate/secretarias";
        designtable  = '#secretarias-table';
        ordering = true;
		columns = [
            { data: 'rownum', name: 'rownum', class: "text-center"},
            { data: 'nombre_completo', name: 'nombre_completo', class: "font-w600" },
            { data: 'telefonos', name: 'telefonos', class: "hidden-xs hidden-sm" },
            { data: 'email', name: 'email', class: "hidden-xs hidden-sm hidden-md" },
            { data: 'direccion', name: 'direccion', class: "hidden-xs hidden-sm" },
            { data: 'action', name: 'action', class: "text-center", orderable: false, searchable: false }
        ]
	}();

	$('#form-add-secretaria').on('submit',guardar);
    function guardar(e)
    {   
        e.preventDefault();
        if(!guardandosecretaria){
            $('#btn-guardar').button("loading")
            guardandosecretaria = true;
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

                $('#btn-guardar').button("reset")
                guardandosecretaria = false;
            });

        }else{
            $.notify({icon: "fa fa-info" , message: "Espere . Hay una petición procesandose."},{type: "info", z_index: 10000, delay: 5000});
        }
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
        if(!editandosecretaria){
            $('#btn-editar').button("loading");
            editandosecretaria = true;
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

                $('#btn-editar').button("reset");
                editandosecretaria = false;
            });
        }else{
            $.notify({icon: "fa fa-info" , message: "Espere . Hay una petición procesandose."},{type: "info", z_index: 10000, delay: 5000});   
        }
		
	}
	$('#secretarias-table').on('click', 'a.btn-eliminar', function( e ){
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-secretaria").modal("show");
    });


    $('#form-delete-secretaria').on('submit',eliminar);
    function eliminar( e )
    {
        if(!eliminandosecretaria){
            $('#btn-eliminar').button("loading");
            eliminandosecretaria = true;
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
                $('#btn-eliminar').button("reset");
                eliminandosecretaria = false;
            });
        }else{
            $.notify({icon: "fa fa-info" , message: "Espere . Hay una petición procesandose."},{type: "info", z_index: 10000, delay: 5000});
        }
    }

});