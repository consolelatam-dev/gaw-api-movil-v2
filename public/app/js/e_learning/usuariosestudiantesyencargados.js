/*var BaseCompCalendar = function() {
    var initCalendar = function(){
        var $date    = new Date();
        var $d       = $date.getDate();
        var $m       = $date.getMonth();
        var $y       = $date.getFullYear();

        jQuery('.js-calendar').fullCalendar({
            header: {
                //center: 'title',
                right: 'prev,next agendaDay,agendaWeek,month'
            },
            locale: 'es',
            defaultView: 'agendaDay',
            firstDay: 1,
            editable: false,
            droppable: false,
            drop: function($date, $allDay) { // this function is called when something is dropped
                // retrieve the dropped element's stored Event Object
                var $originalEventObject = jQuery(this).data('eventObject');

                // we need to copy it, so that multiple events don't have a reference to the same object
                var $copiedEventObject = jQuery.extend({}, $originalEventObject);

                // assign it the date that was reported
                $copiedEventObject.start = $date;

                // render the event on the calendar
                // the last `true` argument determines if the event "sticks" (http://arshaw.com/fullcalendar/docs/event_rendering/renderEvent/)
                jQuery('.js-calendar').fullCalendar('renderEvent', $copiedEventObject, true);

                // remove the element from the "Draggable Events" list
                jQuery(this).remove();
            },
            eventClick: function(calEvent, jsEvent, view) {
                $(this).css('border-color', 'red');
                console.log(calEvent);
                console.log(jsEvent);
                console.log(view);

            },
            events: [
                {
                    id : 23,
                    title: 'Investigar teorema de pitagoras',
                    start: new Date($y, $m, 1),
                    allDay: true,
                    color: '#faeab9'
                },
                {
                    title: 'Conceptos de inforamtica',
                    start: new Date($y, $m, 2)
                },
                {
                    title: 'Reloj en',
                    start: new Date($y, $m, 5),
                    end: new Date($y, $m, 8),
                    allDay: true,
                    color: '#fac5a5'
                }
            ]
        });
    };
    return {
        init: function () {
            // Add Event functionality
            //addEvent();

            // FullCalendar, for more examples you can check out http://fullcalendar.io/
            //initEvents();
            initCalendar();
        }
    };
}();*/

/********************************************************************************
* Módulo desarrollado por XECA->developBy("César P.M")
********************************************************************************/

$(document).ready(function( ){ 


   /* Manejo de sesiones para pantalla */
        sessionActivaContenido = function(){
            if (sessionStorage.getItem("contenidoactivo")){
               $('#content-inicio,#content-tareas,#content-subir-tareas').hide();
                var jsonobtenido = JSON.parse(sessionStorage.getItem("contenidoactivo"));
                var contenido = jsonobtenido.contenido;
                var datos = $.parseJSON(jsonobtenido.datos);
                switch(contenido){  
                    case '#content-inicio':
                        cursosYCronograma();
                    break
                    case '#content-tareas':
                        tareas();
                        //AgregarInformacionAlumnoParaInscripcion(datos);
                    break;
                    case '#content-subir-tareas':
                        subirTareas();
                    break;
                    default:
                        cursosYCronograma();
                        //TablaIndexEstudiantes();
                }
            }
            else{
                cursosYCronograma();
                //TablaIndexEstudiantes();    
            }
        }();

        function AgregarContenidoASessionStorage(contenido,datos){
            $('#content-inicio,#content-tareas,#content-subir-tareas').hide();
            sessionStorage.removeItem("contenidoactivo");
            var jsoncontenido = {
                contenido : contenido,
                datos : datos
            }
            sessionStorage.setItem("contenidoactivo",JSON.stringify(jsoncontenido));
            $(contenido).show();     
        }
  /* Fin manejo de sesiones para pantalla*/
  /* Pantallas del sistema*/


    function cursosYCronograma(){
        AgregarContenidoASessionStorage("#content-inicio",JSON.stringify({}));
    }

    function tareas(){
        AgregarContenidoASessionStorage("#content-tareas",JSON.stringify({}));
    }


    function subirTareas(){
        AgregarContenidoASessionStorage("#content-subir-tareas",JSON.stringify({}));
    }
/* pantallas del sistema */

  /* Subir tarea estudiante*/
    $("#content-inicio .btn-curso").on('click',tareas);
    $("#content-tareas .entrega_tarea").on("click",subirTareas);
    $('#content-subir-tareas #regreso-curso').on('click',tareas);
    $('#content-tareas #regreso-inicio').on("click",cursosYCronograma);
    $('#content-subir-tareas #btn-subir-archivo').on('click',function(){
        $('#inputuploadfile').click();
    });

    $('#inputuploadfile').on('change',function(e){
        $('#btn-subir-archivo').button("loading");
        var archivo = e.target.files[0];
        var ext = archivo.name.split('.').pop();
           if(ext=="pdf" || ext=="docx" || ext=="doc" || ext== "xls" || ext == "txt" || ext== "ppt"){
               var reader = new FileReader();
                reader.onload = (function(file){
                    return function(e){
                        $('#btn-subir-archivo').button("reset");
                       cargarArchivoATabla(archivo.name,ext);
                       // $('#archivo-perfil').attr({"src":e.target.result ,"title" : file.name});
                    }
                })(archivo);
                reader.readAsDataURL(archivo);
           } else{
                $('#btn-subir-archivo').button("reset");
               $.notify({icon: "fa fa-times" , message: "Solamente se aceptan formatos (.pdf, .docx, doc, .xls,.ppt). Consulte con IT del sistema."},{type: "info", z_index: 10000, delay: 5000});
           }
    })

    function cargarArchivoATabla(nombre,extension){
        var archivoadjunto = "";
        switch(extension){
            case "pdf":
                archivoadjunto = '<a href="" class="text-danger"> <i class="fa fa-file-pdf-o"></i> '+nombre+'</a>';
            break;
            case "docx": case "doc":
                archivoadjunto = '<a href="" class="text-info"> <i class="fa fa-file-word-o"></i> '+nombre+'</a>';
            break;
            case "xls":
                archivoadjunto = '<a href="" class="text-success"> <i class="fa fa-file-excel-o"></i> '+nombre+'</a>';
            break;
            case "ppt":
                archivoadjunto = '<a href="" class="text-warning"> <i class="fa fa-file-powerpoint-o"></i> '+nombre+'</a>';
            break;
        }
        $('#archivo-seleccionado-enviar').html(archivoadjunto);
    }

    function iniciarFullCallendar(){
        var $date    = new Date();
        var $d       = $date.getDate();
        var $m       = $date.getMonth();
        var $y       = $date.getFullYear();

        jQuery('.js-calendar').fullCalendar({
            header: {
                //center: 'title',
                right: 'prev,next agendaDay,agendaWeek,month'
            },
            locale: 'es',
            defaultView: 'agendaDay',
            firstDay: 1,
            editable: false,
            droppable: false,
            /*drop: function($date, $allDay) { // this function is called when something is dropped
                // retrieve the dropped element's stored Event Object
                var $originalEventObject = jQuery(this).data('eventObject');

                // we need to copy it, so that multiple events don't have a reference to the same object
                var $copiedEventObject = jQuery.extend({}, $originalEventObject);

                // assign it the date that was reported
                $copiedEventObject.start = $date;

                // render the event on the calendar
                // the last `true` argument determines if the event "sticks" (http://arshaw.com/fullcalendar/docs/event_rendering/renderEvent/)
                jQuery('.js-calendar').fullCalendar('renderEvent', $copiedEventObject, true);

                // remove the element from the "Draggable Events" list
                jQuery(this).remove();
            },*/
            eventClick: function(calEvent, jsEvent, view) {
                subirTareas();
                //alert('Event: ' + calEvent.title);
                //alert('Coordinates: ' + jsEvent.pageX + ',' + jsEvent.pageY);
                //alert('View: ' + view.name);

                // change the border color just for fun
                $(this).css('border-color', 'red');
                console.log(calEvent);
                console.log(jsEvent);
                console.log(view);
            },
            events: [
                /*{
                    id : 23,
                    title: 'Investigar teorema de pitagoras',
                    start: new Date($y, $m, $d),
                    allDay: true,
                    color: '#faeab9'
                },*/
                {
                    title: '10 ejercicios practicos',
                    start: new Date($y, $m, $d)
                },
                /*{
                    title: 'Reloj en',
                    start: new Date($y, $m, $d),
                    end: new Date($y, $m, $d),
                    allDay: true,
                    color: '#fac5a5'
                }*/
            ]
        });
    }
    iniciarFullCallendar();
  /* fin subir tarea estudiante*/
})

// Initialize when page loads
//jQuery(function(){ BaseCompCalendar.init(); });