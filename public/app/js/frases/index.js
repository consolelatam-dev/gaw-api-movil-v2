$(document).ready(function(){

    uuidEditar = 0;
    uuidEliminar = 0;
    datatable = function(){
        ajax =  "paginate/getfrases";
        designtable  = '#frases-table';
        ordering = true;
        columns = [
            { data: 'rownum', name: 'rownum', class: "text-center hidden-xs"},
            { data: 'frase', name: 'frase', class: "hidden-xs" },
            { data: 'autor',name : 'autor' , class: 'text-center hidden-xs'},
            { data: 'action', name: 'action', class: "text-center hidden-xs", orderable: false, searchable: false }
        ]
    }();

   $('#form-add-frase').on('submit',guardar);
    function guardar(e)
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize(), function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-add-frase").modal("hide");
                $('#frases-table').DataTable().ajax.reload(); 
                $("#form-add-frase")[0].reset();
                $("#form-add-frase").validate().resetForm();
                $("#form-add-frase").find('div').removeClass('has-error');
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }
    
    $('#frases-table').on('click','a.btn-editar', function( e )
     {
        uuidEditar =  $(this).data('idregistro');
        $("#form-edit-frase")[0].reset();
        $("#form-edit-frase").validate().resetForm();
        $("#form-edit-frase").find('div').removeClass('has-error');

        genericAjax("GET", "crud/frases/"+uuidEditar, false, function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-edit-frase").modal('show');
                $("#form-edit-frase #edit_frase").val(result.records.frase);
                $('#form-edit-frase #edit_autor').val(result.records.autor)
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    });
    $('#form-edit-frase').on('submit', editar);
    function editar(e)
    {
        e.preventDefault();

        genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuidEditar,$(this).serialize() ,function(result)
        {

            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-edit-frase").modal("hide");
                $('#frases-table').DataTable().ajax.reload();    
            }else{
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }


    $('#frases-table').on('click', 'a.btn-eliminar', function( e ){
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-frase").modal("show");
    });
    
    $('#form-delete-frase').on('submit',eliminar);
    function eliminar( e )
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action")+"/"+uuidEliminar, null , function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-delete-frase").modal("hide");
               $('#frases-table').DataTable().ajax.reload(); 
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }

});