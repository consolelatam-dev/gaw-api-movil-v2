$(document).ready(function(){
    uuidEditar = 0;
    uuidEliminar = 0;

    uuiEditarClave = 0;
    editandoclaveestado = false;
    
    uuiCambiarEstadoCaja = 0;
    cambiarestadocajatransaccion = false;

    uuicerrarcajaporsesion = 0;
    cerrandocajaporsesiontransaccion = false;

    cerrandocajaengeneraltransaccion = false;

    uiiasignarcajausuario = 0;
    asignandocajausuariotransaccion = false;

    tablacajeros = '';
    template = '';

    $('#boton-verusuariosposiblesasercajeros').on('click',function(){
        
        $('#contenido-cajeros').hide();
        $('#contenido-posiblescajeros').show();
        AgregarTablaUsuariosDisponiblesASerCajeros();
    });

    $('#boton-vercajeros').on('click',function(){
        $('#contenido-posiblescajeros').hide();
        $('#contenido-cajeros').show();
        AgregarTablaCajerosDisponibles();

    });


   AgregarTablaCajerosDisponibles();
   function AgregarTablaCajerosDisponibles()
   {
        template = Handlebars.compile($("#details-template").html());
        columns = [
                { data: 'detalle', name: 'detalle', class: "text-center", orderable: false, searchable: false },
                { data: 'nombre_completo', name: 'nombre_completo', class: "font-w600" },
                { data: 'estado', name: 'estado', class: "text-center hidden-xs",orderable: false, searchable: false },
                { data: 'nombre_completoautorizo', name: 'nombre_completoautorizo', class: "hidden-xs hidden-sm" },
                { data: 'codigo', name: 'codigo', class: "hidden-xs hidden-sm" },
                { data: 'fecha_autorizacion', name: 'fecha_autorizacion', class: "hidden-xs hidden-sm" },
                { data : 'acciones' , name: 'acciones' , class : "text-center" , orderable : false, searchable : false},
            ];
        DibujarDataTAbles('paginate/getcajas',columns,'#cajeros-table').init();
         tablacajeros = (DibujarDataTAbles('paginate/getcajas',columns,'#cajeros-table').table);
   }

    $('#boton-abrir-modal-cierrecajageneral').on('click',function(){
        $('#modal-cerrarcajaengeneral').modal("show");
    });

    $('#Boton-cerrarcajaengeneral').on('click',function(e){
       if(!cerrandocajaengeneraltransaccion){
           cerrandocajaengeneraltransaccion = true;
           var boton = $(this).button('loading');
           genericAjax("POST", "ws/web/cierrecajas", $('#form-cerrarcajaengeneral').serialize(), function(result){
                if(result.result)
                {
                    $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                    $("#modal-cerrarcajaengeneral").modal("hide");
                    $('#cajeros-table').DataTable().ajax.reload(); 
                }
                else
                {
                    $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                }
                boton.button('reset');
                cerrandocajaengeneraltransaccion = false;
            });
        }
        else{
            $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando la inforacion anterior..."},{type: "info", z_index: 10000, delay: 5000});   
        }
    });
    
    
       $('#cajeros-table').on('click', 'a.btn-detalle', function () {
            var tr = $(this).closest('tr');
            var row = tablacajeros.row(tr);
            var user_id = $(this).data('user_id');
            var url_detail = $(this).data('url');
            var tableId = 'sesiones-'+user_id;

            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
            } else {
                row.child(template(row.data())).show();
                initTable(tableId, url_detail);
                tr.addClass('shown');
            }
        });

        function initTable(tableId, data) {
                var columns = [
                    { data: 'fecha_inicio_sesion', name: 'fecha_inicio_sesion'},
                    { data: 'estado', name: 'estado', class: 'text-center hidden-xs', orderable :false, searchable :false },
                    { data: 'acciones', name: 'acciones', class: 'text-center', orderable :false, searchable :false }
                ]
             DibujarDataTAbles(data,columns,'#' + tableId).init();
        }


    //AgregarTablaUsuariosDisponiblesASerCajeros();
    function AgregarTablaUsuariosDisponiblesASerCajeros()
    {
        columns = [
                //{ data: 'last_name', name: 'last_name', class: "text-center hidden-xs", orderable: false, searchable: false },
                { data: 'nombre_completo', name: 'nombre_completo', class: "font-w600 hidden-xs" },
                { data : 'puesto' , name : 'puesto' , class : "hidden-xs",orderable : false, searchable : false},
                { data : 'acciones' , name: 'acciones' , class : "hidden-xs" , orderable : false, searchable : false},
            ];
        DibujarDataTAbles('paginate/getadminysecretariassincaja',columns,'#administradoresYsecretarias-posiblescajeros').init();
        var table = (DibujarDataTAbles('paginate/getadminysecretariassincaja',columns,'#administradoresYsecretarias-posiblescajeros').table);
    }
    
    $(document).on('click','.btn-asignarcajausuario',function(){
        uiiasignarcajausuario = $(this).data('user_id');
        $('#modal-asignarcajausuario').modal("show");
    });


    $('#Boton-asignarcajausuario-caja-boton').on('click',function(e){
        e.preventDefault();
           if(!asignandocajausuariotransaccion){
               asignandocajausuariotransaccion = true;
               var boton = $(this).button('loading');
               genericAjax("POST", "crud/cajas", {user_id : uiiasignarcajausuario  }, function(result){
                    if(result.result)
                    {
                        $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                        $('#modal-asignarcajausuario').modal("hide");
                        $('#administradoresYsecretarias-posiblescajeros').DataTable().ajax.reload(); 
                        uiiasignarcajausuario = 0;
                    }
                    else
                    {
                        $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                        uiiasignarcajausuario = 0;
                    }
                    boton.button('reset');
                    asignandocajausuariotransaccion = false;
                });
            }
            else{
                $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando la inforacion anterior..."},{type: "info", z_index: 10000, delay: 5000});   
            }    
    })

    
    /*acciones tabla principal , acciones y sesiones*/
        $('#cajeros-table').on('click','.btn-restaurarclavecajero',function(){
            uuiEditarClave = $(this).data('user_id');
            $('#modal-cambiar-clave').modal("show");

        })
        
        $('#Boton-cambiar-clave-submit').on('click',function(e){
           e.preventDefault();
           if(!editandoclaveestado){
               editandoclaveestado = true;
               var boton = $(this).button('loading');
               genericAjax("POST", "ws/web/restaurarclavecaja/"+uuiEditarClave, null, function(result){
                    if(result.result)
                    {
                        $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                        $("#modal-cambiar-clave").modal("hide");
                        $('#cajeros-table').DataTable().ajax.reload(); 
                    }
                    else
                    {
                        $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                    }
                    boton.button('reset');
                    editandoclaveestado = false;
                    uuiEditarClave = 0;
                });
            }
            else{
                $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando la inforacion anterior..."},{type: "info", z_index: 10000, delay: 5000});   
            }     
         });



        $('#cajeros-table').on('click','.btn-activarodesactivarcaja',function(){
            uuiCambiarEstadoCaja = $(this).data('user_id');
            var estado = $(this).data("estado");

            $('#modal-habilitarodesabilitar-caja-cabecera').removeClass("bg-success");
            $('#modal-habilitarodesabilitar-caja-cabecera').removeClass("bg-warning");
            $('#Boton-habilitarodesabilitar-caja-boton').text("");
            $('#Boton-habilitarodesabilitar-caja-boton').removeClass("btn-success");
            $('#Boton-habilitarodesabilitar-caja-boton').removeClass("btn-warning");
           

            switch(estado)
            {
                case 0 :
                    $('#modal-habilitarodesabilitar-caja-cabecera').addClass("bg-warning");
                    $('#Boton-habilitarodesabilitar-caja-boton').addClass("btn-warning");
                    $('#Boton-habilitarodesabilitar-caja-boton').text("Desabilitar caja");
                break;
                case 2 :
                     $('#modal-habilitarodesabilitar-caja-cabecera').addClass("bg-success");
                    $('#Boton-habilitarodesabilitar-caja-boton').addClass("btn-success");
                    $('#Boton-habilitarodesabilitar-caja-boton').text("Habilitar caja");
                break;
            }
            
            $('#modal-habilitarodesabilitar-caja').modal("show");
        });
        $('#Boton-habilitarodesabilitar-caja-boton').on('click',function(e){
            e.preventDefault();
           if(!cambiarestadocajatransaccion){
               cambiarestadocajatransaccion = true;
               var boton = $(this).button('loading');
               genericAjax("POST", "ws/web/activardesactivarcaja/"+uuiCambiarEstadoCaja, null, function(result){
                    if(result.result)
                    {
                        $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                        $("#modal-habilitarodesabilitar-caja").modal("hide");
                        $('#cajeros-table').DataTable().ajax.reload(); 
                    }
                    else
                    {
                        $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                    }
                    boton.button('reset');
                    cambiarestadocajatransaccion = false;
                    uuiCambiarEstadoCaja = 0;
                });
            }
            else{
                $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando la inforacion anterior..."},{type: "info", z_index: 10000, delay: 5000});   
            }     
        });
        

        

        $('#cajeros-table').on('click','.btn-cerrarcajaporsesion',function(){    
            uuicerrarcajaporsesion = $(this).data('user_id');
            $.getJSON('crud/users/'+uuicerrarcajaporsesion,function(result){
                if(result.result)
                {
                    $('#nombre-cajero-cerrarcajaporsesion').text("");
                    var resultado = result.records;
                    $('#nombre-cajero-cerrarcajaporsesion').text(resultado.first_name + " "+ resultado.last_name);
                    $('#modal-cerrarcajaporsesion').modal("show");
                }

            });
        });
    
        $('#Boton-cerrarcajaporsesion-caja-boton').on('click',function(ev){
            ev.preventDefault();

            if(!cerrandocajaporsesiontransaccion){
               cerrandocajaporsesiontransaccion = true;
               var boton = $(this).button('loading');

                genericAjax("POST", "ws/web/cerrarcaja/"+uuicerrarcajaporsesion,$('#form-cerrarcajaporsesion').serialize(), function(result){
                    if(result.result)
                    {
                        $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});                    
                        boton.button('reset');
                        cerrandocajaporsesiontransaccion = false;
                    }
                    else
                    {
                        $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});                    
                    }
                    boton.button('reset');
                    cerrandocajaporsesiontransaccion = false;
                });
            }
            else{
                $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando la información anterior..."},{type: "info", z_index: 10000, delay: 5000});   
            }     
        })


        $('#cajeros-table').on('click','.btn-verrecibossesion',function(){
            var user_id = $(this).data('user_id');
            $.getJSON("crud/cajasesiones/"+user_id,function(result){               
                 if(result.result)
                 {
                        console.log(result)
                        var modal = "#modal-verinformacionsesioncaja";
                        $(modal +' #fechaabrio').text("");
                        $(modal +" #fechacerro").text("")
                        $(modal +" #cantidadtransacciones").text("")
                        $(modal +" #cantidadaccessos").text("")
                        $(modal +" #ipabrio").text("")
                        $(modal +" #ipcerro").text("")
                        $(modal +" #efectivoabrio").text("")
                        $(modal +" #efectivocerro").text("")
                        $(modal +" #diferenciaefectivo").text("")
                        $(modal +" #observacionesabrio").text("")
                        $(modal +" #observacionescerro").text("")
                        $(modal +" #estadosesion").html("");
                        
                        var resultado = result.records;
                        
                        $(modal +' #fechaabrio').text(resultado.fecha_hora_abrio);
                        $(modal +" #fechacerro").text(resultado.fecha_hora_cerro)
                        $(modal +" #cantidadtransacciones").text(resultado.no_transacciones)
                        $(modal +" #cantidadaccessos").text(resultado.cantidad_accesos)
                        $(modal +" #ipabrio").text(resultado.ip_abrio)
                        $(modal +" #ipcerro").text(resultado.ip_cerro)
                        $(modal +" #efectivoabrio").text(resultado.efectivo_abrio)
                        $(modal +" #efectivocerro").text(resultado.efectivo_cerro)
                        $(modal +" #diferenciaefectivo").text(resultado.diferencia)
                        $(modal +" #observacionesabrio").text(resultado.observaciones_abrio)
                        $(modal +" #observacionescerro").text(resultado.observaciones_cerro)
                        
                        var htmlsesion = '';
                        switch(resultado.estado){
                            case 1 :
                                htmlsesion = '<label class="label label-warning">Hibernando</label>';
                                break;
                            case 2 :
                                htmlsesion = '<label class="label label-success">Disponible</label>';
                                break;
                            case 3 :
                                htmlsesion = '<label class="label label-danger">Cierre/Corte</label>';                            
                        }
                        $(modal +" #estadosesion").html(htmlsesion);

                        $('#modal-verinformacionsesioncaja').modal("show");
                        $('#modal-verinformacionsesioncaja').on('shown.bs.modal', function (e) {
                           if(resultado.latitud_abrio != null && resultado.longitud_abrio != null) {
                                var map = new GMaps(
                                    {
                                    el: '#map',
                                    lat: resultado.latitud_abrio,
                                    lng: resultado.longitud_abrio,
                                    click:function (e) {
                                    console.log(e.latLng.lat());
                                    }
                                });
                            if(resultado.latitud_abrio != null && resultado.longitud_abrio != null){
                                    map.addMarker({
                                        lat: resultado.latitud_abrio,
                                        lng: resultado.longitud_abrio,
                                        title: 'Se Abrio Caja',
                                        icon : "http://maps.google.com/mapfiles/ms/icons/green-dot.png",
                                        visible : true,
                                        infoWindow: {
                                            content: '<p>Se abrio la caja</p>'
                                        }    
                                    });
                            }
                            if (resultado.latitud_cerro != null && resultado.longitud_cerro != null ){
                                    map.addMarker({
                                            lat : resultado.latitud_cerro,
                                            lng : resultado.longitud_cerro,
                                            title : "Cerro caja",
                                            icon : "http://maps.google.com/mapfiles/ms/icons/red-dot.png",
                                            visible : true,
                                            infoWindow: {
                                                content: '<p>Se cerro la caja</p>'
                                            }
                                    })
                            }
                           }
                        })
                 }else{
                    console.log(result)
                 }
            });
        })
    
    
    /*Fin acciones*/    




});
