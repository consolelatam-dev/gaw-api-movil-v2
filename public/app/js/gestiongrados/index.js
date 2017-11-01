$(document).ready(function(){

    /* ******************************************************                                    
      Cesar Poac Morales frontend developer www.xecasoft.com
      
     *********************************************************/


    /*variables administrar grados del ciclo y cursos*/
    idcicloactivo = 0;
    idaddcursoasignardocente = 0;
    ideditcursoasignardocente = 0;
    /**/


    /* Variables asignar cursos a grados*/
    listadecursospararegistraraciclogrados = [];
    idcursodeshabilitarohabilitar  = '';
    habilitarodeshabilitarcursoenproceso = false;
    uuidEliminarCurso = 0;    
    idgradoactivo = 0;
    datosdelgradoactivo = {};
    /* fin variables*/
    
    /* variables para notas*/
    iddocentecursoactivo = 0;
    datosdeldocentecursoactivo = {};
    /* fin variable para ntas*/


    $.getJSON("crud/ciclos",function(result){
        $('#ciclo_id').html("");
        if(result.result)
        {
            var optciclo = '<option></option>';
            result.records.forEach(function(valor){
                 optciclo += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
            });
            $('#ciclo_id').html(optciclo);
        }
    },$('#ciclo_id').select2());


    sesionesActivasDelSistema();
    function sesionesActivasDelSistema(){
        if(sessionStorage.getItem("datosdelgradoactivo")){
            idgradoactivo = JSON.parse(sessionStorage.getItem("datosdelgradoactivo")).idgrado;
            datosdelgradoactivo = JSON.parse(sessionStorage.getItem("datosdelgradoactivo"));
        }else{
            idgradoactivo = 0;
            datosdelgradoactivo = {};
        }


        if(sessionStorage.getItem("datosdeocentecursoactivo")){
            iddocentecursoactivo = JSON.parse(sessionStorage.getItem("datosdeocentecursoactivo")).iddocentecurso;
            datosdeldocentecursoactivo = JSON.parse(sessionStorage.getItem("datosdeocentecursoactivo"));
        }else{
            iddocentecursoactivo = 0;
            datosdeldocentecursoactivo = {};
        }


        
        if(sessionStorage.getItem("cicloactivo")){
            idcicloactivo = sessionStorage.getItem("cicloactivo");
        }else{
            idcicloactivo = 0;
        }
    }
    SesionesActivasContenidos();
    function SesionesActivasContenidos(){
        if (sessionStorage.getItem("contenidoactivo")){
           $('#content-seleccionargrado,#content-asignacioncursosagrado,#content-asignacionnotasaestudiantes,#content-asignacionrecuperacionesaestudiantes').hide();
           
            var jsonobtenido = JSON.parse(sessionStorage.getItem("contenidoactivo"));
            var contenido = jsonobtenido.contenido;
            var datos = $.parseJSON(jsonobtenido.datos);

            switch(contenido)
            {
                case '#content-seleccionargrado':
                    MostrarContenidoSeleccionarGrado();
                break;
                case '#content-asignacioncursosagrado':
                    ConsultarArregloCursosParaAsignacionAlGrado(datos);
                break;
                case '#content-asignacionnotasaestudiantes' : 
                    ConsultarNotasxCurso(datos);
                break;
                case '#content-asignacionrecuperacionesaestudiantes':
                    ConsultarRecuperacioensxCurso(datos)
                break;
                default :
                    MostrarContenidoSeleccionarGrado();
            }
        }
        else
        {
            MostrarContenidoSeleccionarGrado();    
        }
    }
    
    function AgregarContenidoASessionStorage(contenido,datos)
    {
        $('#content-seleccionargrado,#content-asignacioncursosagrado,#content-asignacionnotasaestudiantes,#content-asignacionrecuperacionesaestudiantes').hide();
        sessionStorage.removeItem("contenidoactivo");
        var jsoncontenido = {
            contenido : contenido,
            datos : datos
        }

        sessionStorage.setItem("contenidoactivo",JSON.stringify(jsoncontenido));
        $(contenido).show();     
    }

    /*contenido Grados del ciclo*/
      $('#ciclo_id').on('change',function(){
          var id = $(this).val();
          if(sessionStorage.getItem("cicloactivo")){
             sessionStorage.removeItem("cicloactivo"); 
          }
          sessionStorage.setItem("cicloactivo",id);

          ConsultarPaginateCicloGradosXciclo(id);
      });

      function MostrarContenidoSeleccionarGrado(){
          AgregarContenidoASessionStorage("#content-seleccionargrado",JSON.stringify({datos: "_"}))
          ConsultarPaginateCicloGradosXciclo(idcicloactivo);
      }

      function ConsultarPaginateCicloGradosXciclo(id){
          $('#gradosdelciclodisponible').html("");
          $.getJSON("ws/web/consultarpaginateciclosgradosxciclo/"+id,function(result){
              console.log(result)
              if(result.result){
                  var gradblock = '';
                  $.each(result.records.grados,function(index,value){
                  var es_semestral = (value.grado.es_semestral == 1 ? true : false);
                    gradblock += '<div class="col-xs-12 col-lg-4 col-md-4 bloquesdegrado" data-busqueda="'+value.grado.nombre+'">';
                        gradblock +='<div class="block block-themed block-rounded block-bordered">';
                            gradblock += '<div class="block-header bg-flat-light">';
                                if(result.records.esusuario){
                                    gradblock += '<ul class="block-options">';
                                        gradblock += '<li>';
                                             gradblock += '<button class="button btn-irasignacioncursosagrados" data-idgrado='+value.id+' data-datosgrado=\''+(JSON.stringify(value.grado).replace(/\\'/g,"'"))+'\' "><i class="fa fa-list-alt fa-2x"></i></button>';
                                        gradblock +='</li>';
                                    gradblock += '</ul>';
                                  }
                                gradblock+=  '<h3 class="block-title">'+value.grado.nombre+'</h3>';
                            gradblock += '</div>';
                            gradblock += '<div class="block-content">';
                            if(es_semestral){
                                 gradblock += '<ul class="nav nav-tabs  nav-tabs-alt" data-toggle="tabs">';
                                     gradblock += '<li class="active">';
                                     gradblock += '<a href="#semestreI-cursos'+value.id+'">I Semestre</a>';
                                     gradblock += '</li>';
                                     gradblock += '<li class="">';
                                         gradblock += '<a href="#semestreII-cursos'+value.id+'">II Semestre</a>';
                                     gradblock += '</li>';
                                 gradblock += '</ul>';
                                 gradblock += '<div class="tab-content">';
                                      gradblock += '<div class="tab-pane active" id="semestreI-cursos'+value.id+'">';
                                          gradblock += '<div class="panel-group">';
                                             gradblock += '<div class="panel panel-info">'; 
                                                  gradblock += '<div class="panel-heading">';
                                                    gradblock+= '<h4 class="panel-title text-center">';
                                                         gradblock += '<a data-toggle="collapse" href="#cursos-gradoIsemestre'+value.id+'">Cursos</a>';
                                                    gradblock += '</h4>';
                                                  gradblock += '</div>';
                                                  gradblock +='<div id="cursos-gradoIsemestre'+value.id+'" class="panel-collapse collapse">';
                                                     if(value.cursos.length > 5)
                                                     gradblock += '<input type="text" class="form-control busquedalistadecursosasignadosalgrado" placeholder="buscar curso" data-idgrado='+value.id+'><br>'; 
                                                     gradblock +='<ul class="list-group '+(value.cursos.length > 5 ? "listadocursosdelgrado" : "")+'">';
                                                           if(value.cursos.length > 0)
                                                            { 
                                                              $.each(value.cursos, function (indice, valor) { 
                                                                  if(valor.periodo == 1){
                                                                      gradblock += '<a class="list-group-item busuqedacursosdegradosindex'+value.id+'" data-busqueda="'+valor.curso.nombre+'">'
                                                                      +valor.curso.nombre+valor.boton+'</a>'; 
                                                                  }
                                                              });
                                                            }
                                                            else{
                                                              gradblock += '<a class="list-group-item">No tiene ningun curso</a>';
                                                            }
                                                     gradblock +='</ul>'; 
                                                  gradblock +='</div>';
                                             gradblock += '</div>';
                                          gradblock += '</div>';
                                      gradblock += '</div>';
                                      gradblock += '<div class="tab-pane" id="semestreII-cursos'+value.id+'">';
                                          gradblock += '<div class="panel-group">';
                                             gradblock += '<div class="panel panel-info">'; 
                                                  gradblock += '<div class="panel-heading">';
                                                    gradblock+= '<h4 class="panel-title text-center">';
                                                         gradblock += '<a data-toggle="collapse" href="#cursos-gradoIIsemestre'+value.id+'">Cursos</a>';
                                                    gradblock += '</h4>';
                                                  gradblock += '</div>';
                                                  gradblock +='<div id="cursos-gradoIIsemestre'+value.id+'" class="panel-collapse collapse">';
                                                     if(value.cursos.length > 5)
                                                     gradblock += '<input type="text" class="form-control busquedalistadecursosasignadosalgrado" placeholder="buscar curso" data-idgrado='+value.id+'><br>'; 
                                                     gradblock +='<ul class="list-group '+(value.cursos.length > 5 ? "listadocursosdelgrado" : "")+'">';
                                                           if(value.cursos.length > 0)
                                                            { 
                                                              $.each(value.cursos, function (indice, valor) { 
                                                                  if(valor.periodo == 2){
                                                                      gradblock += '<a class="list-group-item busuqedacursosdegradosindex'+value.id+'" data-busqueda="'+valor.curso.nombre+'">'
                                                                      +valor.curso.nombre+valor.boton+'</a>'; 
                                                                  }
                                                              });
                                                            }
                                                            else{
                                                              gradblock += '<a class="list-group-item">No tiene ningun curso</a>';
                                                            }
                                                     gradblock +='</ul>'; 
                                                  gradblock +='</div>';
                                             gradblock += '</div>';
                                          gradblock += '</div>';
                                      gradblock += '</div>';
                                  gradblock += '</div>';
                            }else{
                                  gradblock += '<div class="panel-group">';
                                     gradblock += '<div class="panel panel-info">'; 
                                          gradblock += '<div class="panel-heading">';
                                            gradblock+= '<h4 class="panel-title text-center">';
                                                 gradblock += '<a data-toggle="collapse" href="#cursos-grado'+value.id+'">Cursos</a>';
                                            gradblock += '</h4>';
                                          gradblock += '</div>';
                                          gradblock +='<div id="cursos-grado'+value.id+'" class="panel-collapse collapse">';
                                             if(value.cursos.length > 5)
                                             gradblock += '<input type="text" class="form-control busquedalistadecursosasignadosalgrado" placeholder="buscar curso" data-idgrado='+value.id+'><br>'; 
                                             gradblock +='<ul class="list-group '+(value.cursos.length > 5 ? "listadocursosdelgrado" : "")+'">';
                                                   if(value.cursos.length > 0)
                                                    { 
                                                      $.each(value.cursos, function (indice, valor) { 
                                                          gradblock += '<a class="list-group-item busuqedacursosdegradosindex'+value.id+'" data-busqueda="'+valor.curso.nombre+'">'
                                                              +valor.curso.nombre+valor.boton+'</a>'; 
                                                      });
                                                    }
                                                    else{
                                                      gradblock += '<a class="list-group-item">No tiene ningun curso</a>';
                                                    }
                                             gradblock +='</ul>'; 
                                          gradblock +='</div>';
                                     gradblock += '</div>';
                                  gradblock += '</div>';
                            }
                                    
                              gradblock += '</div>';        
                            gradblock += '</div>';
                        gradblock += '</div>';
                     gradblock += '</div>';
                  });
                  $('#gradosdelciclodisponible').html(gradblock);
                      $('[data-toggle="tabs"] a, .js-tabs a').click(function(e){
                          e.preventDefault();
                          console.log("clickeado")
                          $(this).tab('show');
                      });
              }else{
                   $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
              }
          })
      }

      $('#gradosdelciclodisponible').on('keyup','.busquedalistadecursosasignadosalgrado',function(){
          var idgrado = $(this).data("idgrado");
          var filter = $(this).val().toUpperCase();
          $.each($('#gradosdelciclodisponible a.busuqedacursosdegradosindex'+idgrado+''),function(){
              var coindicencia = $(this).data("busqueda").toUpperCase().indexOf(filter);
              if(coindicencia > -1){
                  $(this).show();
              }
              else{
                  $(this).hide();
              }
          });

      });

      $('#gradosdelciclodisponible').on('click','.btn-asignar-docenteacurso',function(){
          var nombrecurso = $(this).data("nombrecurso");
              idaddcursoasignardocente = $(this).val();

          $('#modal-add-asignaciondocente #nombre-curso-modalasignaciondocente').text(nombrecurso);
          $('#modal-add-asignaciondocente #user_id_addasignaciondocente').html("");
          
          $.getJSON("ws/web/usuariosporrol/3",function(result){
              if(result.result){
                  var opt = '<option>Seleccione un docente</option>';
                  $.each(result.records,function(index,value){
                      opt += '<option value='+value.id+'>'+value.first_name+' '+value.last_name+'</option>';
                  })
                  $('#modal-add-asignaciondocente #user_id_addasignaciondocente').html(opt).select2();
              }
          })
          $('#modal-add-asignaciondocente').modal("show");
      })

      $('#modal-add-asignaciondocente #boton-submit-asignardocenteacurso').on('click',function(e){ //boton-submit-asignardocenteacurso
          e.preventDefault();
          genericAjax("POST", "ws/web/asignardocenteacuso/"+idaddcursoasignardocente,$('#form-add-asignaciondocente').serialize() , function(result){
              if(result.result)
              {
                  $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                  $("#modal-add-asignaciondocente").modal("hide");
                  idaddcursoasignardocente = 0; 
                  ConsultarPaginateCicloGradosXciclo(idcicloactivo)
              }
              else
              {
                  $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
              }
          });

      });

      $('#gradosdelciclodisponible').on('click','.btn-editarasignar-docenteacurso',function(){
          var nombrecurso = $(this).data("nombrecurso");
          ideditcursoasignardocente = $(this).val();
          $('#modal-edit-asignaciondocente #nombre-curso-editmodalasignaciondocente').text(nombrecurso);
          $('#modal-edit-asignaciondocente #user_id_editasignaciondocente').html("").val("");

          $.getJSON("ws/web/usuariosporrol/3",function(result){
              if(result.result){
                  var opt = '<option value="0">Seleccione un docente</option>';
                  $.each(result.records,function(index,value){
                      opt += '<option value='+value.id+'>'+value.first_name+' '+value.last_name+'</option>';
                  })
                  $('#modal-edit-asignaciondocente #user_id_editasignaciondocente').html(opt).select2();
              }
          },setTimeout(function(){
            $.getJSON("crud/docentecursos/"+ideditcursoasignardocente,function(result){
                  if(result.result){
                       $('#modal-edit-asignaciondocente #user_id_editasignaciondocente').val(result.records.user_id).trigger("change");   
                                    
                      $('#modal-edit-asignaciondocente').modal("show");             
                  }
              })  

          },400))

      })
          
      $('#modal-edit-asignaciondocente #boton-submit-editasignardocenteacurso').on('click',function(e){ //boton-submit-asignardocenteacurso
          e.preventDefault();
          genericAjax("POST", "ws/web/asignardocenteacuso/"+ideditcursoasignardocente,$('#form-edit-asignaciondocente').serialize() , function(result){
              if(result.result)
              {
                  $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                  $("#modal-edit-asignaciondocente").modal("hide");
                  ideditcursoasignardocente = 0; 
                  ConsultarPaginateCicloGradosXciclo(idcicloactivo)
              }
              else
              {
                  $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
              }
          });

      });


      $('#BusquedaDeGrado').on('keyup',function(){
          var filter = $(this).val().toUpperCase();
          $.each($('#gradosdelciclodisponible  .bloquesdegrado'),function(){
              var coindicencia = $(this).data("busqueda").toUpperCase().indexOf(filter);
              if(coindicencia > -1){
                  $(this).show();
              }
              else{
                  $(this).hide();
              }
          });
      });


      $('#gradosdelciclodisponible').on('click','.btn-irasignacioncursosagrados',function(){
          var idgrado = $(this).data('idgrado');
          var datosgrado = $(this).data('datosgrado');
          var jsondatos = {idgrado : idgrado , datosgrado : datosgrado };
          ConsultarArregloCursosParaAsignacionAlGrado(jsondatos);        
      });
      function ConsultarArregloCursosParaAsignacionAlGrado(datos){
          var id = datos.idgrado;
          $.getJSON("ws/web/consultararreglocursosparaasignacioncursosagradosxgrado/"+id,function(result){
              if(result.result){
                  AgregarContenidoAsignacionCursosAGrado(result.records,datos);        
                  
                  if(sessionStorage.getItem("datosdelgradoactivo")){
                      sessionStorage.removeItem("datosdelgradoactivo");
                  }
                  sessionStorage.setItem("datosdelgradoactivo", JSON.stringify({idgrado:datos.idgrado,datosgrado:datos.datosgrado}));
                  sesionesActivasDelSistema();
              }else{
                  console.error(result.message);
              }
          });
      }


    /* fin contenido grado del ciclo */

    /* contenido asignaciones cursos a grados*/
    
      $('#boton-iragradosdelciclo').on('click',function(){
          listadecursospararegistraraciclogrados = [];
          idcursodeshabilitarohabilitar  = '';
          habilitarodeshabilitarcursoenproceso = false;
          uuidEliminarCurso = 0;
          idgradoactivo = 0;
          datosdelgradoactivo = {};
          sessionStorage.removeItem("datosdelgradoactivo");

          MostrarContenidoSeleccionarGrado();
      })


      function AgregarContenidoAsignacionCursosAGrado(ciclos,informaciongrado){
          listadecursospararegistraraciclogrados = [];
          MostrarContenidoBotonSiExistenCursosEnContenidoCursoGrados();
      
          $('#cursosactivos').html("");
          $('#cursosdelgrado').html("");
          $('.administrar-nombregrado').html("");
          $('.administrar-nombregrado').html(informaciongrado.datosgrado.nombre);
          if(ciclos.sinasignar.length > 0){
              $.each(ciclos.sinasignar,function(indice,valor){
                  if(informaciongrado.datosgrado.es_semestral == 1)
                    var appendcursosactivos = '<a href="javascript:void(0);" class="list-group-item busquedacursossinasignar" data-estado="0" data-semestre="1" data-idcurso='+valor.id+' data-busqueda="'+valor.nombre+'" id="idcurso_lista'+valor.id+'">'+
                                              '<button class="badge btn btn-success elegirsemestreparaelcurso"  data-idcurso='+valor.id+'>Semestre</button>'+
                                              valor.nombre+
                                              '</a>';
                   else
                      var appendcursosactivos = '<a href="javascript:void(0);" class="list-group-item busquedacursossinasignar" data-estado="0" data-idcurso='+valor.id+' data-busqueda="'+valor.nombre+'">'+valor.nombre+'</a>'; 
                    $('#cursosactivos').append(appendcursosactivos) 
              })
          }
          if(ciclos.asignadosagrado.length > 0){
              
              $.each(ciclos.asignadosagrado,function(indice,valor){
                    var appendcursosactivos = '<a href="javascript:void(0);" class="list-group-item busquedacursosdelgrado" data-estado="1" data-idcurso='+valor.id+' data-busqueda="'+valor.nombre+'">'+valor.nombre+
                                                  '<button class="badge btn btn-danger btn-eliminar-curso" data-idcurso='+valor.id+'><i class="fa fa-trash"></i></button>'+                               
                                                  '<button class="badge btn '+(valor.estado == 1 ? "btn-success" : "btn-warning")+' btn-habilitarodeshabilitarcurso" data-estado='+valor.estado+' data-idcurso='+valor.id+'>'+
                                                      '<i class="fa fa-eye"></i>'+
                                                  '</button>'+
                                                  ((informaciongrado.datosgrado.es_semestral == 1)  ? '<button class="badge badge-info editarsemestrecurso" data-idcurso='+valor.id+'>'+valor.periodo+' Semestre</button>' : '')+
                                                  '</a>';
                    $('#cursosdelgrado').append(appendcursosactivos) 
              })       
          }    

           AgregarContenidoASessionStorage("#content-asignacioncursosagrado",JSON.stringify({idgrado:informaciongrado.idgrado,datosgrado:informaciongrado.datosgrado})) 
      }

      $('#cursosactivos').on('click','.elegirsemestreparaelcurso',function(){
          var idcurso = $(this).data('idcurso')
          var semestre = window.prompt("Ingrese el semestre");
          if(semestre >= 3 || isNaN(semestre) || semestre == null){
              $.notify({icon: "fa fa-times" , message: "el semestre debe ser menor a 6 ó debe contener solo números de 1-9"},{type: "info", z_index: 10000, delay: 5000});
          }else{
              $('#idcurso_lista'+idcurso).removeData("semestre");
              $('#idcurso_lista'+idcurso).data("semestre")
              $('#idcurso_lista'+idcurso).data("semestre",semestre)
              $(this).text("");
              $(this).text(semestre+" Semestre");
          }

      });
      $('#cursosdelgrado').on('click','.btn-habilitarodeshabilitarcurso',function(){
          var estado = $(this).data("estado");
          idcursodeshabilitarohabilitar = $(this).data('idcurso');


          $('#modal-habilitarodesabilitar-curso-cabecera').removeClass("bg-success");
          $('#modal-habilitarodesabilitar-curso-cabecera').removeClass("bg-warning");
          $('#Boton-habilitarodesabilitar-curso-boton').text("");
          $('#Boton-habilitarodesabilitar-curso-boton').removeClass("btn-success");
          $('#Boton-habilitarodesabilitar-curso-boton').removeClass("btn-warning");
         

          switch(estado)
          {
              case 1 :
                  $('#modal-habilitarodesabilitar-curso-cabecera').addClass("bg-warning");
                  $('#Boton-habilitarodesabilitar-curso-boton').addClass("btn-warning");
                  $('#Boton-habilitarodesabilitar-curso-boton').text("Desabilitar Curso");
              break;
              case 0 :
                   $('#modal-habilitarodesabilitar-curso-cabecera').addClass("bg-success");
                  $('#Boton-habilitarodesabilitar-curso-boton').addClass("btn-success");
                  $('#Boton-habilitarodesabilitar-curso-boton').text("Habilitar Curso");
              break;
          }
          
          $('#modal-habilitarodesabilitar-curso').modal("show");
      });

      
      $('#Boton-habilitarodesabilitar-curso-boton').on('click',function(e){
          e.preventDefault();
         if(!habilitarodeshabilitarcursoenproceso){
             habilitarodeshabilitarcursoenproceso = true;
             var boton = $(this).button('loading');
             genericAjax("POST", "ws/web/cambiarestadocurso/"+idcursodeshabilitarohabilitar, null, function(result){
                  if(result.result)
                  {
                      $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                      $("#modal-habilitarodesabilitar-curso").modal("hide");
                      ConsultarArregloCursosParaAsignacionAlGrado(datosdelgradoactivo);
                  }
                  else
                  {
                      $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                  }
                  boton.button('reset');
                  habilitarodeshabilitarcursoenproceso = false;
                  idcursodeshabilitarohabilitar = 0;
              });
          }
          else{
              $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando la inforacion anterior..."},{type: "info", z_index: 10000, delay: 5000});   
          }     
      });

      
      $('#cursosdelgrado').on('click', '.btn-eliminar-curso', function( e ){
          uuidEliminarCurso = $(this).data('idcurso');
          $("#modal-delete-curso-de-grado").modal("show");
      });


      $('#form-delete-curso-de-grado').on('submit',eliminar);
      function eliminar( e )
      {
          e.preventDefault();
          genericAjax($(this).attr("method"), $(this).attr("action")+"/"+uuidEliminarCurso, $(this).serialize() , function(result){
              if(result.result)
              {
                  $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                  ConsultarArregloCursosParaAsignacionAlGrado(datosdelgradoactivo);
                  $("#modal-delete-curso-de-grado").modal("hide");
                 
              }
              else
              {
                  $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
              }
          });
      }

      $('#cursosdelgrado').on('click','.editarsemestrecurso',function(){
          var idcurso = $(this).data('idcurso')
          var semestre = window.prompt("Ingrese el semestre");
          if(semestre >= 3 || isNaN(semestre) || semestre == null){
              $.notify({icon: "fa fa-times" , message: "el semestre debe ser menor a 6 ó debe contener solo números de 1-9"},{type: "info", z_index: 10000, delay: 5000});
          }else{
              genericAjax("PUT", "crud/docentecursos/"+idcurso ,{semestre : semestre} , function(result){
              if(result.result)
              {
                 $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                  ConsultarArregloCursosParaAsignacionAlGrado(datosdelgradoactivo);  
              }
              else
              {
                  $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
              }
          });
          }
      })


      dragula([document.querySelector('#cursosactivos'),document.querySelector('#cursosdelgrado')],{ //plugin dragula facilita el uso de drag and droop
              isContainer: function (el) {
                  return false; 
              },
              moves: function (el, source, handle, sibling) {                    
                  if($(el).data('estado')==0){
                      return true
                  }
                  else if($(el).data('estado')==1)
                  {
                      return false;
                  }
              },
              accepts: function (el, target, source, sibling) {
                  return true;
              },
              invalid: function (el, handle) {
                  return false;
              },
              direction: 'vertical',            
              copy: false,                      
              copySortSource: false,            
              revertOnSpill: false,              
              removeOnSpill: false,              
              mirrorContainer: document.body,    
              ignoreInputTextSelection: true     
      })
      .on('drop',function(el,target,source,sibling){
          var contenido = $(target).data("contenido");
          var idcurso = $(el).data("idcurso");
          var semestre = $(el).data("semestre");
          console.log($(el).data())
          //console.log($(el));

          if(contenido == "cursosactivos")
          {   

              $('#cursosactivos .elegirsemestreparaelcurso').prop("disabled",false);
              var nuevalista = [];
              nuevalista = listadecursospararegistraraciclogrados.filter(function(valores){
                  return valores.id != idcurso;
              });
              listadecursospararegistraraciclogrados = nuevalista;      
          }else if(contenido == "cursosdelgrado"){         
              $('#cursosdelgrado .elegirsemestreparaelcurso').prop("disabled",true);

              listadecursospararegistraraciclogrados.push({id:idcurso,semestre:semestre});     
          }
          console.log(listadecursospararegistraraciclogrados);
          MostrarContenidoBotonSiExistenCursosEnContenidoCursoGrados();
      });

      function MostrarContenidoBotonSiExistenCursosEnContenidoCursoGrados(){
          if(listadecursospararegistraraciclogrados.length > 0){
              $('#contenidobotonparaasignarcursosalgrado').show();
          }else{
              $('#contenidobotonparaasignarcursosalgrado').hide();
          }
      }


      $('#boton-guardarcursosdelgrado').on('click',function(){
          console.log(JSON.stringify(listadecursospararegistraraciclogrados))
          genericAjax("POST", "crud/docentecursos" ,{idgrado : idgradoactivo ,cursos : JSON.stringify(listadecursospararegistraraciclogrados)} , function(result){
              if(result.result)
              {
                 $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                  ConsultarArregloCursosParaAsignacionAlGrado(datosdelgradoactivo);  
              }
              else
              {
                  $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
              }
          });
      })

       $('#busquedadecursosdisponibles').on('keyup',function(){
          var filter = $(this).val().toUpperCase();
          $.each($('#cursosactivos  .busquedacursossinasignar'),function(){
              var coindicencia = $(this).data("busqueda").toUpperCase().indexOf(filter);
              if(coindicencia > -1){
                  $(this).show();
              }
              else{
                  $(this).hide();
              }
          });
      });
       $('#busquedadecursosdelgrado').on('keyup',function(){
          var filter = $(this).val().toUpperCase();
          $.each($('#cursosdelgrado  .busquedacursosdelgrado'),function(){
              var coindicencia = $(this).data("busqueda").toUpperCase().indexOf(filter);
              if(coindicencia > -1){
                  $(this).show();
              }
              else{
                  $(this).hide();
              }
          });
      });

    /* fun contenido asignaciones cursos a grados*/



    /* Modulo notas... */
        $('#gradosdelciclodisponible').on('click','.btn-darnota',function(){
             var iddocentecurso = $(this).val(); //falta llenar este dato
             var nombredocentecurso = $(this).data('nombredocentecurso');
             var datosciclogrado = $(this).data('datosciclogrado');
             var datosdocente = $(this).data('datosdocente');
              
             
             var jsondatos = {iddocentecurso : iddocentecurso , nombredocentecurso : nombredocentecurso, datosciclogrado : datosciclogrado , datosdocente : datosdocente };
             ConsultarNotasxCurso(jsondatos);            
        })

        $('.boton-regresargradosdelciclo').on('click',function(){
             iddocentecursoactivo = 0;
             datosdeldocentecursoactivo = {};
             sessionStorage.removeItem("datosdeocentecursoactivo");
            MostrarContenidoSeleccionarGrado();
        })

        $('#boton-formatoexcelnotas').on('click',function(){
                window.location.href = "ws/web/formatoexcelnotas/"+iddocentecursoactivo;
        })

        function ConsultarNotasxCurso(informaciondocentecurso){
            var id = informaciondocentecurso.iddocentecurso;
            $.getJSON("ws/web/consultarnotasxcurso/"+id,function(result){
                if(result.result){
                    AgregarContenidoAsignacionNotaAEstudiantes(result.records,informaciondocentecurso)
                    if(sessionStorage.getItem("datosdeocentecursoactivo")){
                        sessionStorage.removeItem("datosdeocentecursoactivo");
                    }
                    sessionStorage.setItem("datosdeocentecursoactivo", JSON.stringify({iddocentecurso:informaciondocentecurso.iddocentecurso,nombredocentecurso:informaciondocentecurso.nombredocentecurso,datosciclogrado : informaciondocentecurso.datosciclogrado, datosdocente : informaciondocentecurso.datosdocente}));
                   
                    sesionesActivasDelSistema();    
                }else{
                    $.notify({icon: "fa fa-check" , message:"No tiene asignaddos notas en este curso"},{type: "danger", z_index: 10000, delay: 5000});
                }
            });
        }

        function AgregarContenidoAsignacionNotaAEstudiantes(datos,informaciondocentecurso){
            //console.log(informaciondocentecurso.datosdocente.nombre)
            var printtable = '';
            var printhead = '';
            var cantidadnullnota1 = 0;
            var cantidadnullnota2 = 0;
            var cantidadnullnota3 = 0;
            var cantidadnullnota4 = 0;
            var cantidadnofinalizadonotas = 0;
            $('#notas-nombreciclogrado').text(informaciondocentecurso.datosciclogrado.nombre);
            $('#notas-nombredocentecurso').text(informaciondocentecurso.nombredocentecurso);
            var  nivelgrado = informaciondocentecurso.datosciclogrado.nivel;
            var cantidadingresonotas = parseInt(informaciondocentecurso.datosciclogrado.cantidad_ingreso_notas);
            
            //var nombredocente = informaciondocentecurso.datosdocente.nombre;
            var puededarnota = informaciondocentecurso.datosdocente.puedever;
            //console.log(nombredocente)
           
            
            
            var es_decimal = JSON.parse(localStorage.getItem("usardecimalesenreportes")).es_decimal;

         
             printhead +='<tr>';

                 printhead +='<th '+(!puededarnota ? "colspan="+cantidadingresonotas+2 +"" : "")+'>';
                     printhead +='<div class="remove-margin-t has-success remove-margin-b">';
                         printhead +='<input class="form-control" type="text" id="buscarestudiante" name="buscarestudiante" placeholder="Buscar estudiante..">';
                     printhead +='</div>';
                 printhead +='</th>';
                 if(informaciondocentecurso.datosdocente.puedever){
                     if(cantidadingresonotas == 1 || cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
                         printhead +='<th id="encabezadonota1">';
                         printhead +='</th>';
                     }
                     if(cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){                
                         printhead +='<th id="encabezadonota2">';
                         printhead +='</th>';
                     }
                     if(cantidadingresonotas == 3 || cantidadingresonotas == 4){
                         printhead +='<th id="encabezadonota3">';
                         printhead +='</th>';

                      }
                      if(cantidadingresonotas == 4){
                             printhead +='<th id="encabezadonota4">';   
                             printhead +='</th>';
                     }
                    printhead +='<th id="encabezadofinalizarnota"></th>';
                }
             printhead +='</tr>';
             printhead +='<tr>';
                 printhead +='<th class="text-center">Estudiante</th>';
                if(cantidadingresonotas == 1 || cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
                    printhead +='<th class="text-center">Nota 1</th>';
                }
                if(cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
                    printhead +='<th class="text-center">Nota 2</th>';
                }
                if(cantidadingresonotas == 3 || cantidadingresonotas == 4){
                    printhead +='<th class="text-center">Nota 3</th>';
                }
                if(cantidadingresonotas == 4){
                     printhead +='<th class="text-center">Nota 4</th>';
                }

                printhead +='<th class="text-center">Promedio</th>';
             printhead +='</tr>';
            $.each(datos, function (indexInArray, val) { 
                var nota1 = es_decimal == 1 ? FormatearValoresnull(val.nota1) : parseInt(FormatearValoresnull(val.nota1).toFixed());
                var nota2 = es_decimal == 1 ? FormatearValoresnull(val.nota2) : parseInt(FormatearValoresnull(val.nota2).toFixed());
                var nota3 = es_decimal == 1 ? FormatearValoresnull(val.nota3) : parseInt(FormatearValoresnull(val.nota3).toFixed());
                var nota4 = es_decimal == 1 ? FormatearValoresnull(val.nota4) : parseInt(FormatearValoresnull(val.nota4).toFixed());
                printtable += '<tr class="filasnotasestudiante" data-idnota='+val.idnota+'>';
                    printtable += '<td>'+val.nombresestudiante+'</td>';
                    if(cantidadingresonotas == 1 || cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
                        printtable += '<td>'; 
                                printtable += '<div class="">';
                                    if(puededarnota)
                                        printtable +='<input type="number"  min="0" max="100" value='+nota1+' class="form-control form-control-sm inputsnota1 notasestudiante" disabled required data-idfichaestudiante='+val.ficha_inscripcion_id+' data-idnota='+val.idnota+' data-nombreestudiante="'+val.nombresestudiante+'">';
                                    else
                                        printtable += '<h3 style="color : '+(nota1 < 60 ? "#d26a5c" : "#34a263")+'">'+nota1+'</h3>';
                                printtable += '</div>';
                        printtable += '</td>';
                    }
                    if(cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
                        printtable += '<td>'; 
                                printtable += '<div class="">';
                                    if(puededarnota) 
                                        printtable +='<input type="number"  min="0" max="100" value='+nota2+' class="form-control form-control-sm inputsnota2 notasestudiante" disabled required  data-idfichaestudiante='+val.ficha_inscripcion_id+' data-idnota='+val.idnota+' data-nombreestudiante="'+val.nombresestudiante+'">';
                                    else
                                        printtable += '<h3 style="color : '+(nota2 < 60 ? "#d26a5c" : "#34a263")+'">'+nota2+'</h3>';
                                printtable += '</div>';
                        printtable += '</td>';
                    }
                    if(cantidadingresonotas == 3 || cantidadingresonotas == 4){
                        printtable += '<td>'; 
                            printtable += '<div class="">';
                                if(puededarnota)
                                    printtable +='<input type="number"  min="0" max="100"  value='+nota3+' class="form-control form-control-sm inputsnota3 notasestudiante" disabled required data-idfichaestudiante='+val.ficha_inscripcion_id+' data-idnota='+val.idnota+' data-nombreestudiante="'+val.nombresestudiante+'">';
                                else
                                    printtable += '<h3 style="color : '+(nota3 < 60 ? "#d26a5c" : "#34a263")+'">'+nota3+'</h3>';
                            printtable += '</div>';
                        printtable += '</td>';
                    }
                    if(cantidadingresonotas == 4){
                        printtable += '<td>'; 
                            printtable += '<div class="">';
                                if(puededarnota)
                                    printtable +='<input type="number"  min="0" max="100"  value='+nota4+' class="form-control form-control-sm inputsnota4 notasestudiante" disabled required data-idfichaestudiante='+val.ficha_inscripcion_id+' data-idnota='+val.idnota+' data-nombreestudiante="'+val.nombresestudiante+'">';
                                else
                                    printtable += '<h3 style="color : '+(nota4 < 60 ? "#d26a5c" : "#34a263")+'">'+nota4+'</h3>';
                            printtable += '</div>';
                        printtable += '</td>';
                    }
                    var promedionotas = 0;
                    switch(cantidadingresonotas){
                        case 1:
                             promedionotas = parseFloat((nota1)/1);
                            if(val.nota1 === null)
                                cantidadnullnota1++;
                        break;
                        case 2:
                             promedionotas = parseFloat((nota1+nota2)/2);
                            if(val.nota1 === null)
                                cantidadnullnota1++;
                            if(val.nota2 === null)
                                cantidadnullnota2++;
                        break;
                        case 3:
                             promedionotas = parseFloat((nota1+nota2+nota3)/3);
                                if(val.nota1 === null)
                                cantidadnullnota1++;
                                if(val.nota2 === null)
                                cantidadnullnota2++;
                                if(val.nota3 === null)
                                cantidadnullnota3++;
                        break;
                        case 4:
                             promedionotas = parseFloat((nota1+nota2+nota3+nota4)/4);
                                if(val.nota1 === null)
                                cantidadnullnota1++;
                                if(val.nota2 === null)
                                cantidadnullnota2++;
                                if(val.nota3 === null)
                                cantidadnullnota3++;
                                 if(val.nota4 === null)
                                cantidadnullnota4++;                      
                        break;
                    }
                    if(val.finalizar_ingreso_bimestres == 0){
                        cantidadnofinalizadonotas++;
                    }

                    if(es_decimal == 0){
                        promedionotas = parseInt(promedionotas.toFixed());
                    }
                                    
                    printtable += '<td style="color:'+((promedionotas < 60) ? "#d26a5c":"#5cb85c")+'"><h3>'+promedionotas+'</h3></td>';
                printtable += '</tr>';
            });
            $('#Table-notas-alumnos thead').html(printhead);
            $('#Table-notas-alumnos tbody').html(printtable);

            if(cantidadnullnota1 > 0)
            {
                var jsonvalores = {accionboton: 1, nota : 'nota1'};
                $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota1').html(AgregarEncabezadoAccionesNota(jsonvalores));
            }
            else
            {
                if(cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
                    if(cantidadnullnota2 > 0) //hay nulos , entonces aun no se da nota
                    {   
                        var jsonvalores = {accionboton: 3, nota : 'nota1'};
                        $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota1').html(AgregarEncabezadoAccionesNota(jsonvalores))
                    }
                    else{
                    
                        var jsonvalores = {accionboton: 3, nota : 'nota1'};
                        $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota1').html(AgregarEncabezadoAccionesNota(jsonvalores))
                    }
                }else{
                   if(cantidadnofinalizadonotas >0){
                        var jsonvalores = {accionboton: 3, nota : 'nota1'};
                        $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota1').html(AgregarEncabezadoAccionesNota(jsonvalores))
                   }else{
                        var jsonvalores = {accionboton: 3, nota : 'nota1'};
                        $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota1').html(AgregarEncabezadoAccionesNota(jsonvalores))   
                   }
                }
               
            }

            if(cantidadnullnota2 > 0 && (cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4))
            {
                if(cantidadnullnota1 > 0)
                {
                    
                    var jsonvalores = {accionboton: 2, nota : 'nota2'};
                    $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota2').html(AgregarEncabezadoAccionesNota(jsonvalores))
                }
                else{
                    var jsonvalores = {accionboton: 1, nota : 'nota2'}
                    $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota2').html(AgregarEncabezadoAccionesNota(jsonvalores))
                }
            }
            else{

              if(cantidadingresonotas == 3 || cantidadingresonotas == 4){ 
                    if(cantidadnullnota3 > 0)
                    {
                        var jsonvalores = {accionboton: 3, nota : 'nota2'}
                        $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota2').html(AgregarEncabezadoAccionesNota(jsonvalores))
                    }
                    else{
                        var jsonvalores = {accionboton: 3, nota : 'nota2'}
                        $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota2').html(AgregarEncabezadoAccionesNota(jsonvalores))
                    }
              }else{
                   if(cantidadnofinalizadonotas >0){
                        var jsonvalores = {accionboton: 3, nota : 'nota2'}
                        $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota2').html(AgregarEncabezadoAccionesNota(jsonvalores))
                   } else{
                        var jsonvalores = {accionboton: 3, nota : 'nota2'}
                        $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota2').html(AgregarEncabezadoAccionesNota(jsonvalores))

                   }
              }            
            }

            
            if(cantidadnullnota3 > 0 && (cantidadingresonotas == 3 || cantidadingresonotas == 4)) 
            {
                if(cantidadnullnota2 > 0)
                {
                    var jsonvalores = {accionboton: 2, nota : 'nota3'}
                    $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota3').html(AgregarEncabezadoAccionesNota(jsonvalores))
                }
                else{
                    
                    var jsonvalores = {accionboton: 1, nota : 'nota3'}
                    $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota3').html(AgregarEncabezadoAccionesNota(jsonvalores))
                }
            }
            else{
                if(cantidadingresonotas == 4){  
                    if(cantidadnullnota4 > 0)
                    {
                        
                        var jsonvalores = {accionboton: 3, nota : 'nota3'}
                        $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota3').html(AgregarEncabezadoAccionesNota(jsonvalores))
                    }
                    else{
                        
                        var jsonvalores = {accionboton: 3, nota : 'nota3'}
                        $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota3').html(AgregarEncabezadoAccionesNota(jsonvalores))
                    }
                }else{
                    if(cantidadnofinalizadonotas > 0){
                        var jsonvalores = {accionboton: 3, nota : 'nota3'}
                        $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota3').html(AgregarEncabezadoAccionesNota(jsonvalores))   
                    }else{
                        var jsonvalores = {accionboton: 3, nota : 'nota3'}
                        $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota3').html(AgregarEncabezadoAccionesNota(jsonvalores))   
                    }
                }
            }

            if(cantidadnullnota4 > 0 && cantidadingresonotas == 4)
            {
                if(cantidadnullnota3 > 0)
                {
                    var jsonvalores = {accionboton: 2, nota : 'nota4'}
                    $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota4').html(AgregarEncabezadoAccionesNota(jsonvalores))
                }
                else{
                    var jsonvalores = {accionboton: 1, nota : 'nota4'}
                    $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota4').html(AgregarEncabezadoAccionesNota(jsonvalores))
                }
            }
            else{
                if(cantidadnofinalizadonotas > 0){
                    var jsonvalores = {accionboton: 3, nota : 'nota4'}
                    $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota4').html(AgregarEncabezadoAccionesNota(jsonvalores))
                }else{
                    var jsonvalores = {accionboton: 3, nota : 'nota4'}
                    $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadonota4').html(AgregarEncabezadoAccionesNota(jsonvalores))
                }
            }         
            

            if(cantidadnofinalizadonotas <= 0){
                var jsonvalores = {accionboton: 7}
                $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadofinalizarnota').html(AgregarEncabezadoAccionesNota(jsonvalores))
            }else{
                switch(cantidadingresonotas){
                    case 1:
                        if(cantidadnullnota1 > 0){
                            var jsonvalores = {accionboton: 5}
                            $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadofinalizarnota').html(AgregarEncabezadoAccionesNota(jsonvalores))

                        }else{

                            var jsonvalores = {accionboton: 6}
                            $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadofinalizarnota').html(AgregarEncabezadoAccionesNota(jsonvalores))

                        }
                    break;
                    case 2:
                        if(cantidadnullnota2 > 0){
                            var jsonvalores = {accionboton: 5}
                            $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadofinalizarnota').html(AgregarEncabezadoAccionesNota(jsonvalores))

                        }else{

                            var jsonvalores = {accionboton: 6}
                            $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadofinalizarnota').html(AgregarEncabezadoAccionesNota(jsonvalores))

                        }
                    break;
                    case 3:
                        if(cantidadnullnota3 > 0){
                            var jsonvalores = {accionboton: 5}
                            $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadofinalizarnota').html(AgregarEncabezadoAccionesNota(jsonvalores))                            
                        }else{
                            var jsonvalores = {accionboton: 6}
                            $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadofinalizarnota').html(AgregarEncabezadoAccionesNota(jsonvalores))                            
                        }
                    break;
                    case 4:
                        if(cantidadnullnota4 > 0){
                            var jsonvalores = {accionboton: 5}
                            $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadofinalizarnota').html(AgregarEncabezadoAccionesNota(jsonvalores))                            
                        }else{
                            var jsonvalores = {accionboton: 6}
                            $('#Contenido-tabla-nota #Table-notas-alumnos #encabezadofinalizarnota').html(AgregarEncabezadoAccionesNota(jsonvalores))                            
                        }
                    break;
                }


            }

            AgregarContenidoASessionStorage("#content-asignacionnotasaestudiantes",JSON.stringify({iddocentecurso:informaciondocentecurso.iddocentecurso,nombredocentecurso:informaciondocentecurso.nombredocentecurso,datosciclogrado : informaciondocentecurso.datosciclogrado,datosdocente : informaciondocentecurso.datosdocente}))
        }
        
        function AgregarEncabezadoAccionesNota(acciones)
        {
            var printbuttonactions = '<center>';
                    switch(acciones.accionboton)
                    {
                        case 1 : //se puede crear nota ..
                            printbuttonactions += '<input type="file" id="inputfileexcel'+acciones.nota+'"  style="display:none;">';
                            printbuttonactions += '<button class="btn btn-warning btn-xs botonhabilitaringresonota" data-nota='+acciones.nota+' data-estado="deshabilitado"><i class="fa fa-check"></i></button> &nbsp;' ;
                            //printbuttonactions +=  '<button class="btn btn-xs btn-success botonsubirnotasconexcel" data-nota='+acciones.nota+'><i class="fa fa-file-excel-o"></i></button> &nbsp;';
                            printbuttonactions += '<button class="btn  btn-success btn-xs botoncrearnotas" data-nota='+acciones.nota+'> <i class="fa fa-send"></i></button> &nbsp;';
                        break;
                        case 2 : //no se puede crear nota por que aun no se da en el anterior
                            printbuttonactions += '<button class="btn btn-warning btn-xs disabled"><i class="fa fa-check"></i></button> &nbsp;' ;
                            //printbuttonactions +=  '<button class="btn btn-xs btn-success disabled"><i class="fa fa-file-excel-o"></i></button> &nbsp;';
                            printbuttonactions += '<button class="btn  btn-success btn-xs disabled"> <i class="fa fa-send"></i></button> &nbsp;';
                        break;
                        case 3: //se puede editar nota 
                            printbuttonactions += '<input type="file" id="inputfileexcel'+acciones.nota+'"  style="display:none;">';
                            printbuttonactions += '<button class="btn btn-warning btn-xs botonhabilitaringresonota" data-nota='+acciones.nota+' data-estado="deshabilitado"><i class="fa fa-check"></i></button> &nbsp;' ;               
                            //printbuttonactions +=  '<button class="btn btn-xs btn-success botonsubirnotasconexcel" data-nota='+acciones.nota+'><i class="fa fa-file-excel-o"></i></button> &nbsp;';
                            printbuttonactions += '<button class="btn btn-xs btn-info botoneditarnotas" data-nota='+acciones.nota+'><i class="fa fa-send"></i></button> &nbsp;'; 
                        break;
                        case 4 : //no se pudede editar nota , por que el anterior ya tiene notas.
                            printbuttonactions += '<button class="btn btn-warning btn-xs disabled"><i class="fa fa-check"></i></button> &nbsp;' ;
                            //printbuttonactions +=  '<button class="btn btn-xs btn-success disabled"><i class="fa fa-file-excel-o"></i></button> &nbsp;';
                            printbuttonactions += '<button class="btn btn-xs btn-info disabled"><i class="fa fa-send"></i></button> &nbsp;';                
                        break;
                        case 5:
                            printbuttonactions += '<buttton class="btn btn-primary disabled">Finalizar notas curso</button>';
                        break;
                        case 6:
                            printbuttonactions += '<buttton class="btn btn-primary" id="Finalizarasignacionnotascurso">Finalizar notas curso</button>';
                        break;
                        case 7:
                            printbuttonactions += '<buttton class="btn btn-danger disabled">El ingreso de notas fueron finalizados</button>';
                        break;


                    }

                printbuttonactions += '</center>';

                return printbuttonactions;
        }



        function FormatearValoresnull(valornull)
        {
            if(valornull === null || valornull === "null")
                return 0;
            else
                return valornull;
        }

        function Calcularpromedio(valoresacalcular,totalcursos)
        {

            var promediototal =  parseFloat(valoresacalcular) / parseFloat(totalcursos);

            return promediototal.toFixed(1)
        }


        $('#Contenido-tabla-nota #Table-notas-alumnos').on('keyup','.notasestudiante',ValidarNotaAlumno);
        function ValidarNotaAlumno(e)
        {
            var valornota = parseInt($(this).val());
            var idAlumno = $(this).data('idfichaestudiante');
            var elemento = $(this);
            var elementoformgroup = elemento.parent().parent(); 
            if(e.keyCode == 32)
            {
                $(this).val("");
                elementoformgroup.removeClass("has-error");
                elementoformgroup.removeClass("has-success");
            }
            else
            {
                if(Number(e.key) || e.key == 0 || e.key == undefined || e.key == "Backspace")
                {
                    if(valornota < 0 || valornota>100)
                    {
                        elemento.val("");
                        elementoformgroup.removeClass("has-error");
                        elementoformgroup.removeClass("has-success");
                    }
                    else
                    {
                        if(valornota<60)
                        {
                            elementoformgroup.removeClass("has-success");
                            elementoformgroup.addClass("has-error");
                        }
                        else
                        {
                            elementoformgroup.removeClass("has-error");
                            elementoformgroup.addClass("has-success");
                        }
                    }
                }
                else
                {
                    elemento.val("");
                    elementoformgroup.removeClass("has-error");
                    elementoformgroup.removeClass("has-success");


                }
            }
        }

        function EliminarValidacionesInputsPorNota(nota)
        {
            $.each($('.inputs'+nota),function(){
                var elemento = $(this);
                var elementoformgroup = elemento.parent().parent();        
                elementoformgroup.removeClass("has-error");
                elementoformgroup.removeClass("has-success");
            });
        }

        /*search coincidence table */

          $('#Table-notas-alumnos thead ').on('keyup','#buscarestudiante',function(){
              var filter = $(this).val().toUpperCase();
              $.each($('#Contenido-tabla-nota #Table-notas-alumnos tbody tr'),function(){
                  var td = $(this)[0].childNodes[0];
                  var coindicencia = $(td).text().toUpperCase().indexOf(filter);
                  
                  if(coindicencia > -1){
                  // $(td).text() == filter ? $(td).text().css({color : "yellow"}) : "";
                      $(this).show();
                  }
                  else{
                      $(this).hide();
                  }
              });
          });

        /* end search */

        $('#Contenido-tabla-nota #Table-notas-alumnos').on('click', '.botonhabilitaringresonota',function () {
            var nota = $(this).data('nota');
            var estado = $(this).data('estado');
            switch(estado)
            {
                case "deshabilitado":
                    $('.inputs'+nota).removeAttr("disabled");
                    $('.inputs'+nota).keyup();
                    $(this).html("<i class='fa fa-check-circle'></i>");
                    $(this).data('estado','habilitado');
                break;
                case "habilitado" :
                    $('.inputs'+nota).attr("disabled","");
                    $(this).html("<i class='fa fa-check'></i>");
                    $(this).data('estado','deshabilitado');
                    EliminarValidacionesInputsPorNota(nota);
                break;
            }       
        });

        $('#Contenido-tabla-nota #Table-notas-alumnos').on('click','.botoncrearnotas',function(){
            var nota = $(this).data('nota');
            var cantidadnopasaronvalidacion = 0;
            var arreglonotas = [];
            var jsonnota = {};
            var claserecorrer = '';
            var cantidaddisabled = 0;
            switch(nota){
                case "nota1" :
                    claserecorrer = ".inputsnota1";
                break;
                case "nota2" :
                    claserecorrer = ".inputsnota2";
                break;
                case "nota3" :
                    claserecorrer = ".inputsnota3";
                break;
                case "nota4" : 
                    claserecorrer = ".inputsnota4";
                break;
            }
            $(claserecorrer).each(function(){
                if($(this).is(":disabled")){
                    cantidaddisabled++;
                }
            })
            if(cantidaddisabled<= 0){
                $('#Contenido-tabla-nota #Table-notas-alumnos '+claserecorrer+'').each(function(){

                    var nombreestudiante = $(this).data('nombreestudiante')
                    var idnota = $(this).data('idnota');
                    var notaestudiante = $(this).val(); 
                    if($(this)[0].checkValidity() == false){
                        $.notify({icon: "fa fa-check" , message:"La nota de "+nombreestudiante+" "+$(this)[0].validationMessage},{type: "danger", z_index: 10000, delay: 5000});   
                        cantidadnopasaronvalidacion++;
                    }else{
                        if((idnota == "" || idnota == null) || (nota == ""  || nota == null )){ 
                           
                        }else{
                            arreglonotas.push({nota:notaestudiante, idnota : idnota});
                        }   
                    }
                });
                if(cantidadnopasaronvalidacion<=0){
                    jsonnota = {nota : nota , accion : "crear", docente_curso_id: iddocentecursoactivo ,notas : JSON.stringify(arreglonotas)};
                    AsignarNotas(jsonnota);
                }else{
                    $.notify({icon: "fa fa-check" , message: "No se pueden crear las notas."},{type: "danger", z_index: 10000, delay: 5000}); 
                }
            }else{
                
                $.notify({icon: "fa fa-check" , message: "Habilite el ingreso de notas . CLICK EN EL BOTÓN AMARILLO."},{type: "info", z_index: 10000, delay: 5000});
            }
        }) 

        $('#Contenido-tabla-nota #Table-notas-alumnos').on('click','.botoneditarnotas',function(){
           
            var nota = $(this).data('nota');
            var cantidadnopasaronvalidacion = 0;
            var arreglonotas = [];
            var jsonnota = {};
            var claserecorrer = '';
            var cantidaddisabled = 0;
            switch(nota){
                case "nota1" :
                    claserecorrer = ".inputsnota1";
                break;
                case "nota2" :
                    claserecorrer = ".inputsnota2";
                break;
                case "nota3" :
                    claserecorrer = ".inputsnota3";
                break;
                case "nota4" : 
                    claserecorrer = ".inputsnota4";
                break;
            }
             

            $(claserecorrer).each(function(){
                if($(this).is(":disabled")){
                    cantidaddisabled++;
                }
            })
            if(cantidaddisabled<=0){
                $('#Contenido-tabla-nota #Table-notas-alumnos '+claserecorrer+'').each(function(){

                    var nombreestudiante = $(this).data('nombreestudiante')
                    var idnota = $(this).data('idnota');
                    var notaestudiante = $(this).val(); 
                    if($(this)[0].checkValidity() == false){
                        $.notify({icon: "fa fa-check" , message:"La nota de "+nombreestudiante+" "+$(this)[0].validationMessage},{type: "danger", z_index: 10000, delay: 5000});   
                        cantidadnopasaronvalidacion++;
                    }else{
                        if((idnota == "" || idnota == null) || (nota == ""  || nota == null )){ 
                           
                        }else{
                            arreglonotas.push({nota:notaestudiante, idnota : idnota});
                        }   
                    }
                });
                if(cantidadnopasaronvalidacion<=0){
                    jsonnota = {nota : nota , accion : "editar", docente_curso_id: iddocentecursoactivo ,notas : JSON.stringify(arreglonotas)};
                    AsignarNotas(jsonnota);
                }else{
                    $.notify({icon: "fa fa-check" , message: "No se pueden editar las notas."},{type: "danger", z_index: 10000, delay: 5000}); 
                } 
            }else{
                $.notify({icon: "fa fa-check" , message: "Habilite el ingreso de notas . CLICK EN EL BOTÓN AMARILLO."},{type: "info", z_index: 10000, delay: 5000});
            }
        })       
        
        $('#Contenido-tabla-nota #Table-notas-alumnos').on('click','#Finalizarasignacionnotascurso',function(){
            if(confirm("Esta seguro de terminar el ingreso de notas al curso . Ya no prodra editar la ultima nota")){            
                var notas = [];
                $('#Contenido-tabla-nota #Table-notas-alumnos .filasnotasestudiante').each(function(){
                    var idnota = $(this).data('idnota');
                    notas.push({idnota : idnota});
                })
                var json = {notas : JSON.stringify(notas)};
                TerminarAsignacionNotasBimestre(json);
            }


        });


        function TerminarAsignacionNotasBimestre(jsonnota){
          genericAjax("POST", "ws/web/finalizaringresonotasbimestres", jsonnota, function(result){
            if(result.result)
            {
                ConsultarNotasxCurso(JSON.parse(sessionStorage.getItem("datosdeocentecursoactivo")))
                $.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
          });
        }

        function AsignarNotas(jsonnota){
            genericAjax("POST", "ws/web/asignarnotas", jsonnota, function(result){
                if(result.result)
                {
                    ConsultarNotasxCurso(JSON.parse(sessionStorage.getItem("datosdeocentecursoactivo")))
                    $.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                }
                else
                {
                    $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                }
            });
        }


        $('#Contenido-tabla-nota #Table-notas-alumnos').on('click','.botonsubirnotasconexcel',function(){
            var nota = $(this).data('nota');
            $('#Contenido-tabla-nota #Table-notas-alumnos #inputfileexcel'+nota).click();
            $('#Contenido-tabla-nota #Table-notas-alumnos').on('change','#inputfileexcel'+nota,function(){
                var file = $(this)[0].files[0];
                var claseinputs = $('.inputs'+nota);
                var columnanota = nota;     
                
                ObtenerDatosExcel(file,claseinputs,columnanota);
            });

        })

        function ObtenerDatosExcel(file,claseinputs,nota)
        {

            var reader  = new FileReader();
            reader.onload = function(event)
            {
                    mifile = event.target.result;

                    var oReq = new XMLHttpRequest();
                    oReq.open("GET", mifile, true);
                    oReq.responseType = "arraybuffer";

                    oReq.onload = function(e) {
                    var arraybuffer = oReq.response;

                    var data = new Uint8Array(arraybuffer);
                    var arr = new Array();
                    for(var i = 0; i != data.length; ++i) arr[i] = String.fromCharCode(data[i]);
                    
                    var bstr = arr.join("");
                    
                    
                    var workbook = XLSX.read(bstr, {type:"binary"});
                    //var workbook = XLS.read(bstr,{type:"binary"});
                    
                    var first_sheet_name = workbook.SheetNames[0];
                    var address_of_cell = 'A1'; 

                    var worksheet = workbook.Sheets[first_sheet_name];
                    
                    //var DatosDeExcel = XLS.utils.sheet_to_json[first_sheet_name];

                    var DatosDeExcel = XLSX.utils.sheet_to_json(worksheet);
                    LLenarInputNota(DatosDeExcel,claseinputs,file,nota);
                }

                    oReq.send();

            }
                reader.readAsDataURL(file);
        }

        function LLenarInputNota(datosdeexcel, claseaverificar,file,columnanota)
        {
            try{
                if(CompararTotalDeFilasYClases(datosdeexcel,claseaverificar))
                {
                    if(datosdeexcel[0][""+columnanota+""] != undefined)
                    {

                        $.each(claseaverificar,function(index,value){
                            $(this).val(FormatearValoresnull(datosdeexcel[index][""+columnanota+""]));
                            $(this).keyup();
                        })
                        $.notify({icon: "fa fa-check" , message:'Los datos se agregaron correctamente'},{type: "success", z_index: 10000, delay: 5000});
                    
                    }
                    else
                    {
                        throw new Error("No existe la columna de notas !");
                    }

                }
                else
                {
                    throw new Error("Las filas de la tabla y el total de alumnos no coinciden ! , asegurese de que sea correcto el total de alumnos");
                }
            }
            catch(exception)
            {
                claseaverificar.val("");
                claseaverificar.keyup();
                $.notify({icon: "fa fa-times" , message: exception},{type: "danger", z_index: 10000, delay: 5000});
            }
            finally{
                $.notify({icon: "fa fa-times" , message: 'El archivo '+file.name +" Se leyo correctamente" },{type: "info", z_index: 10000, delay: 5000});
                $('#Contenido-tabla-nota #Table-notas-alumnos').off('change','#inputfileexcel'+columnanota);
            }
        }   

        function CompararTotalDeFilasYClases(datosexcel,clase)
        {
            if(datosexcel.length === clase.length)
                return true;
            else
                return false;

        }
    /*Fin modulo notas. */

    /*Modulo de recuperaciones*/
       $('#gradosdelciclodisponible').on('click','.btn-darrecuperacion',function(){
             var iddocentecurso = $(this).val(); //falta llenar este dato
             var nombredocentecurso = $(this).data('nombredocentecurso');
             var datosciclogrado = $(this).data('datosciclogrado');
             var datosdocente = $(this).data('datosdocente');
              
             
             var jsondatos = {iddocentecurso : iddocentecurso , nombredocentecurso : nombredocentecurso, datosciclogrado : datosciclogrado , datosdocente : datosdocente };
             ConsultarRecuperacioensxCurso(jsondatos);           
        })

        function ConsultarRecuperacioensxCurso(informaciondocentecurso){
            //var id = informaciondocentecurso.iddocentecurso;
            $.getJSON("ws/web/consultarrecuperacionesxgradoycurso",
              {idgrado:informaciondocentecurso.datosciclogrado.id,idcurso:informaciondocentecurso.iddocentecurso},
              function(result){
                if(result.result){
                    AgregarContenidoAsignacionRecuperacionAEstudiantes(result.records,informaciondocentecurso)
                    if(sessionStorage.getItem("datosdeocentecursoactivo")){
                        sessionStorage.removeItem("datosdeocentecursoactivo");
                    }
                    sessionStorage.setItem("datosdeocentecursoactivo", JSON.stringify({iddocentecurso:informaciondocentecurso.iddocentecurso,nombredocentecurso:informaciondocentecurso.nombredocentecurso,datosciclogrado : informaciondocentecurso.datosciclogrado, datosdocente : informaciondocentecurso.datosdocente}));
                   
                    sesionesActivasDelSistema();
                }else{
                    $.notify({icon: "fa fa-check" , message:"No tiene asignaddos notas en este curso"},{type: "danger", z_index: 10000, delay: 5000});
                }
            });
        }



        function AgregarContenidoAsignacionRecuperacionAEstudiantes(datos,informaciondocentecurso){
          console.log(datos);
           $('#recuperaciones-nombreciclogrado').text(informaciondocentecurso.datosciclogrado.nombre);
           $('#recuperaciones-nombredocentecurso').text(informaciondocentecurso.nombredocentecurso);
           $('#Table-recuperaciones-alumnos tbody').html("");

           var es_decimal = JSON.parse(localStorage.getItem("usardecimalesenreportes")).es_decimal;
           var cont = 0;
           var innerHtml = '';
           if(datos.recuperacion.length > 0){
              $.each(datos.recuperacion,function(index,value){
                var nota = value.notas[0];
                var nota_recuperacion = es_decimal == 1 ? FormatearValoresnull(nota.nota_recuperacion) : parseInt(FormatearValoresnull(nota.nota_recuperacion).toFixed());
                
                var BotonEnviarNota = ((nota.nota_recuperacion === null && nota.finalizar_ingreso_recuperaciones != 1) ?
                                       '<button class="btn  btn-success botoncrearrecuperacion" title="Guardar la nota de recuperación" data-recuperacion='+nota.id+' data-accion="crear"><i class="fa fa-send"></i></button>' :
                                      ((nota.nota_recuperacion != null && nota.finalizar_ingreso_recuperaciones != 1) ? 
                                        '<button class="btn  btn-info botoncrearrecuperacion" title="Editar la nota de recuperación" data-recuperacion='+nota.id+' data-accion="editar"><i class="fa fa-send"></i></button>' :
                                        '<button class="btn btn-info" disabled><i class="fa fa-send"></i></button>'
                                      ));
                var BotonTerminarRecuperacion = ((nota.nota_recuperacion === null && nota.finalizar_ingreso_recuperaciones === 0) ? 
                                                 '<button class="btn btn-warning disabled">Finalizar recuperación <i class="fa fa-check"></i></button>':
                                                ((nota.nota_recuperacion != null && nota.finalizar_ingreso_recuperaciones === 0) ? 
                                                 '<button class="btn btn-warning botonfinalizarrecuperacion" data-recuperacion='+nota.id+'>Finalizar recuperación <i class="fa fa-check"></i></button>' :
                                                 '<button class="btn btn-primary" disabled>Recuperación finalizada <i class="fa fa-check"></i></button>'
                                                ));

                var BotonHabilitarNota = ((nota.finalizar_ingreso_recuperaciones != 1) ?
                                          '<button class="btn  btn-warning botonhabilitaringresorecuperacion" title="Habilitar ingreso de notas" data-estado="deshabilitado" data-nota='+nota.id+' data-nombreestudiante="'+value.estudiante+'"><i class="fa fa-check"></i></button>':
                                          '<button class="btn btn-warning" disabled><i class="fa fa-check"></i></button>'
                                         );
                  innerHtml += '<tr>';
                      innerHtml += '<td>'+(++cont)+'</td>'
                      innerHtml += '<td>'+value.estudiante+'</td>';
                      innerHtml += '<td>'+
                                      '<div class="input-group">'+
                                         '<div class="">'+
                                            '<input type="number" min="0" max="100" value='+nota_recuperacion+' class="form-control recuperacionestudiante" disabled required  data-idfichaestudiante='+value.ficha_id+' data-idnota='+nota.id+'  data-nombreestudiante="'+value.estudiante+'" id="inputrecuperacionnota'+nota.id+'">'+
                                          '</div>'+
                                          '<div class="input-group-btn">'+
                                              BotonHabilitarNota+
                                              BotonEnviarNota+
                                          '</div>'
                                      '</div>'
                                    '</td>';
                      innerHtml += '<td><button class="btn btn-danger botonvercursosperdidos" value='+value.ficha_id+'>Cursos perdidos <i class="fa fa-eye"></i></button></td>';
                      innerHtml += '<td>'+BotonTerminarRecuperacion+'</td>'; 
                  innerHtml += '</tr>';
              });
           }
           if(datos.perdieron.length > 0){
              innerHtml += '<tr class="danger text-center"><td colspan="5">ESTUDIANTES PERDIERON</td></tr>'
              $.each(datos.perdieron,function(index,value){
                var nota = value.notas[0];
                var nota_recuperacion = es_decimal == 1 ? FormatearValoresnull(nota.nota_recuperacion) : parseInt(FormatearValoresnull(nota.nota_recuperacion).toFixed());
                  innerHtml += '<tr>';
                      innerHtml += '<td>'+(++cont)+'</td>'
                      innerHtml += '<td>'+value.estudiante+'</td>';
                      innerHtml += '<td>N/T</td>';
                      innerHtml += '<td><button class="btn btn-danger botonvercursosperdidos" value='+value.ficha_id+'>Cursos perdidos <i class="fa fa-eye"></i></button></td>';
                      innerHtml += '<td><button class="btn btn-warning disabled">Finalizar recuperación <i class="fa fa-check"></i></button></td>'; 
                  innerHtml += '</tr>';
              });
           }

          $('#Table-recuperaciones-alumnos tbody').html(innerHtml);

           AgregarContenidoASessionStorage("#content-asignacionrecuperacionesaestudiantes",JSON.stringify({iddocentecurso:informaciondocentecurso.iddocentecurso,nombredocentecurso:informaciondocentecurso.nombredocentecurso,datosciclogrado : informaciondocentecurso.datosciclogrado,datosdocente : informaciondocentecurso.datosdocente}))
        }


        $('#Table-recuperaciones-alumnos').on('click', '.botonhabilitaringresorecuperacion',function () {
            var nota = $(this).data('nota');
            var estado = $(this).data('estado');
            switch(estado)
            {
                case "deshabilitado":
                    $('#inputrecuperacionnota'+nota).removeAttr('disabled');
                    $('#inputrecuperacionnota'+nota).change().focus();
                    $(this).html("<i class='fa fa-check-circle'></i>");
                    $(this).data('estado','habilitado');

                break;
                case "habilitado" :                    
                    $('#inputrecuperacionnota'+nota).attr('disabled','');
                    $(this).html("<i class='fa fa-check'></i>");
                    $(this).data('estado','deshabilitado');
                    var elementoformgroup = $('#inputrecuperacionnota'+nota).parent().parent();        
                    elementoformgroup.removeClass("has-error");
                    elementoformgroup.removeClass("has-success");
                break;
            }       
        });

        $('#Table-recuperaciones-alumnos').on('change','.recuperacionestudiante',ValidarNotaAlumno);
        
        $('#Table-recuperaciones-alumnos').on('click','.botoncrearrecuperacion',function(){
            var idrecuperacion = $(this).data('recuperacion');
            var cantidadnopasaronvalidacion = 0;
            var arreglonotas = [];
            var jsonnota = {};
            var claserecorrer = '';
            var cantidaddisabled = 0;
            var inputrecuperacion = $('#inputrecuperacionnota'+idrecuperacion);
                
            if(inputrecuperacion.is(":disabled")){
              cantidaddisabled++;
            }

            if(cantidaddisabled<= 0){
                
                var nombreestudiante = inputrecuperacion.data('nombreestudiante')
                var idnota = inputrecuperacion.data('idnota');
                var notarecuperaciones = inputrecuperacion.val(); 

                if(inputrecuperacion[0].checkValidity() == false){
                    $.notify({icon: "fa fa-check" , message:"La nota de "+nombreestudiante+" "+inputrecuperacion[0].validationMessage},{type: "danger", z_index: 10000, delay: 5000});   
                    cantidadnopasaronvalidacion++;
                }else{
                    if((idnota == "" || idnota == null)){ 
                       
                    }else{
                        arreglonotas.push({nota_recuperacion:notarecuperaciones, idnota : idnota});
                    }   
                }
                if(cantidadnopasaronvalidacion<=0){
                    jsonnota = {accion : $(this).data("accion"),notas : JSON.stringify(arreglonotas)};
                    AsignarRecuperacion(jsonnota);
                }else{
                    $.notify({icon: "fa fa-check" , message: "No se pueden crear las notas."},{type: "danger", z_index: 10000, delay: 5000}); 
                }
            }else{
                
                $.notify({icon: "fa fa-check" , message: "Habilite el ingreso de notas . CLICK EN EL BOTÓN AMARILLO."},{type: "info", z_index: 10000, delay: 5000});
            }
        }) 

        function AsignarRecuperacion(jsonnota){
            genericAjax("POST", "ws/web/asignarrecuperaciones", jsonnota, function(result){
                if(result.result)
                {
                    ConsultarRecuperacioensxCurso(JSON.parse(sessionStorage.getItem("datosdeocentecursoactivo")))
                    $.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                }
                else
                {
                    $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
                }
            });
            console.log(jsonnota)
        }

        $('#Table-recuperaciones-alumnos').on('click','.botonvercursosperdidos',function(){
          $('#Tabla-ver-cursos-perdidos tbody').html(""); 
          var id = $(this).val();
          $.getJSON("ws/web/consultarcursosperdidosxficha/"+id,function(result){
            if(result.result){
               var trcursos = "";
                $.each(result.records.notas,function(index,value){
                    trcursos += '<tr>'+
                                  '<td>'+
                                      (++index)+
                                  '</td>'+
                                  '<td>'+
                                    (value.curso)+
                                  '</td>'+
                                '</tr>';
                });
              $('#Tabla-ver-cursos-perdidos tbody').html(trcursos);
              $('#modal-ver-cursos-perdidos').modal('show');
            }else{
              $.notify({icon: "fa fa-check" , message: result.records},{type: "danger", z_index: 10000, delay: 5000});
            }
          });
        })

        $('#Table-recuperaciones-alumnos').on('click','.botonfinalizarrecuperacion',function(){
            var idnota = $(this).data('recuperacion');
            if(confirm("Esta seguro que desea finalizar el ingreso de recuperación. Ya no podra editar la nota")){
              $.get("ws/web/finalizarrecuperacion/"+idnota,function(result){
                if(result.result){
                    ConsultarRecuperacioensxCurso(JSON.parse(sessionStorage.getItem("datosdeocentecursoactivo")))
                    $.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                }else{
                  $.notify({icon: "fa fa-check" , message: result.records},{type: "danger", z_index: 10000, delay: 5000});     
                }
              })
            }
        })


             


         $("#buscarestudianteentabla").on("keyup", function() {
          var value = $(this).val().toLowerCase();
          $("#Table-recuperaciones-alumnos tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
          });
        });    





    /*Fin modulo de recuperaciones*/
});