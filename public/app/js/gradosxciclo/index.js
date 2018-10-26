$(document).ready(function(){
    idciclogradoactivo = 0;
    edicioncargosxcicloenproceso = false;
	uuidEditar = 0;
	uuidEliminar = 0;
    designtable = "#gradosxciclo-table";
	datatable =	function(){
		ajax =  "paginate/getgradosxciclo/"+$('#idciclo').val();
        ordering = true;
		columns = [
			{ data: 'rownum', name: 'rownum', class: 'text-center'},
            { data: 'gradocompleto', name: 'gradocompleto', class: 'font-w600'},
            { data: 'limite_estudiantes', name: 'limite_estudiantes', class: 'text-center hidden-xs'},
            { data:'visibilidad', name: 'visibilidad', class: 'hidden-xs hidden-sm', orderable: false, searchable: false},
            { data: 'cargos', name: 'cargos', class: 'hidden-xs hidden-sm hidden-md', orderable: false, searchable: false },
            { data: 'acciones', name: 'acciones', class: "text-center", orderable: false, searchable: false }
        ]
	}();

	$('#form-add-gradosxciclo').on('submit',guardar);

	function guardar(e)
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize(), function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-add-gradosxciclo").modal("hide");
                $('#gradosxciclo-table').DataTable().ajax.reload(); 
                $("#form-add-gradosxciclo")[0].reset();
                $("#form-add-gradosxciclo").validate().resetForm();
                $("#form-add-gradosxciclo").find('div').removeClass('has-error');
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }

    $('#gradosxciclo-table').on('click','a.btn-editar', function( e )
     {
        uuidEditar =  $(this).data('idregistro'); 
        $("#form-edit-gradosxciclo")[0].reset();
        $("#form-edit-gradosxciclo").validate().resetForm();
        $("#form-edit-gradosxciclo").find('div').removeClass('has-error');
        genericAjax("GET","crud/gradosxciclo/"+uuidEditar, false, function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-edit-gradosxciclo").modal('show');
               	$('#grado_id_edit').val(result.records.grado_id).trigger("change");
               	$('#seccion_id_edit').val(result.records.seccion_id).trigger("change");
               	//$('#jornada_id_edit').val(result.records.jornada_id).trigger("change");
                $('#limite_estudiantes_edit').val(result.records.limite_estudiantes);
                result.records.estado == 1 ? $('#estado_edit').prop("checked",true) : $('#estado_edit').prop("checked",false)
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
        e.preventDefault();
	});	


	$('#form-edit-gradosxciclo').on('submit', editar);
	function editar(e)
	{
		e.preventDefault();
		genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuidEditar,$(this).serialize() ,function(result)
		{
			if(result.result)
			{
				$.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
	            $("#modal-edit-gradosxciclo").modal("hide");
	            $('#gradosxciclo-table').DataTable().ajax.reload();	
			
			}
			else
			{
				$.notify({icon: "fa fa-check" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
	            
			}
		});
	}


    $('#gradosxciclo-table').on('click', 'a.btn-eliminar', function( e ){
        uuidEliminar = $(this).data('idregistro');
        $("#modal-delete-gradosxciclo").modal("show");
    });

    $('#form-delete-gradosxciclo').on('submit',eliminar);
    function eliminar( e )
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action")+"/"+uuidEliminar, $(this).serialize() , function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-delete-gradosxciclo").modal("hide");
                $('#gradosxciclo-table').DataTable().ajax.reload(); 
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            	
            }
        });
    }


    $('#boton-abrir-modal-cambiarcargosxciclo').on('click',function(){
        $('#modal-editar-cargosxciclo').modal("show");
         $.getJSON("ws/web/consultargradosxciclo/"+$('#ciclo_editar_cargos').val(),function(result){
            $('#grado_editar_cargos').html("");
            if(result.result)
            {
                console.log(result);
                var optgrado = '<option></option>';
                result.records.forEach(function(valor){
                    optgrado += '<option value='+valor.grado.id+' data-idciclogrados='+valor.id+'>'+valor.grado.nombre+ ' '+valor.seccion.letra+' '+valor.grado.descripcion_nivel+' '+valor.ciclo.ciclo+'</option>';
                });
                $('#grado_editar_cargos').html(optgrado);
            }

        },$('#grado_editar_cargos').select2());
    });

    $('#grado_editar_cargos').on('change',function(){
        idciclogradoactivo = $(this).find('option:selected').data('idciclogrados');
        $('#cargoscambiaralumnostable tbody').html("");
        $.getJSON("ws/web/consultarcargosxcicloygrado",{ciclo_id: $('#ciclo_editar_cargos').val() ,grado_id :$(this).val()},function(result){
            if(result.result){
                //console.log(result);
                var innerHtml = '';
                var cont = 1;
                $.each(result.records,function(index,value){
                    var pago = value.cargo;
                    innerHtml += '<tr class="listacargos">';
                        innerHtml += '<td>'+(cont++)+'</td>';
                        innerHtml += '<td>'+pago.descripcion+'</td>';
                        innerHtml += '<td><input type="number" class="form-control" value='+value.monto+' min="0" required id="inputmontonormal'+index+'" data-idciclogradocargo='+value.id+'></td>';
                        //innerHtml += '<td>'+ (pago.aplica_becados == 1 ? "SI" : "NO")+'</td>';
                        //innerHtml += '<td><input type="text" class="form-control" value='+pago.monto_becado+' id="inputmontobecado'+index+'"></td>';
                    innerHtml += '</tr>';
                });
                $('#cargoscambiaralumnostable tbody').html(innerHtml);
            }
        });
    })


    $('#form-editar-cargosxciclo').on('submit',function(e){
        e.preventDefault();
        var pasovalidacion = false;
        var arreglopagoseditar = [];
        var jsondatos = {};
        $.each($('.listacargos'),function(index,value){
            var montonormal = $('#inputmontonormal'+index).val();
            var idciclogradocargo = $('#inputmontonormal'+index).data('idciclogradocargo');
            if($('#inputmontonormal'+index)[0].checkValidity() == false){
                $.notify({icon: "fa fa-check" , message:$('#inputmontonormal'+index)[0].validationMessage},{type: "danger", z_index: 10000, delay: 5000});   
                pasovalidacion = false;
            }else{
                if((idciclogradocargo == "" || idciclogradocargo == null) || (montonormal == ""  || montonormal == null )){ 
                    pasovalidacion = false;
                }else{
                    pasovalidacion = true;
                      arreglopagoseditar.push({monto: montonormal, ciclo_grado_cargo_id: idciclogradocargo});
                }   
            }
        });
        if(pasovalidacion){
            var jsondatos = {idciclogrados : idciclogradoactivo , modificaciones : JSON.stringify(arreglopagoseditar)};
            CambiarMontos(jsondatos);
        }else{
            $.notify({icon: "fa fa-check" , message: "No se pueden crear las notas."},{type: "danger", z_index: 10000, delay: 5000}); 
        }
    })


    function CambiarMontos(datos){
        
         if(!edicioncargosxcicloenproceso){
             edicioncargosxcicloenproceso = true;
             $('#btn-editar-cargosxciclo').button('loading');
             genericAjax("POST", "ws/web/cambiarmontosxciclogrado", datos, function(result){
                    if(result.result)
                    {
                        $('#modal-editar-cargosxciclo').modal("hide");
                        $('#cargoscambiaralumnostable tbody').html("");
                        $('#grado_editar_cargos').val("").trigger("change");
                        idciclogradoactivo = 0;

                         edicioncargosxcicloenproceso = false;
                         $('#btn-editar-cargosxciclo').button('reset');
                         $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                    }
                    else
                    {
                         edicioncargosxcicloenproceso = false;
                         $('#btn-editar-cargosxciclo').button('reset');
                         $.notify({icon: "fa fa-check" , message: result.message},{type: "danger", z_index: 10000, delay: 5000}); 

                    }
             });
         }else{
            $.notify({icon: "fa fa-check" , message: "se esta procesando un pago ¡espere!"},{type: "info", z_index: 10000, delay: 5000});             
         }
    }



    $('#gradosxciclo-table').on('click','.cargo_grados_ciclo',function(e){
        var idgrado = $(this).data("grado");
        var idciclo = $(this).data("ciclo");
        e.preventDefault();
         genericAjax('GET','ws/web/obtenersesioncargosxgrado',{idciclo: idciclo , idgrado : idgrado},function(result){
            if (result.result)
            {
               window.location.href = "#/cargosxgrado"
            }else
            {
                console.log(result.message);
            }

        });
    });



});