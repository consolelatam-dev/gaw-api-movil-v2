var BaseCompCalendar = function() {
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

                /*alert('Event: ' + calEvent.title);
                alert('Coordinates: ' + jsEvent.pageX + ',' + jsEvent.pageY);
                alert('View: ' + view.name);

                // change the border color just for fun
                $(this).css('border-color', 'red');*/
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

    var uiHelperSummernote = function(){
        // Init text editor in air mode (inline)
        jQuery('.js-summernote-air').summernote({
            airMode: true
          });

        // Init full text editor
        jQuery('.js-summernote').summernote({
            height: 100,
            minHeight: null,
            maxHeight: null
        });
    };
    return {
        init: function () {
            // Add Event functionality
            //addEvent();

            // FullCalendar, for more examples you can check out http://fullcalendar.io/
            //initEvents();
            initCalendar();
            uiHelperSummernote();
        }
    };
}();

$(document).ready( function() {
    $('#btn-agregar-abrir-modal-add-unidad').on('click',function() {
        $('#modal-add-unidad').modal("show");
    })
    $('#btn-abrir-modal-add-tema').on('click',function(){
        $('#modal-add-tema').modal("show");
    });
})


jQuery(function(){ BaseCompCalendar.init(); });