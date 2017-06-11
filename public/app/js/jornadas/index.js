$(document).ready(function(){

	uuidEditar = 0;
	uuidEliminar = 0;
	datatable =	function(){
        designtable  = '#jornadas-table';
		ajax = "paginate/jornadas";
        ordering = true;
		columns = [
            { data: 'rownum', name: 'rownum', class: "text-center hidden-xs"},
            { data: 'descripcion', name: 'descripcion', class: "font-w600 hidden-xs" },
            { data: 'action', name: 'action', class: "text-center hidden-xs", orderable: false, searchable: false }
        ]
	}();

    $('#form-add-jornada').on('submit',guardar);
    function guardar(e)
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize(), function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-add-jornada").modal("hide");
                $('#jornadas-table').DataTable().ajax.reload(); 
                $("#form-add-jornada")[0].reset();
                $("#form-add-jornada").validate().resetForm();
                $("#form-add-jornada").find('div').removeClass('has-error');
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }

    $('#jornadas-table').on('click','a.btn-editar', function( e )
     {
        uuidEditar =  $(this).data('idregistro'); //$(e.target).closest('a').data('idregistro');
        $("#form-edit-jornada")[0].reset();
        $("#form-edit-jornada").validate().resetForm();
        $("#form-edit-jornada").find('div').removeClass('has-error');

        genericAjax("GET","crud/jornadas/"+uuidEditar, false, function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-edit-jornada").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit-jornada #"+index+"_edit").val(el);
                });
            
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
        e.preventDefault();
    }); 


    $('#form-edit-jornada').on('submit', editar);
    function editar(e)
    {
        e.preventDefault();

        genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuidEditar,$(this).serialize() ,function(result)
        {
            $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
            $("#modal-edit-jornada").modal("hide");
            $('#jornadas-table').DataTable().ajax.reload();  
        });
    }
    $('#jornadas-table').on('click', 'a.btn-eliminar', function( e ){
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-jornada").modal("show");
    });


    $('#form-delete-jornada').on('submit',eliminar);
    function eliminar( e )
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action")+"/"+uuidEliminar, $(this).serialize() , function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-delete-jornada").modal("hide");
                $('#jornadas-table').DataTable().ajax.reload(); 
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }

});