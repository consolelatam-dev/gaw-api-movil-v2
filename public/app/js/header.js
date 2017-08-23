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

/*$('#subirfoto').on('change',function(){
    var file = $(this)[0];
    console.log(file)


})*/