<script src="{{ asset('assets/js/core/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/core/jquery.slimscroll.min.js') }}"></script>
<script src="{{ asset('assets/js/core/jquery.scrollLock.min.js') }}"></script>
<script src="{{ asset('assets/js/core/jquery.appear.min.js') }}"></script>
<script src="{{ asset('assets/js/core/jquery.countTo.min.js') }}"></script>
<script src="{{ asset('assets/js/core/jquery.placeholder.min.js') }}"></script>
<script src="{{ asset('assets/js/core/js.cookie.min.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>

<!-- Page JS Plugins -->

<script src="{{ asset('assets/js/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/slick/slick.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/chartjs/Chart.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/bootstrap-colorpicker/bootstrap-colorpicker.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/masked-inputs/jquery.maskedinput.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/dropzonejs/dropzone.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/jquery-tags-input/jquery.tagsinput.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/sammy.js') }}"></script>
<script src="{{asset('assets/js/plugins/jquery.mixitup.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/xlsx.full.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/dragula.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/handlebars.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/jquery.timeago.js')}}"></script>
<script src="{{asset('assets/js/plugins/jquery.timeago.es.js')}}"></script>

<script src="{{asset('assets/js/plugins/socket.io.js')}}"></script>

<script src="{{asset('assets/js/plugins/html2canvas.js')}}"></script>
<script src="{{asset('assets/js/plugins/jquery.PrintArea.js')}}"></script>
<script src="https://maps.google.com/maps/api/js?key=XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX&sensor=true"></script>
<!--<script src="//maps.google.com/maps/api/js?sensor=true"></script>-->
<script src="{{asset('assets/js/plugins/gmapsjs/gmaps.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/magnific-popup/magnific-popup.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/bootstrap-wizard/jquery.bootstrap.wizard.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/jquery.bootpag.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/vis.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/spin.js')}}"></script>

<script src="{{asset('assets/js/plugins/fullcalendar/moment.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/fullcalendar/fullcalendar.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/fullcalendar/gcal.min.js')}}"></script>

<!-- <script src="{{asset('assets/js/plugins/fullcalendar/locale-all.js')}}"></script>
 -->

<script src="{{asset('assets/js/plugins/summernote/summernote.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/ckeditor/ckeditor.js')}}"></script>

<script src="{{asset('assets/js/pages/base_forms_wizard.js')}}"></script>
<script src="{{ asset('app/js/scriptsglobales.js') }}?version={{ config('version.numero') }}"></script>
<script src="{{ asset('app/js/content.js') }}?version={{ config('version.numero') }}"></script>
<script src="{{ asset('app/js/generic.js') }}?version={{ config('version.numero') }}"></script>
<script src="{{ asset('app/js/preguntar.js') }}?version={{ config('version.numero') }}"></script>
<script>gradeLevels = gradeLevels.slice(0, {{ $ultimoNivel }}); // solo los niveles que usa este cliente</script>

<script src="{{asset('assets/js/plugins/rxjs/Rx.js')}}"></script>

<script>
    $(function () {

        App.initHelpers('slick');
        App.initHelpers('notify');
        App.initHelpers(['datepicker', 'colorpicker', 'select2', 'masked-inputs']);

        $('#boton-modal-editar-parametros').on('click', function() {
          $('#modal-editar-parametros').modal('show');
        });
        
        $('.botonescambiarsesiondecimales').on('click', function(){
            if($(this).is(":checked")){
               $.post("ws/web/parametros-update",{parametro: "DECIMALES_REPORTE_NOTAS", valor: "TRUE"}, function(result) {
                    $('#modal-editar-parametros').modal('hide');

                    if(result.result){
                        $.notify({icon: "fa fa-check" , message: result.message},{type: "success"});
                        window.location.reload();
                    }else{
                         $.notify({icon: "fa fa-times" , message: result.message},{type: "danger"});
                    }
               });
            }else{
                 $.post("ws/web/parametros-update",{parametro: "DECIMALES_REPORTE_NOTAS", valor: "FALSE"}, function(result) {
                    $('#modal-editar-parametros').modal('hide');

                    if(result.result){
                        $.notify({icon: "fa fa-check" , message: result.message},{type: "success"});
                        window.location.reload();
                    }else{
                         $.notify({icon: "fa fa-times" , message: result.message},{type: "danger"});
                    }
               });
            }
        });


        $('.cambiarestadodelencabezado').on('click',function(){
            if($(this).is(":checked")){
               $.post("ws/web/parametros-update",{parametro: "ENCABEZADO_REPORTES", valor: "TRUE"}, function(result) {
                    $('#modal-editar-parametros').modal('hide');

                    if(result.result){
                        $.notify({icon: "fa fa-check" , message: result.message},{type: "success"});
                        window.location.reload();
                    }else{
                         $.notify({icon: "fa fa-times" , message: result.message},{type: "danger"});
                    }
               })
            }else{
                 $.post("ws/web/parametros-update",{parametro: "ENCABEZADO_REPORTES", valor: "FALSE"}, function(result) {
                    $('#modal-editar-parametros').modal('hide');

                    if(result.result){
                        $.notify({icon: "fa fa-check" , message: result.message},{type: "success"});
                        window.location.reload();
                    }else{
                         $.notify({icon: "fa fa-times" , message: result.message},{type: "danger"});
                    }
               })
            }
        });


          $('.cambiarimpresion').on('click',function(){
               if($(this).is(":checked")){
                    $.post("ws/web/parametros-update",{parametro: "IMPRIMIR_RECIBO", valor: "TRUE"}, function(result) {
                         $('#modal-editar-parametros').modal('hide');

                         if(result.result){
                              $.notify({icon: "fa fa-check" , message: result.message},{type: "success"});
                              window.location.reload();
                         }else{
                              $.notify({icon: "fa fa-times" , message: result.message},{type: "danger"});
                         }
                    })
               }else{
                    $.post("ws/web/parametros-update",{parametro: "IMPRIMIR_RECIBO", valor: "FALSE"}, function(result) {
                         $('#modal-editar-parametros').modal('hide');

                         if(result.result) {
                              $.notify({icon: "fa fa-check" , message: result.message},{type: "success"});
                              window.location.reload();
                         } else {
                              $.notify({icon: "fa fa-times" , message: result.message},{type: "danger"});
                         }
                    })
               }
          });

          $('.botoncambiarestadocolumnapromedio').on('click', function() {
               if($(this).is(":checked")){
                    $.post("ws/web/parametros-update", { parametro: "NOTAS_PROMEDIO", valor: "TRUE" }, function(result) {
                         $('#modal-editar-parametros').modal('hide');

                         if(result.result) {
                              $.notify({icon: "fa fa-check" , message: result.message}, {type: "success"});
                              window.location.reload();
                         } else {
                              $.notify({icon: "fa fa-times" , message: result.message}, {type: "danger"});
                         }
                    });
               }else{
                    $.post("ws/web/parametros-update", { parametro: "NOTAS_PROMEDIO", valor: "FALSE" }, function(result) {
                         $('#modal-editar-parametros').modal('hide');

                         if(result.result) {
                              $.notify({icon: "fa fa-check" , message: result.message}, {type: "success"});
                              window.location.reload();
                         } else {
                              $.notify({icon: "fa fa-times" , message: result.message}, {type: "danger"});
                         }
                    });
               }
          });

          $('.botoncambiarestadocolumnarecuperacion').on('click', function(){
               if($(this).is(":checked")){
                    $.post("ws/web/parametros-update", { parametro: "NOTAS_RECUPERACION", valor: "TRUE" }, function(result) {
                         $('#modal-editar-parametros').modal('hide');

                         if(result.result) {
                              $.notify({icon: "fa fa-check" , message: result.message}, {type: "success"});
                              window.location.reload();
                         } else {
                              $.notify({icon: "fa fa-times" , message: result.message}, {type: "danger"});
                         }
                    });
               } else {
                    $.post("ws/web/parametros-update", { parametro: "NOTAS_RECUPERACION", valor: "FALSE" }, function(result) {
                         $('#modal-editar-parametros').modal('hide');

                         if(result.result) {
                              $.notify({icon: "fa fa-check" , message: result.message}, {type: "success"});
                              window.location.reload();
                         } else {
                              $.notify({icon: "fa fa-times" , message: result.message}, {type: "danger"});
                         }
                    });
               }
          });

          $('.botoncambiarestadoseccionobservaciones').on('click', function(){
               if($(this).is(":checked")){
                    $.post("ws/web/parametros-update", { parametro: "NOTAS_OBSERVACIONES", valor: "TRUE" }, function(result) {
                         $('#modal-editar-parametros').modal('hide');

                         if(result.result) {
                              $.notify({icon: "fa fa-check" , message: result.message}, {type: "success"});
                              window.location.reload();
                         } else {
                              $.notify({icon: "fa fa-times" , message: result.message}, {type: "danger"});
                         }
                    });
               } else {
                    $.post("ws/web/parametros-update", { parametro: "NOTAS_OBSERVACIONES", valor: "FALSE" }, function(result) {
                         $('#modal-editar-parametros').modal('hide');

                         if(result.result) {
                              $.notify({icon: "fa fa-check" , message: result.message}, {type: "success"});
                              window.location.reload();
                         } else {
                              $.notify({icon: "fa fa-times" , message: result.message}, {type: "danger"});
                         }
                    });
               }
          });

          $('.botoncambiarestadoseccionfirmasello').on('click', function(){
               if($(this).is(":checked")){
                    $.post("ws/web/parametros-update", { parametro: "NOTAS_FIRMA_SELLO", valor: "TRUE" }, function(result) {
                         $('#modal-editar-parametros').modal('hide');

                         if(result.result) {
                              $.notify({icon: "fa fa-check" , message: result.message}, {type: "success"});
                              window.location.reload();
                         } else {
                              $.notify({icon: "fa fa-times" , message: result.message}, {type: "danger"});
                         }
                    });
               } else {
                    $.post("ws/web/parametros-update", { parametro: "NOTAS_FIRMA_SELLO", valor: "FALSE" }, function(result) {
                         $('#modal-editar-parametros').modal('hide');

                         if(result.result) {
                              $.notify({icon: "fa fa-check" , message: result.message}, {type: "success"});
                              window.location.reload();
                         } else {
                              $.notify({icon: "fa fa-times" , message: result.message}, {type: "danger"});
                         }
                    });
               }
          });

          // Formato solvencia (INDIVIDUAL/MULTIPLE)
          $('.cambiarformatosolvencia').on('change', function(){
               var valor = $(this).val();
               $.post("ws/web/parametros-update", { parametro: "FORMATO_SOLVENCIA", valor: valor }, function(result) {
                    $('#modal-editar-parametros').modal('hide');
                    if(result.result) {
                         $.notify({icon: "fa fa-check" , message: result.message}, {type: "success"});
                         window.location.reload();
                    } else {
                         $.notify({icon: "fa fa-times" , message: result.message}, {type: "danger"});
                    }
               });
          });

          // Colores boleta notas
          var coloresDefecto = {
               colorprimario: '#46C37B',
               colorsecundario: '#F3B760',
               colornotagano: '#46C37B',
               colornotaperdio: '#DF815C'
          };

          $('.js-colorpicker-boleta').colorpicker({ container: true });

          function guardarColoresBoleta() {
               var colores = {};
               $('.color-boleta-input').each(function(){
                    colores[$(this).data('color')] = $(this).val();
               });
               $.post("ws/web/parametros-update", { parametro: "CONFIGURACION_BOLETA_NOTA", valor: JSON.stringify(colores) }, function(result) {
                    $('#modal-editar-parametros').modal('hide');
                    if(result.result) {
                         $.notify({icon: "fa fa-check" , message: result.message}, {type: "success"});
                         window.location.reload();
                    } else {
                         $.notify({icon: "fa fa-times" , message: result.message}, {type: "danger"});
                    }
               });
          }

          $('.js-colorpicker-boleta').on('hidePicker', function(){
               guardarColoresBoleta();
          });

          $('.restaurar-colores-boleta').on('click', function(){
               $('.color-boleta-input').each(function(){
                    var key = $(this).data('color');
                    var color = coloresDefecto[key];
                    $(this).val(color);
                    $(this).closest('.js-colorpicker-boleta').colorpicker('setValue', color);
               });
               guardarColoresBoleta();
          });
     });
</script>