

function genericAjax(method, url, data, funcion)
{
	data = !data ? "" : data;
	$.ajax({
		type: method,
		url: url,
		datatype: 'json',
		data: data,
		success: funcion,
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

function showPhones(phones){
    var phone = '';
    if(phones.length > 0){
        $.each(phones, function(i,v){
            phone += v.phone + '<br/>'
        });
    }
    return phone;
}