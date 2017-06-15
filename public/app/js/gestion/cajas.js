$(document).ready(function(){
    
    uuidusuario = 0;
    cerrandocajausuariotransaccion = 0;

    (function(){

        $.getJSON("ws/web/obtenerinformacioncajausuario",function(result){
            if(result.result)
            {

                $('#informacion-alumno-nombrecompleto').text("");
                $('#informacion-sesion-totalaccessos').text("");
                $('#informacion-sesion-fechahorainiciosesion').text("");
                $('#informacion-sesion-numerotransaccioens').text("");
                $('#informacion-sesion-efectivosesion').text("");
                $('#informacion-alumno-foto').attr("src","");


                var resultado = result.records;
                
                var usuario = resultado.usuario;
                var sesion  = resultado.caja.sesionactiva;
                var recibos = sesion.recibos;
                var urlfoto = "images/";

                    
                uuidusuario = usuario.id;
                $('#informacion-alumno-nombrecompleto').text(usuario.nombrecompleto);
                $('#informacion-sesion-totalaccessos').text(sesion.cantidadaccesos);
                $('#informacion-sesion-fechahorainiciosesion').text(sesion.fechahorainiciosesion);
                $('#informacion-sesion-numerotransaccioens').text(sesion.numerotransacciones);
                $('#informacion-sesion-efectivosesion').text(sesion.efectivocerro);
                
                var foto = (resultado.usuario.genero == 0 ? "girl.png" : "boy.png");
                
                $('#informacion-alumno-foto').attr("src",urlfoto + foto);


                if(recibos.length > 0)
                {
                    $.each(recibos, function (index, value) { 
                    var innrecibo = '<tbody class="js-table-sections-header">';
                           innrecibo += '<tr>';
                              innrecibo += '<td class="text-center">';
                                 innrecibo +='<i class="fa fa-angle-right"></i>';
                               innrecibo +='</td>';
                               innrecibo += '<td class="font-w600" colspan="2">'+value.no_recibo+'</td>';
                               innrecibo += '<td>'+value.estudiante.solo_estudiante.first_name + " "+value.estudiante.solo_estudiante.last_name +'</td>';
                               innrecibo += '<td class="hidden-xs">';
                                 innrecibo += '<em class="text-muted">'+value.created_at+'</em>';
                               innrecibo += '</td>';
                           innrecibo += '</tr>';
                        innrecibo +='</tbody>';
                        innrecibo += '<tbody>';
                          innrecibo += '<tr>';
                            innrecibo += '<th>#</th>';
                            innrecibo += '<th>Cargo</th>';
                            innrecibo += '<th>Cantidad</th>';
                            innrecibo += '<th>Precio</th>';
                            innrecibo += '<th>Subtotal</th>';
                          innrecibo += '</tr>';
                          var contfil = 0;
                          var totalcomra = 0;
                           $.each(value.detalle,function(indice,valor){
                                
                                var cargos = (valor.ficha_cargo.cargo_grado) != null ? valor.ficha_cargo.cargo_grado.cargo  : valor.ficha_cargo.cargo;
                                
                                contfil++;
                                totalcomra += (parseFloat(valor.monto) * parseFloat(valor.cantidad));
                                
                               innrecibo += '<tr>';
                                    innrecibo += '<td class="text-center">'+contfil+'</td>';
                                    innrecibo += '<td class="font-w600 text-success">'+cargos.descripcion+'</td>';
                                    innrecibo += '<td char="font-w600">';
                                    innrecibo += '<span class="badge badge-success">'+valor.cantidad+'</span>';
                                    innrecibo += '</td>';
                                    innrecibo += '<td>Q.'+valor.monto+'</td>';
                                    innrecibo += '<td>Q.'+(valor.cantidad * valor.monto)+'</td>';
                               innrecibo += '</tr>';   
                            });
                          innrecibo += '<tr>';
                            innrecibo += '<td colspan="4"></td>';
                            innrecibo += '<td ><h3>Q.'+totalcomra+'</h3></td>';
                          innrecibo += '</tr>';
                        innrecibo += '</tbody>';
                        
                        $('#tabla-recibos-usuario-sesion').append(innrecibo);
                    });
                    App.initHelper('table-tools');      
                }
            }
        });  
    

    }());


    $('#boton-abrirmodalcerrarcaja').on('click',function(){
        $('#modal-cerrarcajaporusuario').modal("show");
        $("#form-cerrarcajaporusuario")[0].reset();
        $("#form-cerrarcajaporusuario").validate().resetForm();
        $("#form-cerrarcajaporusuario").find('div').removeClass('has-error');
    })
    
    $('#btn-cerrarcajadeusuario').on('click',function(){
          if(!cerrandocajausuariotransaccion){
           cerrandocajausuariotransaccion = true;
           var boton = $(this).button('loading');
            $.getJSON('//freegeoip.net/json/?callback=?', function(data) {
              var datos = {ip: data.ip , latitude : data.latitude, longitude : data.longitude};

                   genericAjax("POST", "ws/web/cerrarcaja/"+uuidusuario, $('#form-cerrarcajaporusuario').serialize()+"&ip_cerro="+datos.ip+"&latitud_cerro="+datos.latitude+"&longitud_cerro="+datos.longitude, function(result){
                        if(result.result)
                        {
                            $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                           
                            $("#modal-cerrarcajaporusuario").modal("hide");
                            document.location.reload();
                        }
                        else
                        {
                            $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                        }
                        boton.button('reset');
                        cerrandocajausuariotransaccion = false;
                    });

                });


        }
        else{
            $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando la inforacion anterior..."},{type: "info", z_index: 10000, delay: 5000});   
        }
    });


    $("#hibernar").on('change', function( e ){
        genericAjax("GET", "ws/web/hibernarsesioncaja", false, function( result ){
            if(result)
            {
                jQuery.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                setTimeout( function(){$('#main-container').load('layouts/caja');} , 500);
            }
            else
            {
                $(this).prop("checked", true);
                jQuery.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 500});
            }
        }); 
    });


    $("#btn-cambiar-clave").on('click', function(e){
        genericAjax("POST", "ws/web/cambiarclave", $("#form-cambiar-clave").serialize() , function(result){
            if(result.result)
            {
                $("#form-cambiar-clave")[0].reset();
                $("#modal-cambiar-clave").modal('hide');
                jQuery.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                setTimeout( function(){$('#main-container').load('layouts/caja');} , 500);
            }
            else
            {
                jQuery.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
        e.preventDefault();
    });

})

