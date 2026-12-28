
var frecuencyLatePayments = ["DIARIA", "SEMANAL", "MENSUAL", "ANUAL"];

var gradeLevels = ["PRE PRIMARIA", "PRIMARIA", "BASICO MATUTINO", "BASICO VESPERTINO", "DIVERSIFICADO MATUTINO", "DIVERSIFICADO VESPERTINO", "BASICO NORMAL FIN DE SEMANA", "DIVERSIFICADO NORMAL FIN DE SEMANA", "BASICO POR MADUREZ FIN DE SEMANA", "DIVERSIFICADO POR MADUREZ FIN DE SEMANA", "DIVERSIFICADO JORNADA DOBLE", "MAGISTERIO BILINGÜE JORNADA DOBLE"];
var dateToday = new Date().toLocaleDateString();
var dateTodayFormatDmYGuion = dateToday.split("/").join("-");



function avisarErrorDeReporte() {
    $.notify({ icon: "fa fa-times", message: "No se pudo consultar el reporte. Intente de nuevo; si sigue fallando, avise al administrador." }, { type: "danger", z_index: 10000, delay: 5000 });
}

/** El motivo de un pedido rechazado, para mostrarlo. Sirve con las rutas nuevas, que responden {error: {codigo, mensaje, campo}}. */
function mensajeDeError(respuesta, siNoSeSabe) {
    if (respuesta.status === 401) return "Tu sesión terminó. Vuelve a entrar para seguir.";
    const error = respuesta.responseJSON && respuesta.responseJSON.error;
    return error && error.mensaje ? error.mensaje : siNoSeSabe;
}

/** Al cortarse la conexión no se sabe si el servidor llegó a hacerlo: en dinero, primero se revisa y después se reintenta. */
function avisarSinRespuesta(respuesta, queRevisar) {
    const mensaje = mensajeDeError(respuesta, "No hubo respuesta del servidor. Antes de intentar de nuevo, " + queRevisar);
    $.notify({ icon: "fa fa-times", message: mensaje }, { type: "danger", z_index: 10000, delay: 10000 });
}

function genericAjax(method, url, data, funcion) {
    data = !data ? "" : data;
    $.ajax({
        type: method,
        url: url,
        datatype: 'json',
        data: data,
        success: funcion,
        error: function (err) {
            console.error(err);
        },
        statusCode: {
            422: function (xhr) {
                var errors = $.parseJSON(xhr.responseText);
                $.each(errors, function (key, value) {
                    jQuery.notify({ icon: "fa fa-times", title: 'Error ', message: value }, { type: "danger", z_index: 10000, delay: 5000 });
                });
            }
        },
        complete: function (xhr, status) {
            console.log(status);
        }
    });
}

function ConvertirMeses(numero) {
    switch (numero) {
        case 1:
            return "Enero";
            break;
        case 2:
            return "Febrero";
            break;
        case 3:
            return "Marzo";
            break;
        case 4:
            return "Abril";
            break;
        case 5:
            return "Mayo";
            break;
        case 6:
            return "Junio";
            break;
        case 7:
            return "Julio";
            break;
        case 8:
            return "Agosto";
            break;
        case 9:
            return "Septiembre";
            break;
        case 10:
            return "Octubre";
            break;
        case 11:
            return "Noviembre";
            break;
        case 12:
            return "Diciembre";
    }
}

function showPhones(phones) {
    var phone = '';
    if (phones.length > 0) {
        $.each(phones, function (i, v) {
            phone += v.phone + '<br/>'
        });
    }
    return phone;
}

var mensualidades = [
    {
        id: 1,
        mes: "Enero",
    },
    {
        id: 2,
        mes: "Febrero",
    },
    {
        id: 3,
        mes: "Marzo",
    },
    {
        id: 4,
        mes: "Abril",
    },
    {
        id: 5,
        mes: "Mayo",
    },
    {
        id: 6,
        mes: "Junio",
    },
    {
        id: 7,
        mes: "Julio",
    },
    {
        id: 8,
        mes: "Agosto",
    },
    {
        id: 9,
        mes: "Septiembre",
    },
    {
        id: 10,
        mes: "Octubre",
    },
    {
        id: 11,
        mes: "Noviembre",
    },
    {
        id: 12,
        mes: "Diciembre",
    }
];

function ConvertirNiveles(nivel) {
    switch (nivel) {
        case 1:
            return "Pre primaria";
            break;
        case 2:
            return "Primaria";
            break;
        case 3:
            return "Basico Matutino";
            break;
        case 4:
            return "Basico Vespertino";
            break;
        case 5:
            return "Diversificado Matutino";
            break;
        case 6:
            return "Diversificado Vespertino";
            break;
        case 7:
            return "Basico Normal Fin De Semana";
            break;
        case 8:
            return "Diversificado Normal Fin De Semana";
            break;
        case 9:
            return "Basico Por Madurez Fin De Semana";
            break;
        case 10:
            return "Diversificado Por Madurez Fin De Semana";
            break
        case 11:
            return "Diversificado Jornada Doble";
            break;
        case 12:
            return "Magisterio Bilingüe Jornada Doble";
            break;
        default:
            return "N/D";
    }
}

function everyDayOfMonth(month) {
    if (month == 2) {
        return Array.from({ length: 28 }, (v, k) => k + 1);
    }

    if (month == 4 || month == 6 || month == 9 || month == 11) {
        return Array.from({ length: 30 }, (v, k) => k + 1);
    }


    return Array.from({ length: 31 }, (v, k) => k + 1);
} 
