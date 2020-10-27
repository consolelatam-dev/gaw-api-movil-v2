$(document).ready(function(){

	uuidEditar = 0;
	uuidEliminar = 0;
    uuidverdocentecurso = '';
	datatable =	function(){
        designtable = '#cursos-table';
		ajax =  "paginate/cursos";
        ordering = true;
		columns = [
            { data: 'rownum', name: 'rownum', class: "text-center"},
            { data: 'nombre', name: 'nombre', class: "font-w600" },
            { data : 'afecta_promedio',name:'afecta_promedio',class: 'text-center hidden-xs', orderable:false, searchable : false},
            { data : 'visibilidad',name:'visibilidad',class: 'text-center hidden-xs', orderable:false, searchable : false},
            { data: 'action', name: 'action', class: "text-center", orderable: false, searchable: false }
         ]
	}();

    $('#form-add-curso').on('submit',guardar);
    function guardar(e)
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize(), function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-add-curso").modal("hide");
                $('#cursos-table').DataTable().ajax.reload(); 
                $("#form-add-curso")[0].reset();
                $("#form-add-curso").validate().resetForm();
                $("#form-add-curso").find('div').removeClass('has-error');
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }


    $('#cursos-table').on('click','a.btn-editar', function( e )
     {
        uuidEditar =  $(this).data('idregistro'); 
        $("#form-edit-curso")[0].reset();
        $("#form-edit-curso").validate().resetForm();
        $("#form-edit-curso").find('div').removeClass('has-error');

        genericAjax("GET", "crud/cursos/"+uuidEditar, false, function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-edit-curso").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit-curso #"+index+"_edit").val(el);
                });

                result.records.afecta_promedio == 1 ? $('#form-edit-curso #afecta_promedioEditar').prop("checked",true) :  $('#form-edit-curso #afecta_promedioEditar').prop("checked",false); 

                result.records.activo == 1 ? $('#form-edit-curso #activoEditar').prop("checked",true) :  $('#form-edit-curso #activoEditar').prop("checked",false); 

                
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
        e.preventDefault();
    }); 

    $('#form-edit-curso').on('submit', editar);
    function editar(e)
    {
        e.preventDefault();

        genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuidEditar,$(this).serialize() ,function(result)
        {
            $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
            $("#modal-edit-curso").modal("hide");
            $('#cursos-table').DataTable().ajax.reload();  
        });
    }

    $('#cursos-table').on('click', 'a.btn-eliminar', function( e ){
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-curso").modal("show");
    });


    $('#form-delete-curso').on('submit',eliminar);
    function eliminar( e )
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action")+"/"+uuidEliminar, $(this).serialize() , function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-delete-curso").modal("hide");
                $('#cursos-table').DataTable().ajax.reload(); 
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }

    $('#cursos-table').on('click','.btn-verdocentecursos',function(){
         uuidverdocentecurso = $(this).data('idregistro');
         $.get("ws/web/obtenersesiondocentecursos/"+uuidverdocentecurso,function(result)
         {
            if(result.result)
            {
                document.location.href = '#/docentecursos';
            }
            else
            {
                console.log(result.message);
            }
         });
    });

});