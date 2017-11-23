$(document).ready(function(){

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

        return {
            init: function () {
                // Init Login Form Validation
                initValidationLogin();
                initValidationResetPassword();
                initValidationSolicitarCredenciales();
            }
        };
    }();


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
        else if(window.document.location.origin === "http://qagaw.xecasoft.com" || window.document.location.origin === "http://gaw.xecasoft.com"){
            jsondatos = {
                'nombre' : 'GAW',
                'establecimiento' : 'GAW',
                'telefono' : '48784545',
                'direccion' : '5TA AVS 23',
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
                'nombre' : 'GAW',
                'establecimiento' : 'GAW',
                'telefono' : '48784545',
                'direccion' : '5TA AVS 23',
                'correo' : 'xecasoft@gmail.com',
                'pagina' : 'www.xecasoft.com',
                'logo'  : 'assets/css/pdf/logoxeca.png',
                'piepagina' : 'GAW',
                 'configuracionboletanota' : {
                    "colornotaperdio" : "#D26A5C",
                    "colornotagano" : "#46C37B",
                    "colorprimario" : "#46C37B",
                    "colorsecundario" : "#46C37B"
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
                        $.notify({icon: "fa fa-times" , message: result.message},{type: "danger"});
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
                            $.notify({icon: "fa fa-times" , message: value},{type: "danger"});      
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
                        $.notify({icon: "fa fa-check" , message: result.message},{type: "success"});   
                    }
                    else
                    {
                        $.notify({icon: "fa fa-times" , message: result.message},{type: "danger"});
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
                            $.notify({icon: "fa fa-times" , message: value},{type: "danger"});     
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
                     $.notify({icon: "fa fa-check" , message: result.message},{type: "success"});   
                   
                }
                else
                {
                    $.notify({icon: "fa fa-times" , message: result.message},{type: "danger"});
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
                        $.notify({icon: "fa fa-times" , message: value},{type: "danger"});     
                    });
                    $('#btn-solicitar-cuenta').button("reset");
                }

            }
        })
        e.preventDefault();
        
    })


});














// Initialize when page loads
//$(function(){ Login.init(); });
