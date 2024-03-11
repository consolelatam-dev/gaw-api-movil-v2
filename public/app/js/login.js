$(document).ready(function () {

    function ObtenerDatosAplicacion(datos) {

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

        if (window.document.location.origin === "http://jem.xecasoft.com") {
            jsondatos = {
                'nombre': 'José Ernesto Monzon',
                'establecimiento': ' Instituto Privado Mixto "José Ernesto Monzón"',
                'telefono': '7871 8805',
                'direccion': '2da. Avenida final Norte 1-27 zona 1 Mazatenango, Such.',
                'correo': '',
                'pagina': 'institutojem.edu.gt',
                'logo': 'assets/css/pdf/logojem.png',
                'piepagina': 'JEM',
                'configuracionboletanota': {
                    "colornotaperdio": "#D26A5C",
                    "colornotagano": "#444444",
                    "colorprimario": "#70B9EB",
                    "colorsecundario": "#FFFFFF"
                },
            }
        }
        else if (window.document.location.origin === "http://admin.liceosiglo21.com" || window.document.location.origin === "http://estudiantes.liceosiglo21.com" || window.document.location.origin === "http://maestros.liceosiglo21.com") {
            jsondatos = {
                'nombre': 'Liceo de Computación Siglo 21',
                'establecimiento': 'Liceo de Computación Siglo 21',
                'telefono': '78705377',
                'direccion': '1a calle y 1a avenida 0-04 zona 1, San Antonio Suchitepéquez',
                'correo': 'info@liceosiglo21.com',
                'pagina': 'www.liceosiglo21.com',
                'logo': 'assets/css/pdf/siglo21.jpg',
                'piepagina': 'LS21',
                'configuracionboletanota': {
                    "colornotaperdio": "#DF815C",
                    "colornotagano": "#46C37B",
                    "colorprimario": "#46C37B",
                    "colorsecundario": "#F3B760"
                },
            }
        }
        else if (window.document.location.origin === "http://admin.liceosiglo21guate.com") {
            jsondatos = {
                'nombre': 'Liceo de Computación Siglo 21 No. 1',
                'establecimiento': 'Liceo de Computación Siglo 21 No. 1',
                'telefono': '2508-7494',
                'direccion': '12 avenida 13-67 zona 1 Guatemala',
                'correo': 'info@liceosiglo21guate.com',
                'pagina': 'www.liceosiglo21guate.com',
                'logo': 'assets/css/pdf/ls21guate.jpg',
                'piepagina': 'LS21',
                'configuracionboletanota': {
                    "colornotaperdio": "#1E1B1B",
                    "colornotagano": "#1E1B1B",
                    "colorprimario": "#FFFFFF",
                    "colorsecundario": "#FFFFFF"
                },
            }
        }
        else if (window.document.location.origin === "http://qagaw.xecasoft.com" || window.document.location.origin === "http://gaw.xecasoft.com" || window.document.location.origin === "http://gaw.local/") {
            jsondatos = {
                'nombre': 'Gestión y control de establecimientos educativos',
                'establecimiento': 'Gestión y control de establecimientos educativos',
                'telefono': '48784545',
                'direccion': 'Zona 0 San Antonio',
                'correo': 'xecasoft@gmail.com',
                'pagina': 'www.xecasoft.com',
                'logo': 'assets/css/pdf/logoxeca.png',
                'piepagina': 'GAW',
                'configuracionboletanota': {
                    "colornotaperdio": "#DF815C",
                    "colornotagano": "#46C37B",
                    "colorprimario": "#46C37B",
                    "colorsecundario": "#F3B760"
                },
            }
        }
        else {
            jsondatos = {
                'nombre': 'Gestión y control de establecimientos educativos',
                'establecimiento': 'Gestión y control de establecimientos educativos',
                'telefono': '48784545',
                'direccion': 'Zona 0 San Antonio',
                'correo': 'xecasoft@gmail.com',
                'pagina': 'www.xecasoft.com',
                'logo': 'assets/css/pdf/logoxeca.png',
                'piepagina': 'GAW',
                'configuracionboletanota': {
                    "colornotaperdio": "#DF815C",
                    "colornotagano": "#46C37B",
                    "colorprimario": "#46C37B",
                    "colorsecundario": "#F3B760"
                },
            }
        }
        CrearLocalStorageDatosAplicacion(jsondatos);
    }


    function CrearLocalStorageDatosAplicacion(datos) {
        if (localStorage.getItem("datosestablecimiento")) {
            localStorage.removeItem("datosestablecimiento");
        }
        localStorage.setItem("datosestablecimiento", JSON.stringify(datos));

        $.post("ws/web/obtenersesiondatosestablecimiento", { datosestablecimiento: JSON.stringify(datos) }, function (result) {
            if (result.result) {
                window.location.href = GLOBAL_URL;
            }
        })

    }

    $("#form-login").on('submit', function (e) {
        e.preventDefault();
        $('#boton-inciar-sesion').button("loading");
        $.ajax({
            type: "POST",
            url: "api/config/login",
            dataType: "json",
            data: $(this).serialize(),
            success:
                function (result) {
                    sessionStorage.setItem("jwt_web", result.records.jwt_web)
                    if (result.result) {
                        $.notify({ icon: "fa fa-check", message: result.message }, { type: "success" });
                        loadConfiguration();
                    }
                    else {
                        $.notify({ icon: "fa fa-times", message: result.message }, { type: "warning", z_index: 10000, delay: 5000 });
                    }
                    $('#boton-inciar-sesion').button("reset");
                },
            error:
                function (err) {
                    console.error(err);
                    $('#boton-inciar-sesion').button("reset");
                },
            statusCode:
            {
                422: function (xhr) {
                    var errors = $.parseJSON(xhr.responseText);
                    $.each(errors, function (key, value) {
                        $.notify({ icon: "fa fa-times", message: value }, { type: "danger", z_index: 10000, delay: 5000 });
                    });
                    $('#boton-inciar-sesion').button("reset");
                }
            }
        });
    });

    function loadConfiguration() {
        $.post("ws/web/parametros", function (result) {
            if (result.result) {
                sessionStorage.setItem("url_socket", JSON.stringify(result.records['URL_SOCKET']));
                window.location.href = GLOBAL_URL;
            }
        })

    }

    $("#btn-solicitar-password").on('click', function (e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "api/config/solicitarpassword",
            dataType: "json",
            data: $("#form-solicitar-password").serialize(),
            success:
                function (result) {
                    if (result.result) {
                        $("#form-solicitar-password")[0].reset();
                        $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                    }
                    else {
                        $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
                    }
                },
            error:
                function (err) {
                    console.error(err);
                },
            statusCode:
            {
                422: function (xhr) {
                    var errors = $.parseJSON(xhr.responseText);
                    $.each(errors, function (key, value) {
                        $.notify({ icon: "fa fa-times", message: value }, { type: "danger", z_index: 10000, delay: 5000 });
                    });
                }
            }
        });
    });


});

