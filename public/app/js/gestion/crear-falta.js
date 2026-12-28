/**
 * La ventana "Crear faltas" de Disciplina (W-19). Las reglas las revisa el servidor: aquí se muestra lo que responde.
 *
 * alCrear()   se llama cuando la falta quedó guardada
 */
function prepararCrearFalta(alCrear) {
    const MAXIMO = 2;
    // Las fotos elegidas viven aquí y no en el campo del formulario: el navegador no deja quitar una sola de ese campo
    let fotos = [];

    function pintarFotos() {
        $("#GaleriaDeFotos").empty().append(fotos.map(function(foto) {
            const ver = $("<a></a>", { class: "btn btn-sm btn-default botonverimagen", href: foto.direccion, target: "_blank" })
                .append('<i class="fa fa-search-plus"></i> Ver');
            const eliminar = $("<a></a>", { class: "btn btn-sm btn-default botoneleiminar", href: "javascript:void(0)" })
                .append('<i class="fa fa-times"></i> Eliminar').data("foto", foto);
            const opciones = $('<div class="img-options-content"></div>')
                .append($("<h3></h3>", { class: "font-w400 text-white push-5", text: foto.archivo.name }), ver, " ", eliminar);
            return $('<div class="col-sm-6 animated fadeIn"></div>').append(
                $('<div class="img-container fx-img-rotate-r"></div>').append(
                    $("<img>", { class: "img-responsive", src: foto.direccion, alt: foto.archivo.name }),
                    $('<div class="img-options"></div>').append(opciones)));
        }));
    }

    function soltarFotos(cuales) {
        cuales.forEach(function(foto) { URL.revokeObjectURL(foto.direccion); });
        fotos = fotos.filter(function(foto) { return cuales.indexOf(foto) < 0; });
        pintarFotos();
    }

    function vaciar() {
        $("#form-add-falta")[0].reset();
        soltarFotos(fotos);
    }

    function pedirAlumnos() {
        const lista = $("#ficha_inscripcion_id_crear_falta");
        lista.empty().prop("disabled", true).select2({ placeholder: "Cargando alumnos..." });
        $.getJSON("ws/web/fichasinscripcionesporciclodisciplina").done(function(respuesta) {
            if(!respuesta.result) {
                lista.select2({ placeholder: respuesta.message });
                return;
            }
            // La opción vacía va primero: sin ella, el navegador elige solo al primer alumno
            lista.append("<option></option>", respuesta.records.map(function(alumno) {
                return $("<option></option>", { value: alumno.ficha_id, text: alumno.carnet + "  |  " + alumno.estudiante });
            })).prop("disabled", false).select2({ placeholder: "Seleccione un estudiante" });
        }).fail(function(respuesta) {
            lista.select2({ placeholder: "No se pudo cargar la lista" });
            avisarEnDisciplina(mensajeDeError(respuesta, "No se pudo cargar la lista de alumnos. Revisa tu conexión y vuelve a abrir la ventana."), false);
        });
    }

    $("#Boton-abrir-modal-crearfaltas").on("click", function() {
        vaciar();
        pedirAlumnos();
        $("#modal-add-falta").modal("show");
    });

    $("#subirArchivosDetalles").on("change", function() {
        const elegidas = Array.from(this.files);
        // Se vacía para poder elegir otra vez la misma foto después de quitarla
        $(this).val("");
        const validas = elegidas.filter(function(archivo) { return /^image\/(jpeg|png)$/.test(archivo.type); });
        if(validas.length < elegidas.length) avisarEnDisciplina("Solo se aceptan fotos JPG o PNG.", false);
        const entran = validas.slice(0, MAXIMO - fotos.length);
        if(entran.length < validas.length) avisarEnDisciplina("Se pueden subir " + MAXIMO + " fotos como máximo.", false);
        fotos = fotos.concat(entran.map(function(archivo) {
            return { archivo: archivo, direccion: URL.createObjectURL(archivo) };
        }));
        pintarFotos();
    });

    $("#GaleriaDeFotos").on("click", ".botoneleiminar", function() {
        const foto = $(this).data("foto");
        preguntar({ titulo: "Quitar foto", texto: "¿Quitar esta foto?", boton: "Quitar" }, function() { soltarFotos([foto]); });
    });

    $("#form-add-falta").on("submit", function(e) {
        e.preventDefault();
        const boton = $("#btn-guardar");
        // Con el botón apagado, un segundo clic no manda otra falta. Enter no pasa por el botón: por eso también se revisa aquí
        if(boton.prop("disabled")) return;
        if(!$("#ficha_inscripcion_id_crear_falta").val()) return avisarEnDisciplina("Elige un alumno.", false);
        if(!$.trim($(this).find("[name=descripcion]").val())) return avisarEnDisciplina("Escribe la descripción de la falta.", false);

        const datos = new FormData(this);
        fotos.forEach(function(foto) { datos.append("archivos[]", foto.archivo); });
        boton.prop("disabled", true);
        $.ajax({ url: $(this).attr("action"), type: "POST", dataType: "json", data: datos, processData: false, contentType: false })
            .done(function(respuesta) {
                avisarEnDisciplina(respuesta.message, respuesta.result);
                if(!respuesta.result) return;
                $("#modal-add-falta").modal("hide");
                vaciar();
                alCrear();
            }).fail(function(respuesta) {
                avisarEnDisciplina(mensajeDeError(respuesta, "No se pudo guardar la falta. Revisa tu conexión e intenta de nuevo."), false);
            }).always(function() {
                boton.prop("disabled", false);
            });
    });
}
