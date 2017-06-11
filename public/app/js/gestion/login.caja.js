$(document).ready(function(){
	$("#btn-login-caja").on('click', function( e ){
		genericAjax("POST", "ws/web/abrircaja", $("#form-login-caja").serialize(), function(result){
            if(result.result)
            {
                jQuery.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000}); 
                $("#form-login-caja")[0].reset();
                $("#form-login-caja").validate().resetForm();
                $("#form-login-caja").find('div').removeClass('has-error');
                setTimeout( function(){$('#main-container').load('layouts/caja');} , 500);  
            }
            else
            {
                jQuery.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
        e.preventDefault();
	});

});