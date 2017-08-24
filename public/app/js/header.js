$(document).ready(function(){

	$("#btn-cambiar-password").on('click', function(e){
		genericAjax("POST", "ws/web/cambiarpassword", $("#form-cambiar-password").serialize() , function(result){
            if(result.result)
            {
            	$("#form-cambiar-password")[0].reset();
            	$("#modal-cambiar-password").modal('hide');
                jQuery.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                window.location.href = GLOBAL_URL; 
            }
            else
            {
                jQuery.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
        e.preventDefault();
	});

})

$('#subirfoto').on('change',function(e){
    var imagen = e.target.files[0];

    if(imagen.type.match("image.*")){
        var reader = new FileReader();
        reader.onload = (function(file){
            return function(e){
                $('#imagen-perfil').attr({"src":e.target.result ,"title" : file.name});
            }
        })(imagen);

        reader.readAsDataURL(imagen);
    }else{
        $.notify({icon: "fa fa-times" , message: "Solamente se aceptan imagenes."},{type: "info", z_index: 10000, delay: 5000});
    }
})


$('#boton-acceder-cambiarfoto').on('click',function(){
    $('#subirfoto').click();
})







$('#form-editar-perfil').on('submit',function(e){
    e.preventDefault();
    var form = new FormData($(this)[0]);    
        
        $.ajax({ 
            url: "ws/web/editarperfil",
            data: form,
            processData: false,
            contentType: false,
            type: "POST",
            success: function(result){
                if(result.result){
                    $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                    $("#modal-cambiar-editar-perfil").modal("hide");
                    $("#form-editar-perfil")[0].reset();
                    $("#form-editar-perfil").validate().resetForm();
                    $("#form-editar-perfil").find('div').removeClass('has-error');
                    window.location.reload();
                }else{
                    $.notify({icon: "fa fa-check" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                    
                }
            },
            error: function(err){
                    console.error(err);
            },
            statusCode: {
                422: function(xhr){
                    var errors = $.parseJSON(xhr.responseText);
                    $.each(errors, function(key, value) {
                        jQuery.notify({icon: "fa fa-times" , title: 'Error ', message: value},{type: "danger", z_index: 10000, delay: 5000});     
                    });
                }
            },
            complete : function(xhr, status) {
                console.log(status);
            }
        });
})

        
