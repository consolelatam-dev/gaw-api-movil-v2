var Login = function() {
        // Init Login Form Validation, for more examples you can check out https://github.com/jzaefferer/$-validation
        var initValidationLogin = function(){
            $('.js-validation-login').validate({
                errorClass: 'help-block text-right animated fadeInDown',
                errorElement: 'div',
                errorPlacement: function(error, e) {
                    $(e).parents('.form-group .form-material').append(error);
                },
                highlight: function(e) {
                    $(e).closest('.form-group').removeClass('has-error').addClass('has-error');
                    $(e).closest('.help-block').remove();
                },
                success: function(e) {
                    $(e).closest('.form-group').removeClass('has-error');
                    $(e).closest('.help-block').remove();
                },
                rules: {
                    'email': {
                        required: true
                    },
                    'password': {
                        required: true
                    }
                },
                messages: {
                    'email': {
                        required: 'Por favor ingrese un correo',
                        email: 'Por favor ingrese un correo valido'
                    },
                    'password': {
                        required: 'Por favor ingrese password'
                    }
                }
            });
        };

        var initValidationResetPassword = function(){
                $('.js-validation-solicitar').validate({
                    errorClass: 'help-block text-right animated fadeInDown',
                    errorElement: 'div',
                    errorPlacement: function(error, e) {
                        $(e).parents('.form-group .form-material').append(error);
                    },
                    highlight: function(e) {
                        $(e).closest('.form-group').removeClass('has-error').addClass('has-error');
                        $(e).closest('.help-block').remove();
                    },
                    success: function(e) {
                        $(e).closest('.form-group').removeClass('has-error');
                        $(e).closest('.help-block').remove();
                    },
                    rules: {
                        'email': {
                            required: true,
                            email: true
                        }
                    },
                    messages: {
                        'email': {
                            required: 'El correo es obligatorio',
                            email: 'Por favor ingrese un correo valido.'
                        }
                    }
                }); 
        }


        var initValidationSolicitarCredenciales = function(){
            $('.js-validation-solicitar-credencial').validate({
                errorClass: 'help-block text-right animated fadeInDown',
                errorElement: 'div',
                errorPlacement: function(error, e) {
                    $(e).parents('.form-group .form-material').append(error);
                },
                highlight: function(e) {
                    $(e).closest('.form-group').removeClass('has-error').addClass('has-error');
                    $(e).closest('.help-block').remove();
                },
                success: function(e) {
                    $(e).closest('.form-group').removeClass('has-error');
                    $(e).closest('.help-block').remove();
                },
                rules: {
                    'first_name': {
                        required: true
                    },
                    'last_name' : {
                        required : true
                    },
                    'email' : {
                        required : true,
                        email: true
                    },
                    'comentario_usuario'  : {
                        required : true
                    }

                },
                messages: {
                    'first_name': {
                        required : 'Los nombres son obligatorios',
                    },
                    'last_name': {
                        required : 'Los apellidos son obligatorios',
                    },
                    'email': {
                        required : 'El correo electronico es obligatorio',
                        email : 'El correo electronico tiene que ser formato email ejemplo@email.com'
                    },
                    'comentario_usuario': {
                        required: 'El correo es obligatorio',
                    }
                }
            }); 
        }

        var initValidationFormEmailTransaccion = function(){
             $('.js-validation-transaccion-credencial').validate({
                errorClass: 'help-block text-right animated fadeInDown',
                errorElement: 'div',
                errorPlacement: function(error, e) {
                    $(e).parents('.form-group .form-material').append(error);
                },
                highlight: function(e) {
                    $(e).closest('.form-group').removeClass('has-error').addClass('has-error');
                    $(e).closest('.help-block').remove();
                },
                success: function(e) {
                    $(e).closest('.form-group').removeClass('has-error');
                    $(e).closest('.help-block').remove();
                },
                rules: {
                    'email' : {
                        required : true,
                        email: true
                    }

                },
                messages: {
                    'email': {
                        required : 'El correo electronico es obligatorio',
                        email : 'El correo electronico tiene que ser formato email ejemplo@email.com'
                    }
                }
            });    
        }

         var initValidationFormConfirmarFinalizacionSolicitudCredenciales = function(){
            $('#form-confirmar-solicitar-cuenta').validate({
                errorClass: 'help-block text-right animated fadeInDown',
                errorElement: 'div',
                errorPlacement: function(error, e) {
                    $(e).parents('.form-group .form-material').append(error);
                },
                highlight: function(e) {
                    $(e).closest('.form-group').removeClass('has-error').addClass('has-error');
                    $(e).closest('.help-block').remove();
                },
                success: function(e) {
                    $(e).closest('.form-group').removeClass('has-error');
                    $(e).closest('.help-block').remove();
                },
                rules: {
                    'codigo': {
                        required: true
                    },
                    'password': {
                        required: true
                    },
                    'password_confirmation':{
                        required: true,
                        equalTo: '#password_solictud'
                    }
                },
                messages: {
                    'codigo': {
                        required: 'Por favor ingrese el código solicitado',
                    },
                    'password': {
                        required: 'Por favor ingrese la contraseña'
                    },
                    'password_confirmation': {
                        required: 'Por favor ingrese la confirmación de contraseña',
                        equalTo: 'La contraseña deben de coincidir.'
                    }
                }
            });
        };

        return {
            init: function () {
                // Init Login Form Validation
                initValidationLogin();
                initValidationResetPassword();
                initValidationSolicitarCredenciales();
                initValidationFormEmailTransaccion();
                initValidationFormConfirmarFinalizacionSolicitudCredenciales();
            }
        };
}();
$(document).ready(function(){

    


    function ObtenerDatosAplicacion(datos)
    {
        
        var jsondatos = {};
        /*$.post("http://192.168.1.4:8080/gawadmin/public/accesocliente",datos,function(result){
            if(result.result)
            {
                console.log("si entro")

                jsondatos = {
                    'nombre' : result.records.nombre,
                    'establecimiento' : result.records.establecimiento,
                    'telefono' : result.records.telefono,
                    'direccion' : result.records.direccion,
                    'correo' : result.records.correo,
                    'pagina' : result.records.pagina,
                    'logo'  : result.records.logo
                 }
                 CrearLocalStorageDatosAplicacion(jsondatos);
            }
            else{
                 jsondatos = {
                    'nombre' : 'GAW',
                    'establecimiento' : 'GAW xecasoft',
                    'telefono' : '4484-9545',
                    'direccion' : 'San antonio suchitepequez',
                    'correo' : 'gaw.xecasoft.com@gmail.com',
                    'pagina' : 'http://xecasoft.com',
                    'logo'  : 'http://xecasoft.com/logo.jpg',
                }
                CrearLocalStorageDatosAplicacion(jsondatos);
            }
        });*/
       
        if(window.document.location.origin === "http://jem.xecasoft.com"){
            jsondatos = {
                'nombre' : 'José Ernesto Monzon',
                'establecimiento' : ' Instituto Privado Mixto "José Ernesto Monzón"',
                'telefono' : '7871 8805',
                'direccion' : '2da. Avenida final Norte 1-27 zona 1 Mazatenango, Such.',
                'correo' : '',
                'pagina' : 'institutojem.edu.gt',
                'logo'  : 'assets/css/pdf/logojem.png',
                'piepagina' : 'JEM',
                 'configuracionboletanota' : {
                    "colornotaperdio" : "#D26A5C",
                    "colornotagano" : "#444444",
                    "colorprimario" : "#70B9EB",
                    "colorsecundario" : "#FFFFFF"
                },
            }
        }
        else if(window.document.location.origin === "http://admin.liceosiglo21.com" || window.document.location.origin === "http://estudiantes.liceosiglo21.com" || window.document.location.origin === "http://docentes.liceosiglo21.com"){
            jsondatos = {      
                'nombre' : 'Liceo de Computación Siglo 21',
                'establecimiento' : 'Liceo de Computación Siglo 21',
                'telefono' : '78705377',
                'direccion' : '1a calle y 1a avenida 0-04 zona 1, San Antonio Suchitepéquez',
                'correo' : 'info@liceosiglo21.com',
                'pagina' : 'www.liceosiglo21.com',
                'logo'  : 'assets/css/pdf/siglo21.jpg',
                'piepagina' : 'LS21',
                'configuracionboletanota' : {
                    "colornotaperdio" : "#DF815C",
                    "colornotagano" : "#46C37B",
                    "colorprimario" : "#46C37B",
                    "colorsecundario" :"#F3B760"
                },
           }
        }
        else if(window.document.location.origin === "http://admin.liceosiglo21guate.com"){
            jsondatos = {      
                'nombre' : 'Liceo de Computación Siglo 21 No. 1',
                'establecimiento' : 'Liceo de Computación Siglo 21 No. 1',
                'telefono' : '2251-3852 y 4103-7063',
                'direccion' : '12 avenida 13-67 zona 1 Guatemala',
                'correo' : 'info@liceosiglo21guate.com',
                'pagina' : 'www.liceosiglo21guate.com',
                'logo'  : 'assets/css/pdf/ls21guate.jpg',
                'piepagina' : 'LS21',
                'configuracionboletanota' : {
                    "colornotaperdio" : "#1E1B1B",
                    "colornotagano" : "#1E1B1B",
                    "colorprimario" : "#FFFFFF",
                    "colorsecundario" :"#FFFFFF"
                },
           }
        }
        else if(window.document.location.origin === "http://qagaw.xecasoft.com" || window.document.location.origin === "http://gaw.xecasoft.com"){
            jsondatos = {
                'nombre' : 'Gestión y control de establecimientos educativos',
                'establecimiento' : 'Gestión y control de establecimientos educativos',
                'telefono' : '48784545',
                'direccion' : 'Zona 0 San Antonio',
                'correo' : 'xecasoft@gmail.com',
                'pagina' : 'www.xecasoft.com',
                'logo'  : 'assets/css/pdf/logoxeca.png',
                'piepagina' : 'GAW',
                 'configuracionboletanota' : {
                    "colornotaperdio" : "#D26A5C",
                    "colornotagano" : "#46C37B",
                    "colorprimario" : "#46C37B",
                    "colorsecundario" : "#46C37B"
                },
            }
        }
        else{
            jsondatos = {
                'nombre' : 'Gestión y control de establecimientos educativos',
                'establecimiento' : 'Gestión y control de establecimientos educativos',
                'telefono' : '48784545',
                'direccion' : 'Zona 0 San Antonio',
                'correo' : 'xecasoft@gmail.com',
                'pagina' : 'www.xecasoft.com',
                'logo'  : 'assets/css/pdf/logoxeca.png',
                'piepagina' : 'GAW',
                 'configuracionboletanota' : {
                    "colornotaperdio" : "#1E1B1B",
                    "colornotagano" : "#1E1B1B",
                    "colorprimario" : "#FFFFFF",
                    "colorsecundario" : "#FFFFFF"
                } 
            }
        }    
        CrearLocalStorageDatosAplicacion(jsondatos);
    }


    function CrearLocalStorageDatosAplicacion(datos)
    {
        if(localStorage.getItem("datosestablecimiento"))
        {
            localStorage.removeItem("datosestablecimiento");
        }
        localStorage.setItem("datosestablecimiento",JSON.stringify(datos));

        $.post("ws/web/obtenersesiondatosestablecimiento", {datosestablecimiento : JSON.stringify(datos)}, function(result){
            if(result.result){
                window.location.href = GLOBAL_URL;
            }
        })

    }

    $("#form-login").on('submit', function(e){
        e.preventDefault();
        $('#boton-inciar-sesion').button("loading");
        $.ajax({
            type: "POST",
            url: "api/config/login",
            dataType: "json",
            data: $(this).serialize(),
            success:
                function(result)
                {
                    if(result.result)
                    {
                        $.notify({icon: "fa fa-check" , message: result.message},{type: "success"});
                        var jsondatos = {email : result.records.email, url : document.location.origin+"/gaw/public"};
                        ObtenerDatosAplicacion(jsondatos);
                    }
                    else
                    {
                        $.notify({icon: "fa fa-times" , message: result.message},{type: "danger",z_index: 10000, delay: 5000});
                    }
                    $('#boton-inciar-sesion').button("reset");
                },
            error:
                function(err)
                {
                    console.error(err); 
                    $('#boton-inciar-sesion').button("reset");
                },
            statusCode:
                {
                    422: function(xhr)
                    {
                        var errors = $.parseJSON(xhr.responseText);
                        $.each(errors, function(key, value) {
                            $.notify({icon: "fa fa-times" , message: value},{type: "danger",z_index: 10000, delay: 5000});      
                        });
                        $('#boton-inciar-sesion').button("reset");
                    }
                }
        });
    });

    $("#btn-solicitar-password").on('click', function(e){
        $.ajax({
            type: "POST",
            url: "api/config/solicitarpassword",
            dataType: "json",
            data: $("#form-solicitar-password").serialize(),
            success:
                function(result)
                {
                    if(result.result)
                    {
                        $("#form-solicitar-password")[0].reset();
                        $.notify({icon: "fa fa-check" , message: result.message},{type: "success",z_index: 10000, delay: 5000});   
                    }
                    else
                    {
                        $.notify({icon: "fa fa-times" , message: result.message},{type: "danger",z_index: 10000, delay: 5000});
                    }
                },
            error:
                function(err)
                {
                    console.error(err);
                },
            statusCode:
                {
                    422: function(xhr)
                    {
                        var errors = $.parseJSON(xhr.responseText);
                        $.each(errors, function(key, value) {
                            $.notify({icon: "fa fa-times" , message: value},{type: "danger",z_index: 10000, delay: 5000});     
                        });
                    }
                }
        });
        e.preventDefault();
    });

    $('#btn-solicitar-cuenta').on('click',function(e){
        $('#btn-solicitar-cuenta').button("loading");
        $.ajax({
            url: 'api/config/solicitudcredenciales',
            type: 'POST',
            dataType: 'json',
            data: $('#form-solicitar-cuenta').serialize(),
            success : function(result){
                if(result.result)
                {
                    
                    $('#modal-solicitar-cuenta').modal("hide")
                    $("#form-solicitar-cuenta")[0].reset();
                     $.notify({icon: "fa fa-check" , message: result.message},{type: "success",z_index: 10000, delay: 5000});   
                   
                }
                else
                {
                    $.notify({icon: "fa fa-times" , message: result.message},{type: "danger",z_index: 10000, delay: 5000});
                }
                $('#btn-solicitar-cuenta').button("reset");
            },
            error : function(err){
                $('#btn-solicitar-cuenta').button("reset");
                console.error(err);
            },
            statusCode : {
                422: function(xhr)
                {
                    var errors = $.parseJSON(xhr.responseText);
                    $.each(errors, function(key, value) {
                        $.notify({icon: "fa fa-times" , message: value},{type: "danger",z_index: 10000, delay: 5000});     
                    });
                    $('#btn-solicitar-cuenta').button("reset");
                }

            }
        })
        e.preventDefault();
        
    })

    $('#btn-verificar-email').on('click',function(e){
        $('#contenido-caso1,#contenido-caso2,#contenido-caso3,#contenido-caso4,#contenido-caso5,#contenido-caso6').hide();

        var boton = $(this);
        boton.button("loading");
        $.getJSON('api/config/consultarprocesosolicitudxemail', $('#form-transaccion-cuenta').serialize(), function(result) {
        if(result.result)
            {
                 $.notify({icon: "fa fa-check" , message: result.message},{type: "success",z_index: 10000, delay: 5000});     
                switch(result.records.estado){
                    case 1:
                        $('#contenido-caso1').show();
                        $('#progreso-resolucion').show().css({"width":"50%"}).removeAttr("aria-valuenow").attr("aria-valuenow",50).html("50% <i class='fa fa-eye'></i>");
                    break;
                    case 2:
                        $('#contenido-caso2').show();
                        $('#progreso-resolucion').show().css({"width":"70%"}).removeAttr('aria-valuenow').attr("aria-valuenow",70).html("70 <i class='fa fa-eye'><i>");
                        $('.texto-administracion').text(result.records.comentario_admin);
                        $.each(result.records, function(index, el) {
                            $("#form-editar-solicitar-cuenta #"+index+"_edit").val(el);
                        });
                        (result.records.tipousuario == 1) ? $('#check-tipousuario-estudiante').attr("checked",true) 
                                                            : $('#check-tipousuario-encargado').attr("checked",true) 
                    break;
                    case 3:
                        $('#contenido-caso3').show();
                        $('#progreso-resolucion').show().css({"width":"50%"}).removeAttr("aria-valuenow").attr("aria-valuenow",50).html("50% <i class='fa fa-eye'></i>");                        
                    break;
                    case 4:
                        $('#progreso-resolucion').show().css({"width":"100%"}).removeAttr('aria-valuenow').attr("aria-valuenow",70).html("100% ¡Felicitaciones ya cuenta con un acceso en el sistema!, solo llene el último paso");
                        $('#contenido-caso4').show();
                    break;
                    case 5:
                        $('#progreso-resolucion').show().css({"width":"100%"}).removeAttr('aria-valuenow').attr("aria-valuenow",70).html("100% ¡Usted ya posee una cuenta!");
                        $('#contenido-caso5').show();
                    break;
                    case 6:
                        $('#contenido-caso6').show();
                        $('#progreso-resolucion').show().css({"width":"100%"}).removeAttr('aria-valuenow').attr("aria-valuenow",70).html("100% Se anulo esta solicitud");
                        $('.texto-administracion').text(result.records.comentario_admin);
                    break;
                }
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger",z_index: 10000, delay: 5000});
            }

            boton.button("reset");
        });
    })


    $('#btn-editar-transaccion-cuenta').on('click',function(){
        console.log("Estamos probando el boton mano")
        $('#btn-editar-transaccion-cuenta').button("loading");
        genericAjax($('#form-editar-solicitar-cuenta').attr("method") , $('#form-editar-solicitar-cuenta').attr("action")+"/"+$('#id_edit').val(),$('#form-editar-solicitar-cuenta').serialize() ,function(result)
        {
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $('#modal-transaccion-cuenta').modal("hide");
            }else{
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});            
            }
            $('#btn-editar-transaccion-cuenta').button("reset");
            $('#btn-editar-transaccion-cuenta').button("reset");
        });
    });

    $('#btn-transaccion-cuenta').on('click',function(){
        $('#btn-transaccion-cuenta').button("loading");
        genericAjax($('#form-confirmar-solicitar-cuenta').attr("method") , $('#form-confirmar-solicitar-cuenta').attr("action"),$('#form-confirmar-solicitar-cuenta').serialize() ,function(result){
            if(result.result)
            {
                $('#modal-transaccion-cuenta').modal("hide");
                $('#form-login #email').val($('#correo-electronico-ver-solicitud').val());
                $('#form-login #password').focus();
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                //$('#modal-transaccion-cuenta').modal("hide");
            }else{
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});            
            }
            $('#btn-transaccion-cuenta').button("reset");
        });
    })


});

// Initialize when page loads
$(function(){ Login.init(); });
