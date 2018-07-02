$(document).ready(function(){

	$("#btn-login-caja").on('click', function( e ){
        e.preventDefault();
        /*if(navigator.geolocation){
            navigator.geolocation.getCurrentPosition(function(result){
                console.log(result)


            },function(error){
                 switch(error.code) {
                    case error.PERMISSION_DENIED:
                        console.log("el usuario denego el permiso");
                      break;
                    case error.POSITION_UNAVAILABLE:
                        console.log("la informacion de la localizacion no esta disponible");
                      break;
                    case error.TIMEOUT:
                        console.log("el tiempo de espera ha expirado");
                      break;
                    case error.UNKNOWN_ERROR:
                        console.log("ha ocurrido un error desconocido");
                      break;
                }

            });
            //$('#modal-alerta-geolocalizacion').modal("show");
        }else{
            $('#modal-alerta-geolocalizacion').modal("show");
        }*/
        var datos = {ip: '127.0.0.1' , latitude : '14.6475812', longitude : '-90.5107137'};
        $("#btn-login-caja").button("loading");

        genericAjax("POST", "ws/web/abrircaja", $("#form-login-caja").serialize()+"&ip_abrio="+datos.ip+"&latitud_abrio="+datos.latitude+"&longitud_abrio="+datos.longitude, function(result){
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
                    $("#btn-login-caja").button("reset");
                })

        /*$.getJSON('//freegeoip.net/json/?callback=?', function(data) {
              datos = {ip: data.ip , latitude : data.latitude, longitude : data.longitude};
                
        });*/
    });


});