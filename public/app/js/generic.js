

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