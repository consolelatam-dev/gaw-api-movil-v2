/********************************************************************************
 * Módulo desarrollado por XECA->developBy("César P.M")
 ********************************************************************************/
$(document).ready(function() {
    $(window).on('beforeunload', function(e) {
        if (pagoenproceso) {
            return "Se esta realizando un pago , por favor permanezca en la pagina";
        } else if (inscripcionenproceso) {
            return "Se esta inscribiendo un alumno, por favor permanezca en la pagina";
        } else if (anulacionreciboenproceso) {
            return "se esta anulando un recibo, por favor permanezca en la pagina";
        } else if (editandoestudiante || editandoencargado) {
            return "se esta editando un estudiante o un encargado, por favor permanezca en la pagina";
        }
    })
    App.initHelpers('magnific-popup');
    $('[data-toggle="tabs"] a, .js-tabs a').click(function(e) {
        e.preventDefault();
        $(this).tab('show');
    });
    listacargosenprocesodepago = [];
    pagoenproceso = false;
    idregistropago = 0;
    idfichaeditarfichaestudiante = 0;
    inscripcionenproceso = false;
    anulacionreciboenproceso = false;
    //acciones estudiante...
    uuiEditarEstudiante = '';
    guardandoestudiante = false;
    editandoestudiante = false;
    //acciones padre de familia
    uuiEditarEncargado = '';
    uuidParent = '';
    uuidStudent = '';
    uuidFicha = '';
    editandoencargado = false;
    processingData = false;

    es_decimal = 0;

    $.getJSON("crud/ciclos", function(result) {
        $('#id_ciclo').html("");
        if (result.result) {
            var optciclo = '<option></option>';
            result.records.forEach(function(valor) {
                optciclo += '<option value=' + valor.id + '>' + valor.ciclo + '</option>';
            });
            $('#id_ciclo').html(optciclo);
        }
    }, $('#id_ciclo').select2());
    $('#id_ciclo').on('change', function() {
        var id = $(this).val();
        genericAjax("POST", "ws/web/cambiarciclosesion/" + id, false, function(result) {
            if (result.result) {
                $.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $('#main-container').load("layouts/inscripcion");
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
    });
    sessionActivaIdInscripcion = function() {
        if (sessionStorage.getItem("idregistroinscripcionstorage")) {
            idregistroinscripcion = sessionStorage.getItem("idregistroinscripcionstorage");
        } else {
            idregistroinscripcion = 0;
        }
    }();
    sessionActivaContenido = function() {
        if (sessionStorage.getItem("contenidoactivo")) {
            $('#content-addinscripcion,#content-index,#content-pago,#content-boletainscripcion,#content-boletapago,#content-listado,#content-historialestudiante,#content-anularrecibosestudiante').hide();
            var jsonobtenido = JSON.parse(sessionStorage.getItem("contenidoactivo"));
            var contenido = jsonobtenido.contenido;
            var datos = $.parseJSON(jsonobtenido.datos);
            switch (contenido) {
                case '#content-addinscripcion':
                    AgregarInformacionAlumnoParaInscripcion(datos);
                    break;
                case '#content-boletainscripcion':
                    AgregarBoletaDeInscripciones(datos);
                    break;
                case '#content-pago':
                    //AgregarInformacionAlumnoParaPagos(datos);
                    ConsultarCargosXFichaDeEstudiante(datos)
                    break;
                case '#content-historialestudiante':
                    ConsultarInscripcionYHistorialRecibosXFicha(datos);
                    break;
                case '#content-listado':
                    TablaIndexListado();
                    break;
                case '#content-boletapago':
                    MostrarBoletaPago(datos);
                    break;
                case '#content-anularrecibosestudiante':
                    ConsultarRecibosXFicha(datos);
                    break;
                default:
                    TablaIndexEstudiantes();
            }
        } else {
            TablaIndexEstudiantes();
        }
    }();

    function AgregarContenidoASessionStorage(contenido, datos) {
        $('#content-addinscripcion,#content-index,#content-pago,#content-boletainscripcion,#content-boletapago,#content-listado,#content-historialestudiante,#content-anularrecibosestudiante,#add-student').hide();
        sessionStorage.removeItem("contenidoactivo");
        var jsoncontenido = {
            contenido: contenido,
            datos: datos
        }
        sessionStorage.setItem("contenidoactivo", JSON.stringify(jsoncontenido));
        $(contenido).show();
    }

    $(".btn-content-listado").on('click', function(e) {
        TablaIndexEstudiantes();
    });
    $('.btn-content-listado-inscritos').on('click', function() {
        TablaIndexListado();
    });

    $('.btn-add-student').on('click', function(e){
        $('#content-addinscripcion,#content-index,#content-pago,#content-boletainscripcion,#content-boletapago,#content-listado,#content-historialestudiante,#content-anularrecibosestudiante').hide();
        sessionStorage.removeItem("contenidoactivo");
        $("#add-student").show();
    });

    function TablaIndexEstudiantes() {
        designtable = '#fichas-inscripciones-table';
        ajax = "paginate/listadodeinscripcion";
        ordering = true;
        columns = [{
            data: 'rownum',
            name: 'rownum',
            class: "text-center"
        }, {
            data: 'carnet',
            name: 'carnet',
            class: "font-w600"
        },{
            data: 'nombre_completo',
            name: 'nombre_completo',
            class: "font-w600"
        }, {
            data: 'telefonos',
            name: 'telefonos',
            class: "hidden-xs hidden-sm hidden-md"
        }, {
            data: 'email',
            name: 'email',
            class: "hidden-xs hidden-sm hidden-md"
        }, {
            data: 'direccion',
            name: 'direccion',
            class: "hidden-xs hidden-sm hidden-md"
        }, {
            data: 'action',
            name: 'action',
            class: "text-center",
            orderable: false,
            searchable: false
        }];
        $.getScript("assets/js/pages/base_tables_datatables.js", function() {
            AgregarContenidoASessionStorage("#content-index", JSON.stringify({
                datos: "_"
            }))
        });
    }
    $('#fichas-inscripciones-table').on('click', '.btn-inscribir', function() {
        idregistroinscripcion = $(this).data('idregistro');
        ConsultarDatosEstudiante(idregistroinscripcion);
    });

    function ConsultarDatosEstudiante(id) {
        $.get("ws/web/datosestudiante/" + id, function(result) {
            if (result.result) {
                AgregarInformacionAlumnoParaInscripcion(result.records);
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
    }

    function AgregarInformacionAlumnoParaInscripcion(datos) {
        var informacionalumno = "#informacion-alumno-";
        $(informacionalumno + "codigo").text("");
        $(informacionalumno + "barcode").html("");
        $(informacionalumno + "nombre_completo").text("");
        $(informacionalumno + "edad").text("");
        $(informacionalumno + "direccion").text("");
        $(informacionalumno + "telefonos").text("");
        $(informacionalumno + "email").text("");
        $(informacionalumno + "sexo").text("");
        $(informacionalumno + "foto").attr("src", "");
        $(informacionalumno + "link").attr("href", "");
        $(informacionalumno + "id").val("");
        $(informacionalumno + "btn-asocc-parent").val("");
        var resultado = datos;
        $(informacionalumno + "codigo").text(resultado.carnet);
        $(informacionalumno + "barcode").html(resultado.bar_code);
        $(informacionalumno + "nombre_completo").text(resultado.nombre_completo);
        $(informacionalumno + "edad").text(resultado.edad + " años");
        $(informacionalumno + "direccion").text(resultado.full_address);
        $(informacionalumno + "telefonos").html(showPhones(resultado.phones));
        $(informacionalumno + "email").html(resultado.email);
        $(informacionalumno + "sexo").text(resultado.genero);
        $(informacionalumno + "foto").attr("src", resultado.foto);
        $(informacionalumno + "link").attr("href", resultado.foto);
        $(informacionalumno + "id").val(resultado.id);
        $(informacionalumno + "btn-asocc-parent").val(resultado.id);

        es_decimal = datos.parametros.DECIMALES_REPORTE_NOTAS == "TRUE" ? 1 : 0;
        if(datos.parents.length > 0){
            var tr_parents = '';
            var count = 0;
            $.each(datos.parents, function(i,v){
                tr_parents += '<tr class="text-w">';
                    tr_parents += '<td class="font-w600" style="width: 25%;">' + v.name  + '</td>';
                    tr_parents += '<td style="width: 25%;">' +  showPhones(v.phones) + '</td>';
                    tr_parents += '<td class="hidden-xs hidden-sm hidden-md" style="width: 20%;">' + v.relationship + '</td>';
                    tr_parents += '<td class="hidden-xs hidden-sm hidden-md" style="width: 20%;">' + v.detail + '</td>';
                    tr_parents += '<td style="width: 10%;">' + v.btn_edit_parent +' '+ v.btn_delete_parent + '</td>';
                tr_parents += '</tr>';
            });
            $('#table-parents-student tbody').html(tr_parents);
        } else {
            $('#table-parents-student tbody').html('<tr><td colspan="5"><h3 class="text-center">No tiene ninguna familiar asociado.</td></h3></tr>');
        }

        if (datos.historialfichasestudiante.length > 0) {
            var historyestudiante = '';
            var deschistoryestudiante = datos.historialfichasestudiante.sort().reverse();
            $.each(deschistoryestudiante, function(indice, valor) {
                var grado = valor.ciclogrado_reporte;
                var estado = "";
                var ganoOperdio = "";
                switch (valor.estado) {
                    case 1:
                        estado = "<label class='label label-success'>Activo</label>";
                        break;
                    case 2:
                        estado = "<label class='label label-warning'>De baja</label>";
                        break;
                    case 3:
                        estado = "<label class='label label-danger'>Expulsado</label>";
                        break;
                    case 4:
                        estado = "<label class='label label-primary'>Cambio grado</label>";
                        break;
                }
                /*var gradonoessemestral = (grado.grado.es_semestral != 1 && grado.grado.nivel != 9 && grado.grado.nivel != 10);
                var promediototal = CalcularPromedioNotaHistorial(gradonoessemestral,valor.notas);
                if(promediototal < 60){
                    ganoOperdio = "<label class='label label-danger'>"+promediototal.toFixed(2)+"</label>";
                }else{
                    ganoOperdio = "<label class='label label-success'>"+promediototal.toFixed(2)+"</label>";
                }*/
                var contenidoRecuperacion = (valor.tiene_recuperacion ? '<button class="btn btn-danger botonvercursosperdidos" data-datosalumno=\'' + (JSON.stringify(valor).replace(/\\'/g, "'")) + '\'>' + valor.datos_recuperacion.cantidad_notasperdidas + ' Cursos <i class="fa fa-eye"></i></button>' : 'N/T');
                historyestudiante += '<tr>';
                historyestudiante += '<td>' + (++indice) + '</td>';
                historyestudiante += '<td><em>' + valor.grado + '</em></td>';
                historyestudiante += '<td>' + contenidoRecuperacion + '</td>';
                historyestudiante += '<td>' + (valor.es_becado == 1 ? "SI" : "NO") + '</td>';
                historyestudiante += '<td>' + estado + '</td>';
                historyestudiante += '</tr>';
            });
            $('#Tabla-historial-inscripciones tbody').html(historyestudiante);
        } else {
            $('#Tabla-historial-inscripciones tbody').html('<tr><td colspan="5"><h3 class="text-center">No tiene registro de inscripciones.</td></h3></tr>');
        }
        if (sessionStorage.getItem("idregistroinscripcionstorage")) {
            sessionStorage.removeItem("idregistroinscripcionstorage");
        }
        sessionStorage.setItem("idregistroinscripcionstorage", idregistroinscripcion);
        AgregarContenidoASessionStorage("#content-addinscripcion", JSON.stringify(datos))
        $('#form-add-inscripcion-id').val(idregistroinscripcion)
    }
    
    function CalcularPromedioNotaHistorial(gradonoessemestral, notas) {
        var totalnota = 0;
        var cantidadcursos = 1;
        $.each(notas, function(index, value) {
            cantidadcursos++;
            totalnota += (gradonoessemestral ? (FormatearValoresnull(value.nota1) + FormatearValoresnull(value.nota2) + FormatearValoresnull(value.nota3) + FormatearValoresnull(value.nota4)) / 4 : (FormatearValoresnull(value.nota1) + FormatearValoresnull(value.nota2)) / 2);
        });
        return totalnota / cantidadcursos;
    }
    $('#Tabla-historial-inscripciones tbody').on('click', '.botonvercursosperdidos', function() {
        
        $('#minimo_cursos_perder_grado').text("");
        $('#cantidad_cursos_perdio_estudiante').text("");
        $('#Tabla-ver-cursos-perdidos tbody').html("");
        var datosalumno = $(this).data('datosalumno');
        $('#minimo_cursos_perder_grado').text(datosalumno.min_cursos_perder);
        $('#cantidad_cursos_perdio_estudiante').text(datosalumno.datos_recuperacion.cantidad_notasperdidas);
        var innerHtmlTB = '';
        $.each(datosalumno.datos_recuperacion.cursos_recuperacion, function(index, value) {
            var recuperacion = (value.nota_recuperacion === null || value.nota_recuperacion === "null" ? 0 : value.nota_recuperacion);
            var nota_recuperacion = es_decimal == 1 ? recuperacion : parseInt(recuperacion).toFixed();
            innerHtmlTB += '<tr>' + '<td>' + (++index) + '</td>' + '<td>' + value.curso + '</td>' + '<td>' + (value.finalizar_ingreso_recuperaciones == 1 ? "<i class='fa fa-check'></i>" : "<i class='fa fa-remove'></i>") + '</td>' + '<td style=' + (nota_recuperacion >= 60 ? "color:#46c37b" : "color:#d26a5c") + '>' + (nota_recuperacion) + '</td>' + '</tr>';
        });
        $('#Tabla-ver-cursos-perdidos tbody').html(innerHtmlTB);
        $('#modal-ver-cursosperdidos').modal("show");
    });
    $('#form-confirm-inscripcion').on('submit', function(e) {
        e.preventDefault();
        if (!inscripcionenproceso) {
            inscripcionenproceso = true;
            var boton = $('#form-confirm-inscripcion #boton-inscribir').button("loading");
            genericAjax($("#form-add-inscripcion").attr("method"), $("#form-add-inscripcion").attr("action"), $("#form-add-inscripcion").serialize(), function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $('#form-add-inscripcion #ciclo_grado_id').val("").trigger("change");
                    $('#form-add-inscripcion #carnet').val("");
                    $("#modal-confirm-inscripcion").modal("hide");
                    AgregarBoletaDeInscripciones(result.records);
                } else {
                    $.notify({
                        icon: "fa fa-times",
                        message: result.message
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
                boton.button("reset");
                inscripcionenproceso = false;
            });
        } else {
            $.notify({
                icon: "fa fa-times",
                message: "Hay una inscripción en proceso por favor espera"
            }, {
                type: "info",
                z_index: 10000,
                delay: 5000
            });
        }
    });

    function AgregarBoletaDeInscripciones(inscripcion) {
        var boletainscripciongrado = "#boleta-inscripcion-grado-";
        var boletainscripcionestudiante = "#boleta-inscripcion-estudiante-primera-";
        var boletainscripcionusuario = "#boleta-inscripcion-usuario-primera-";
        $(boletainscripcionestudiante + "nombre").text("");
        $(boletainscripcionestudiante + "edad").text("");
        $(boletainscripcionestudiante + "direccion").text("");
        $(boletainscripcionestudiante + "email").text("");
        $(boletainscripcionestudiante + "telefonos").html("");
        $(boletainscripciongrado + "nombre").text("");
        $(boletainscripciongrado + "seccion").text("");
        $(boletainscripciongrado + "nivel").text("");
        $(boletainscripcionusuario + "nombre").text("")
        $('#tabla-boleta-inscripciones tbody').html("");
        var grado = inscripcion.grado;
        var estudiante = inscripcion.estudiante;
        var usuario = inscripcion.registro;
        $(boletainscripcionestudiante + "nombre").text(estudiante.nombres);
        $(boletainscripcionestudiante + "edad").text(estudiante.edad);
        $(boletainscripcionestudiante + "email").text(estudiante.email);
        $(boletainscripcionestudiante + "direccion").text(estudiante.direccion);
        $(boletainscripcionestudiante + "telefonos").html(showPhones(estudiante.telefonos));
        $(boletainscripciongrado + "nombre").text(grado.nombre);
        $(boletainscripciongrado + "seccion").text(grado.seccion);
        $(boletainscripciongrado + "nivel").text(grado.nivel);
        $(boletainscripcionusuario + "nombre").text(usuario);
        var conttablacargo = 0;
        inscripcion.cargos.forEach(function(valor) {
            conttablacargo++;
            var trcargo = "<tr>";
            trcargo += "<td>" + conttablacargo + "</td>";
            trcargo += "<td class='text-center'>" + valor.descripcion + "</td>";
            trcargo += "<td class='text-center'>" + valor.monto + "</td>"
            trcargo += "</tr>";
            $('#tabla-boleta-inscripciones tbody').append(trcargo);
        });
        AgregarContenidoASessionStorage("#content-boletainscripcion", JSON.stringify(inscripcion));
    }
    $('#boton-imprimir-boleta-inscripcion-primera').on('click', function() {
        html2canvas($('#contenido-imprimir-boleta-inscripcion-primera'), {
            onrendered: function(canvas) {
                var imagen = canvas.toDataURL()
                var ventana = window.open('', 'imprimirinscripcion');
                var img = ventana.document.createElement("img");
                img.setAttribute("src", imagen);
                ventana.document.body.appendChild(img);
                ventana.document.close();
                ventana.focus();
                setTimeout(function() {
                    ventana.window.print();
                }, 300);
            }
        });
    })
    $('#form-add-estudiante').on('submit', NuevoEstudiante);

    function NuevoEstudiante(e) {
        if (!guardandoestudiante) {
            $('#modal-add-estudiante #btn-guardar-estudiante').button("loading");
            guardandoestudiante = true;
            e.preventDefault();
            genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize() + "&role=5", function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-add-estudiante").modal("hide");
                    $('#fichas-inscripciones-table').DataTable().ajax.reload();
                    $("#form-add-estudiante")[0].reset();
                    $("#form-add-estudiante").validate().resetForm();
                    $("#form-add-estudiante").find('div').removeClass('has-error');
                } else {
                    $.notify({
                        icon: "fa fa-times",
                        message: result.message
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
                $('#modal-add-estudiante #btn-guardar-estudiante').button("reset");
                guardandoestudiante = false;
            });
        } else {
            $.notify({
                icon: "fa fa-info",
                message: "Espere . Hay una petición procesandose."
            }, {
                type: "success",
                z_index: 10000,
                delay: 5000
            });
        }
    }
    $('#informacion-alumno-id').on('click', function(e) {
        uuiEditarEstudiante = $(this).val();
        $("#form-edit-estudiante")[0].reset();
        $("#form-edit-estudiante").validate().resetForm();
        $("#form-edit-estudiante").find('div').removeClass('has-error');
        genericAjax("GET", "ws/web/student/" + uuiEditarEstudiante, false, function(result) {
            if (result.result) {
                jQuery.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $("#modal-edit-estudiante").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit-estudiante #" + index + "_edit_estudiante").val(el);
                });
                $("#telefonos_edit_estudiante").importTags(result.records.telefonos);
                
                $('#form-edit-estudiante #foto-Estudiante').attr("src", result.records.path_profile);
                $('#municipio_id_edit_estudiante').val(result.records.municipio_id).trigger("change");
                
                result.records.genero == 1 ? $('#masculino_edit_estudiante').prop("checked", true) : $('#femenino_edit_estudiante').prop("checked", true);

                var parents = result.records.parents;
                
                if(parents.length > 0){
                    var tr_parents = '';
                    $.each(parents, function(index,value){
                        tr_parents += '<tr>';
                            tr_parents += '<td style="width: 25%;">' + value.parent.nombre_completo  + '</td>';
                            tr_parents += '<td style="width: 25%;">' +  showPhones(value.parent.phones) + '</td>';
                            tr_parents += '<td class="hidden-xs" style="width: 20%;">' + value.relationship + '</td>';
                            tr_parents += '<td class="hidden-xs" style="width: 30%;">' + value.observaciones + '</td>';
                        tr_parents += '</tr>';
                    });
                    $('#table-parents-student-on-modal tbody').html(tr_parents);
                } else {
                    $('#table-parents-student-on-modal tbody').html('<tr><td colspan="5"><h3 class="text-center">No tiene ninguna familiar asociado.</td></h3></tr>');
                }

            } else {
                jQuery.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
        e.preventDefault();
    });
    $('#form-edit-estudiante').on('submit', editarDatosEstudiante);

    function editarDatosEstudiante(e) {
        if (!editandoestudiante) {
            $('#modal-edit-estudiante #btn-editar').button("loading");
            editandoestudiante = true;
            e.preventDefault();
            var form = new FormData($(this)[0]);
            $.ajax({
                url: $(this).attr("action") + "/" + uuiEditarEstudiante,
                data: form,
                processData: false,
                contentType: false,
                type: "POST",
                success: function(result) {
                    if (result.result) {
                        $.notify({
                            icon: "fa fa-check",
                            message: result.message
                        }, {
                            type: "success",
                            z_index: 10000,
                            delay: 5000
                        });
                        $("#modal-edit-estudiante").modal("hide");
                        ConsultarDatosEstudiante(idregistroinscripcion);
                    } else {
                        $.notify({
                            icon: "fa fa-times",
                            message: result.message
                        }, {
                            type: "danger",
                            z_index: 10000,
                            delay: 5000
                        });
                    }
                    $('#modal-edit-estudiante #btn-editar').button("reset");
                    editandoestudiante = false;
                },
                error: function(err) {
                    $('#modal-edit-estudiante #btn-editar').button("reset");
                    editandoestudiante = false;
                }
            });
        } else {
            $.notify({
                icon: "fa fa-info",
                message: "Espere . Hay una petición procesandose."
            }, {
                type: "info",
                z_index: 10000,
                delay: 5000
            });
        }
    }

    $('#informacion-alumno-btn-asocc-parent').on('click', function(e) {
        uuidStudent = $(this).val();
        $("#modal-add-parent-from-student").modal('show');
    });

    $("#modal-add-parent-from-student #btn-add-parent-by-student").on('click', asoccParentFromStudent);

    function asoccParentFromStudent(e){
        if(!processingData){
            $("#modal-add-parent-from-student #btn-add-parent-by-student").button("loading");
            processingData = true;
            var parents = arrayListParent.length ? JSON.stringify(arrayListParent) : [] ;
            $.ajax({
                type: 'POST',
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                url: 'ws/web/parents-from-student',
                data: {
                    student: uuidStudent,
                    parents: parents
                },
                dataType: 'json',
                success: function(result) {
                    if (result.result) {
                        $.notify({
                            icon: "fa fa-check",
                            message: result.message
                        }, {
                            type: "success",
                            z_index: 10000,
                            delay: 5000
                        });
                        arrayListParent = [];
                        $("#modal-add-parent-from-student #search-input").val('');
                        $('#modal-add-parent-from-student .list-group-item').html("");
                        $('#modal-add-parent-from-student #modal-table-student-parents-selected tbody').html("");
                        $('#modal-add-parent-from-student #modal-table-student-parents-selected tfoot').hide();
                        $("#modal-add-parent-from-student").modal("hide");
                        ConsultarDatosEstudiante(uuidStudent);
                    } else {
                        $.notify({
                            icon: "fa fa-times",
                            message: result.message
                        }, {
                            type: "danger",
                            z_index: 10000,
                            delay: 5000
                        });
                    }
                    $('#modal-add-parent-from-student #btn-add-parent-by-student').button("reset");
                    processingData = false;
                }
            });
        } else {
            $.notify({
                icon: "fa fa-info",
                message: "Espere . Hay una petición procesandose."
            }, {
                type: "info",
                z_index: 10000,
                delay: 5000
            });
        }
        e.preventDefault();        
    }


    $("#table-parents-student").on('click','a.btn-edit-parent', function(e){
        uuiEditarEncargado = $(e.target).closest('a').data('uuid'); 
        $("#form-edit-parent-by-student")[0].reset();
        $("#form-edit-parent-by-student").validate().resetForm();
        $("#form-edit-parent-by-student").find('div').removeClass('has-error');
        genericAjax("GET", "ws/web/parent/" + uuiEditarEncargado, false, function(result) {
            if (result.result) {
                $.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $("#modal-edit-parent-by-student").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit-parent-by-student #" + index + "_parent_by_student").val(el);
                });
                $("#telefonos_parent_by_student").importTags(result.records.telefonos);
                $('#municipio_id_parent_by_student').val(result.records.municipio_id).trigger("change");
                if (result.records.genero == 0) $("#form-edit-parent-by-student #femenino_parent_by_student").prop('checked', true);
                else if (result.records.genero == 1) $("#form-edit-parent-by-student #masculino_parent_by_student").prop('checked', true);
                
                var students = result.records.students;
                
                if(students.length > 0){
                    var tr_student = '';
                    $.each(students, function(index,value){
                        tr_student += '<tr>';
                            tr_student += '<td style="width: 75%;">' + value.student.nombre_completo  + '</td>';
                            tr_student += '<td style="width: 25%;">' +  showPhones(value.student.phones) + '</td>';
                        tr_student += '</tr>';
                    });
                    $('#table-students-parent-on-modal tbody').html(tr_student);
                } else {
                    $('#table-students-parent-on-modal tbody').html('<tr><td colspan="5"><h3 class="text-center">No tiene ninguna estudiante asociado.</td></h3></tr>');
                }

            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
        e.preventDefault();
    });

    $("#btn-update-parent-by-student").on('click', editarDatosEncargado);

    function editarDatosEncargado(e) {
        if (!editandoencargado) {
            e.preventDefault();
            $('#modal-edit-parent-by-student #btn-update-parent-by-student').button("loading");
            editandoencargado = true;
            genericAjax("PUT", "crud/users/" + uuiEditarEncargado, $("#form-edit-parent-by-student").serialize(), function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-edit-parent-by-student").modal("hide");
                    ConsultarDatosEstudiante(idregistroinscripcion);
                } else {
                    $.notify({
                        icon: "fa fa-times",
                        message: result.message
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
                $('#modal-edit-parent-by-student #btn-update-parent-by-student').button("reset");
                editandoencargado = false;
            });
        } else {
            $.notify({
                icon: "fa fa-info",
                message: "Espere . Hay una petición procesandose."
            }, {
                type: "info",
                z_index: 10000,
                delay: 5000
            });
        }
    }

    $("#table-parents-student").on('click','a.btn-delete-parent', function(e){
        uuidParent = $(e.target).closest('a').data('uuid'); 
        uuidStudent = $(e.target).closest('a').data('uuid-student'); 
    });

    $('#form-delete-parent-from-student').on('submit', deleteParentFromStudent);
    

    function deleteParentFromStudent(e) {
        if (!processingData) {
            $('#btn-delete-parent').button("loading");
            processingData = true;
            genericAjax($(this).attr("method"), "ws/web/student/"+uuidStudent+"/parent/"+uuidParent+"/delete" , false, function(result) {
                if (result.result) {
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                    $("#modal-delete-parent-from-student").modal("hide");
                    ConsultarDatosEstudiante(uuidStudent);
                } else {
                    $.notify({
                        icon: "fa fa-times",
                        message: result.message
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
                $('#btn-delete-parent').button("reset");
                processingData = false;
            });
        } else {
            $.notify({
                icon: "fa fa-info",
                message: "Espere . Hay una petición procesandose."
            }, {
                type: "info",
                z_index: 10000,
                delay: 5000
            });
        }
        e.preventDefault();
    }

    /*.. acciones de pagina listado estudiantes inscritos...*/
    $('#input-buscar-estudiante').focus();
    $('#form-busqueda-estudiante').on('submit', function(e) {
        e.preventDefault();
        var spinner = new Spinner().spin()
        $('#listado-inscripciones-table tbody').html(spinner.el)
        $('#tabla-alumnos-solvencia tbody').html("");
        $.get("paginate/inscripciones", $(this).serialize(), function(result) {
            if (result.result) {
                InnerHtmlEstudiantes(result.records);
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
                $('#listado-inscripciones-table tbody').html("")
            }
        });
    })
    var InnerHtmlEstudiantes = function(data) {
        $('#listado-inscripciones-table tbody').html("")
        if (data.length > 0) {
            var innerhtml = "";
            var cont = 0;
            $.each(data, function(index, value) {
                ++cont;
                innerhtml += '<tr>';
                innerhtml += '<td style="width:5%;">' + cont + '</td>';
                innerhtml += '<td style="width:10%;">' + value.carnet + '</td>';
                innerhtml += '<td style="width:20%;">' + value.estudiante + '</td>';
                innerhtml += '<td style="width:30%;">' + value.grado + '</td>';
                innerhtml += '<td style="width:5%;">' + value.es_becado + '</td>';
                innerhtml += '<td style="width:7%;">' + value.estado + '</td>';
                innerhtml += '<td style="width:20%;"><div class="btn btn-group">' + value.accion + '</div></td>';
                innerhtml += '</tr>';
            })
            $('#listado-inscripciones-table tbody').html(innerhtml);
        }
    }

    function TablaIndexListado() {
        AgregarContenidoASessionStorage('#content-listado', JSON.stringify({
            datos: "_"
        }));
    }
    $('#listado-inscripciones-table').on('click', '.btn-editar-inscripcion', function(event) {
        idfichaeditarfichaestudiante = $(this).data('idficha');
        $.getJSON('ws/web/fichaestudiante/' + idfichaeditarfichaestudiante, function(result) {
            if (result.result) {
                $('#editar_inscripcion_edad_estudiante').text("");
                $('#editar_inscripcion_ciclo_grado_id').val("");
                $('#editar_inscripcion_estado').val("");
                $('#editar_inscripcion_carnet').val("");
                var resultado = result.records;
                $('#editar_inscripcion_edad_estudiante').text(result.records.solo_estudiante.edad);
                $('#editar_inscripcion_ciclo_grado_id').val(resultado.ciclo_grado_id).trigger("change");
                $('#editar_inscripcion_estado').val(resultado.estado).trigger("change");
                resultado.es_becado == 1 ? $('#editar_es_becado').prop("checked", true) : $('#editar_es_becado').prop("checked", false);
                $('#editar_inscripcion_carnet').val(resultado.carnet);
                $('#modal-edit-inscripcion-estudiante').modal("show");
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
    });
    $('#form-edit-inscripcion-estudiante').on('submit', function(e) {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize() + "&idficha=" + idfichaeditarfichaestudiante, function(result) {
            if (result.result) {
                $.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $('#modal-edit-inscripcion-estudiante').modal("hide");
                //$('#listado-inscripciones-table').DataTable().ajax.reload(); 
                $("#form-edit-inscripcion-estudiante")[0].reset();
                $("#form-edit-inscripcion-estudiante").validate().resetForm();
                $("#form-edit-inscripcion-estudiante").find('div').removeClass('has-error');
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
    });
    /* Informacion ficha y pagos estudiante */
    $('#listado-inscripciones-table').on('click', '.btn-datos-inscripcion', function() {
        uuidFicha = $(this).data("idficha");
        ConsultarInscripcionYHistorialRecibosXFicha(uuidFicha);
    });

    function ConsultarInscripcionYHistorialRecibosXFicha(id) {
        $.getJSON("ws/web/getinscripcionyhistorialrecibos/" + id, function(result) {
            if (result.result) {
                $.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                AgregarContenidoASessionStorage("#content-historialestudiante", JSON.stringify(id));
                AgregarInformacionInscripcionYHistorialRecibosXFicha(result.records);
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
    }

    /* Nombre, logo y contacto del establecimiento segun el nivel del alumno (parametros NIVEL_<n>.*) */
    function PintarDatosEstablecimiento(content, parametros) {
        if (!parametros) {
            return;
        }
        $(content + ' [data-parametro]').each(function () {
            $(this).text(parametros[$(this).data('parametro')] || '');
        });
        $(content + ' [data-parametro-src]').each(function () {
            $(this).attr('src', parametros[$(this).data('parametro-src')] || '');
        });
        $(content + ' [data-parametro-href]').each(function () {
            var partes = $(this).data('parametro-href').split('|');
            $(this).attr('href', partes[0] + (parametros[partes[1]] || ''));
        });
        $(content + ' [data-ocultar-si-vacio]').each(function () {
            $(this).toggle(!!parametros[$(this).data('ocultar-si-vacio')]);
        });
    }

    function AgregarInformacionInscripcionYHistorialRecibosXFicha(datos) {
        uuidFicha = datos.uuid;
        var datosestablecimiento = datos.parametros;
        var colorprimario = datosestablecimiento.CONFIGURACION_BOLETA_NOTA.colorprimario;
        var colorsecundario = datosestablecimiento.CONFIGURACION_BOLETA_NOTA.colorsecundario;
        var colornotaperdio = datosestablecimiento.CONFIGURACION_BOLETA_NOTA.colornotaperdio;
        var colornotagano = datosestablecimiento.CONFIGURACION_BOLETA_NOTA.colornotagano;
        var content = '#content-historialestudiante';
        PintarDatosEstablecimiento(content, datosestablecimiento);
        $(content + ' #boleta-inscripcion-estudiante-nombre').text("");
        $(content + ' #boleta-inscripcion-estudiante-direccion').text("");
        $(content + ' #boleta-inscripcion-estudiante-telefono').html("");
        $(content + ' #boleta-inscripcion-estudiante-edad').text("");
        $(content + ' #boleta-inscripcion-estudiante-email').html("");
        $(content + ' #boleta-inscripcion-grado-nombre').text("");
        $(content + ' #boleta-inscripcion-grado-seccion').text("");
        $(content + ' #boleta-inscripcion-grado-nivel').text("");
        $(content + ' #tabla-boleta-inscripciones tbody').html("");
        $(content + ' #tabla-recibos-fichaestudiante tbody').html("");
        $('#estudiante-boleta-nota-nombre').text("");
        $('#estudiante-boleta-nota-grado').text("");
        $('#lista-recibos').html("");
        var informacionfichaygrado = datos.informacionfichaygrado;
        $(content + ' #boleta-inscripcion-estudiante-nombre').text(informacionfichaygrado.estudiante.nombre_completo);
        $(content + ' #boleta-inscripcion-estudiante-direccion').text(informacionfichaygrado.estudiante.direccion);
        $(content + ' #boleta-inscripcion-estudiante-telefono').html(showPhones(informacionfichaygrado.estudiante.telefonos));
        $(content + ' #boleta-inscripcion-estudiante-edad').text(informacionfichaygrado.estudiante.edad);
        $(content + ' #boleta-inscripcion-estudiante-email').html(informacionfichaygrado.estudiante.email);
        $(content + ' #boleta-inscripcion-grado-nombre').text(informacionfichaygrado.grado.grado);
        $(content + ' #boleta-inscripcion-grado-seccion').text(informacionfichaygrado.grado.seccion);
        $(content + ' #boleta-inscripcion-grado-nivel').text(informacionfichaygrado.grado.descripcion_nivel);
        
        if(!informacionfichaygrado.imprimir_ficha){
           $("#btn-download-registration-form-student").hide();
        }

        //Load data to card inscription student
        var tagsInscription = "#ficha-inscripcion-student-";
        $(tagsInscription + "avatar").attr("src", "");
        $(tagsInscription + "avatar-link").attr("link","");
        $(tagsInscription + 'identification').text("");
        $(tagsInscription + 'name').text("");
        $(tagsInscription + 'address').text("");
        $(tagsInscription + 'email').html("");
        $(tagsInscription + 'phones').html("");
        $(tagsInscription + 'born').text("");
        $(tagsInscription + 'age').text("");
        $(tagsInscription + 'carer').text("");
        $(tagsInscription + 'level').text("");
        $(tagsInscription + 'section').text("");
        $(tagsInscription + 'working').text("");
        $(tagsInscription + 'number').text("");
        $(tagsInscription + 'mount').text("");
        $(tagsInscription + 'ppm').text("");
        $(tagsInscription + 'created').text("");
        $(tagsInscription + 'mother').text("");
        $(tagsInscription + 'father').text("");
        $(tagsInscription + 'manager').text("");
        $(tagsInscription + 'manager-address').text("");
        $(tagsInscription + 'manager-phones').html("");
        $(tagsInscription + 'manager-relationship').text("");
        $(tagsInscription + 'manager-email').html("");
        $(tagsInscription + 'employee-register').text("");

        $(tagsInscription + "avatar").attr("src", informacionfichaygrado.estudiante.avatar);
        $(tagsInscription + "avatar-link").attr("href",informacionfichaygrado.estudiante.avatar);
        $(tagsInscription + 'identification').text(informacionfichaygrado.estudiante.identification);
        $(tagsInscription + 'name').text(informacionfichaygrado.estudiante.nombre_completo);
        $(tagsInscription + 'address').text(informacionfichaygrado.estudiante.direccion);
        $(tagsInscription + 'email').html(informacionfichaygrado.estudiante.email);
        $(tagsInscription + 'phones').html(showPhones(informacionfichaygrado.estudiante.telefonos));
        $(tagsInscription + 'born').text(informacionfichaygrado.estudiante.date_born);
        $(tagsInscription + 'age').text(informacionfichaygrado.estudiante.edad + ' años');
        $(tagsInscription + 'carer').text(informacionfichaygrado.grado.grado);
        $(tagsInscription + 'level').text(informacionfichaygrado.grado.descripcion_nivel);
        $(tagsInscription + 'section').text(informacionfichaygrado.grado.seccion);
        $(tagsInscription + 'working').text(informacionfichaygrado.grado.descripcion_nivel);
        $(tagsInscription + 'number').text(informacionfichaygrado.no_recibo_inscripcion);
        $(tagsInscription + 'mount').text(informacionfichaygrado.valor_inscripcion);
        $(tagsInscription + 'ppm').text(informacionfichaygrado.mensualidad);
        $(tagsInscription + 'created').text(informacionfichaygrado.fecha_inscripcion);
        $(tagsInscription + 'mother').text(informacionfichaygrado.estudiante.mother);
        $(tagsInscription + 'father').text(informacionfichaygrado.estudiante.father);
        $(tagsInscription + 'manager').text(informacionfichaygrado.estudiante.manager);
        $(tagsInscription + 'manager-address').text(informacionfichaygrado.estudiante.manager_address);
        $(tagsInscription + 'manager-phones').html(showPhones(informacionfichaygrado.estudiante.manager_phones));
        $(tagsInscription + 'manager-relationship').text(informacionfichaygrado.estudiante.manager_relationship);
        $(tagsInscription + 'manager-email').html(informacionfichaygrado.estudiante.manager_email);
        $(tagsInscription + 'employee-register').text(informacionfichaygrado.estudiante.registro);
        //End data to card insciption student

        $('#estudiante-boleta-nota-tabla').html("");
        var count = 0;
        if (informacionfichaygrado.cargos_estudiante.length > 0) {
            $.each(informacionfichaygrado.cargos_estudiante, function(index, value) {
                count++;
                var apptr = '<tr>';
                apptr += '<td>' + count + '</td>';
                apptr += '<td class="text-center">' + value.cargo + '</td>';
                apptr += '<td class="text-center">' + value.monto + '</td>';
                apptr += "<td class='text-center'>" + value.status + "</td>";
                apptr += '</tr>';
                $(content + ' #tabla-boleta-inscripciones tbody').append(apptr);
            });
        } else {
            $(content + ' #tabla-boleta-inscripciones tbody').html("<h3>No existen cargos asignados</h3>");
        }
        if (datos.historialrecibos.length > 0) {
            var listarecibosficha = '';
            $.each(datos.historialrecibos, function(index, value) {
                listarecibosficha += '<div class="panel-group">';
                    listarecibosficha += '<div class="panel panel-info">';
                        listarecibosficha += '<div class="panel-heading">';
                            listarecibosficha += '<h4 class="panel-title">';
                                listarecibosficha += '<a data-toggle="collapse" href="#recibos-estudiante' + value.no_recibo + '">#' + value.no_recibo + ' | Emisor: ' + value.cajero + ' | Fecha: ' + value.fecha + ' | Total: ' + value.sumatoriasubtotal + ' </a>';
                            listarecibosficha += '</h4>';
                        listarecibosficha += '</div>';
                        listarecibosficha += '<div id="recibos-estudiante' + value.no_recibo + '" class="panel-collapse collapse">';
                            listarecibosficha += '<div class="content content-boxed">';
                                listarecibosficha += '<div class="block">';
                                    listarecibosficha += '<div class="block-header" style="border-bottom: 0px;">';
                                        listarecibosficha += '<ul class="block-options">';
                                            listarecibosficha += '<li>';
                                                listarecibosficha += '<button type="button"  class="boton-imprimir-boleta-recibo" data-idrecibo=' + value.no_recibo + '><i class="si si-printer"></i> Imprimir</button>';
                                            listarecibosficha += '</li>'
                                        listarecibosficha += '</ul>';
                                        listarecibosficha += '<h3 class="block-title">#'+ value.no_recibo +'</h3>'
                                    listarecibosficha += '</div>';
                                    listarecibosficha += '<div class="block-content block-content-narrow" id="content-receipts-number' + value.no_recibo + '" style="position:static">';
                                        // listarecibosficha += '<strong><p>#' + value.no_recibo + '</p></strong>';
                                        listarecibosficha += '<div class="row">';
                                            listarecibosficha += '<div class="col-xs-5 col-sm-5 col-lg-5" >';
                                                listarecibosficha += '<strong><p>' + datosestablecimiento.ESTABLECIMIENTO + '<br> ' + datosestablecimiento.NOMBRE_EMISOR + '</p></strong>';
                                                listarecibosficha += '<address>';
                                                    listarecibosficha += '<i class="fa fa-map-marker"></i>';
                                                    listarecibosficha += " " + value.direccion_comercial;
                                                    listarecibosficha += '<br>';
                                                    listarecibosficha += "NIT: " + datosestablecimiento.NIT_EMISOR;
                                                    listarecibosficha += '<br>';
                                                    listarecibosficha += '<i class="si si-link"></i>';
                                                    listarecibosficha += ' <a href="http://'+datosestablecimiento.PAGINA+'" target="_blank">' + datosestablecimiento.PAGINA + '</a><br>';
                                                    listarecibosficha += '<i class="si si-envelope"></i>';
                                                    listarecibosficha += ' <a href="mailto:'+datosestablecimiento.CORREO+'">' + datosestablecimiento.CORREO + '</a><br>';
                                                    listarecibosficha += '<i class="si si-call-end"></i>'; 
                                                    listarecibosficha += ' <a href="tel:'+ datosestablecimiento.TELEFONO +'">'+datosestablecimiento.TELEFONO + '</a>';
                                                listarecibosficha += '</address>';
                                            listarecibosficha += '</div>';
                                            listarecibosficha += '<div class="col-xs-3 col-sm-3 col-lg-3">';
                                                listarecibosficha += '<div class="logo">';
                                                    listarecibosficha += '<img src="' + datosestablecimiento.LOGO + '" class="col-sm-12">';
                                                listarecibosficha += '</div>';
                                            listarecibosficha += '</div>';
                                            listarecibosficha += '<div class="col-xs-4 col-sm-4 col-lg-4 text-right">';
                                                listarecibosficha += '<strong><p>' + value.estudiante + '</p></strong>';
                                                listarecibosficha += '<address>';
                                                    listarecibosficha += value.carnet;
                                                    listarecibosficha += '<br>';
                                                    listarecibosficha += value.grado;;
                                                    listarecibosficha += '<br>';
                                                    listarecibosficha += '<i class="si si-call-end"></i> '; 
                                                    listarecibosficha += showPhones(value.estudiantetelefono) ;
                                                listarecibosficha += '</address>';
                                            listarecibosficha += '</div>';
                                        listarecibosficha += '</div>';
                                        listarecibosficha += '<div class="row">';
                                            listarecibosficha += '<div class="col-sm-12">';
                                                listarecibosficha += '<table style="width:100%">';
                                                    listarecibosficha += '<thead>';
                                                        listarecibosficha += '<tr>';
                                                            listarecibosficha += '<th class="text-left" style="width: 5%;">#</th>';
                                                            listarecibosficha += '<th class"text-left" style="width:40%;">Descripción</th>';
                                                            listarecibosficha += '<th class="text-right" style="width: 10%;">Valor</th>';
                                                            listarecibosficha += '<th class="text-center" style="width: 15%;">Cantidad</th>';
                                                            listarecibosficha += '<th class="text-right" style="width: 10%;">Mora</th>';
                                                            listarecibosficha += '<th class="text-right" style="width: 20%;">Subtotal</th>';
                                                        listarecibosficha += '</tr>';
                                                    listarecibosficha += '</thead>';
                                                    listarecibosficha += '<tbody>';
                                                    $.each(value.detalles, function(indet, detalle) {
                                                        listarecibosficha += '<tr>';
                                                            listarecibosficha += '<td class="text-left">' + (++indet) + '</td>';
                                                            listarecibosficha += '<td class="text-left">' + (detalle.cargo) + '</td>';
                                                            listarecibosficha += '<td class="text-right">' + (detalle.monto) + '</td>';
                                                            listarecibosficha += '<td class="text-center">' + detalle.cantidad + '</td>';
                                                            listarecibosficha += '<td class="text-right">';
                                                                if(detalle.mora_aplicada){
                                                                    listarecibosficha += detalle.monto_mora;
                                                                }
                                                            listarecibosficha +=  '</td>';
                                                            listarecibosficha += '<td class="text-right">' + detalle.subtotal + '</td>';
                                                        listarecibosficha += '</tr>';
                                                    });
                                                        listarecibosficha += '<tr>';
                                                            listarecibosficha += '<td colspan="5" class="font-w600 text-right" style="border-top:1px solid black;">Total:</td>';
                                                            listarecibosficha += '<td class="text-right" style="border-top:1px solid black;"> ' + value.sumatoriasubtotal + '</td>';
                                                        listarecibosficha += '</tr>';
                                                        listarecibosficha += '<tr>';
                                                            listarecibosficha += '<td colspan="5" class="font-w600 text-right">Efectivo:</td>';
                                                            listarecibosficha += '<td class="text-right">' + (value.vuelto) + '</td>';
                                                        listarecibosficha += '</tr>';
                                                        listarecibosficha += '<tr>';
                                                            listarecibosficha += '<td colspan="5" class="font-w600 text-right">Vuelto:</td>';
                                                            listarecibosficha += '<td class="text-right">' + value.total + '</td>';
                                                        listarecibosficha += '</tr>';
                                                    listarecibosficha += '</tbody>';
                                                listarecibosficha += '</table>';
                                            listarecibosficha += '</div>';
                                        listarecibosficha += '</div>';
                                        listarecibosficha += '<br>';
                                        listarecibosficha += '<div style="position:static">';
                                            if(value.emisor_fel && value.certificate){
                                                listarecibosficha += '<div class="row">';
                                                    listarecibosficha += '<div class="col-sm-12 col-md-12 col-lg-12">';
                                                        listarecibosficha += '<ul class="list-unstyled" style="float:left;">';
                                                            listarecibosficha += '<li>SERIE: <span class="text-muted">' + value.serie + '</span></li>';
                                                            listarecibosficha += '<li>NÚMERO: <span class="text-muted">' + value.numero + '</span></li>';
                                                            listarecibosficha += '<li>NÚMERO DE AUTORIZACIÓN: <span class="text-muted">' + value.uuid + '</span></li>';
                                                            listarecibosficha += '<li>CERTIFICADOR: <span class="text-muted">' + value.certificador + '</span></li>';
                                                            listarecibosficha += '<li>NIT DEL CERTIFICADOR: <span class="text-muted">' + value.nit_certificador + '</span></li>';
                                                            listarecibosficha += '<li><span class="text-muted"><a href="'+value.link_fel+'" target="_blank">'+value.link_fel+'</a></span></li>';
                                                        listarecibosficha += '</ul>';
                                                    listarecibosficha += '</div>';
                                                listarecibosficha += '</div>';
                                            }
                                            listarecibosficha += '<div class="row">';
                                                listarecibosficha += '<div class="col-sm-6 col-md-6 col-lg-6">';
                                                    listarecibosficha += '<ul class="list-unstyled" style="float:left;">';
                                                        listarecibosficha += '<li>FECHA DE EMISIÓN: <span class="text-muted">' + value.fecha + '</span></li>';
                                                        listarecibosficha += '<li><span class="text-muted">' + value.cajero + '</span></li>';
                                                    listarecibosficha += '</ul>';
                                                listarecibosficha += '</div>';
                                                listarecibosficha += '<div class="col-sm-6 col-md-6 col-lg-6">';
                                                    listarecibosficha += '<p style="float:right;"> Firma y Sello</p>';
                                                listarecibosficha += '</div>';
                                            listarecibosficha += '</div>';
                                            listarecibosficha += '<div class="row">';
                                                listarecibosficha += '<div class="col-sm-12 col-lg-12 col-md-12">';
                                                    listarecibosficha += '<hr style="border-top:1px #black solid;">';
                                                    if(value.emisor_fel && value.certificate){
                                                        listarecibosficha += '<ul class="list-unstyled">';
                                                        $.each(value.frases, function(indet, frase) {
                                                            listarecibosficha += '<li><p class="text-center" style="font-size:70%;">'+frase.frase+'</p></li>';
                                                        });
                                                        listarecibosficha += '</ul>';
                                                    } else {
                                                        listarecibosficha += '<p class="text-center" style="font-size:70%;">NOTA: Después de extenderse este recibo no se acepta ninguna devolución Exento de IVA Art. 8, Decreto No. 27-92 del Congreso de la República.</p>';
                                                    }                                                  
                                                listarecibosficha += '</div>';
                                            listarecibosficha += '</div>';
                                        listarecibosficha += '</div>';
                                    listarecibosficha += '</div>';
                                listarecibosficha += '</div>';
                            listarecibosficha += '</div>';
                        listarecibosficha += '</div>';
                    listarecibosficha += '</div>';
                listarecibosficha += '</div>';
            });
            $('#Block-ficha-recibos #lista-recibos').html(listarecibosficha);
        }
        if (!$.isEmptyObject(datos.nota)) {
            $('#contenido-promediocuadrodehonor').text("");
            es_decimal = datos.parametros.DECIMALES_REPORTE_NOTAS == "TRUE" ? 1 : 0;
            var promediocuadrodehonor = 0;
            $('#estudiante-boleta-nota-nombre').text(datos.nota.fichanombre);
            $('#estudiante-boleta-nota-grado').text(datos.nota.gradonombre);
            var gradonoessemestral = (datos.nota.gradoes_semestral != 1 && datos.nota.gradonivel != 9 && datos.nota.gradonivel != 10);
            var cantidadingresonotas = datos.nota.cantidad_ingreso_notas;
            var tablaboletanotas = '<table width="100%;" class="tablahead tablenota">';
            tablaboletanotas += '<thead>';
            tablaboletanotas += '<tr>';
            tablaboletanotas += '<th rowspan="2" style="vertical-align: middle; text-align: center;" class="colorprimario">No.</th>';
            tablaboletanotas += '<th rowspan="2" style="vertical-align: middle; text-align: center;" class="colorprimario">Curso</th>';
            tablaboletanotas += '<th colspan=' + cantidadingresonotas + ' style="vertical-align: middle; text-align: center;" class="colorsecundario">Nota</th>';
            tablaboletanotas += '<th rowspan="2" style="vertical-align: middle; text-align: center;" class="colorprimario">Promedio</th>';
            tablaboletanotas += '</tr>';
            tablaboletanotas += '<tr>';
            if (cantidadingresonotas == 1 || cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4) {
                tablaboletanotas += '<th style="text-align: center;" class="colorsecundario">Nota1</th>';
            }
            if (cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4) {
                tablaboletanotas += '<th style="text-align: center;" class="colorsecundario">Nota2</th>';
            }
            if (cantidadingresonotas == 3 || cantidadingresonotas == 4) {
                tablaboletanotas += '<th style="text-align: center;" class="colorsecundario">Nota3</th>';
            }
            if (cantidadingresonotas == 4) {
                tablaboletanotas += '<th style="text-align: center;" class="colorsecundario">Nota4</th>';
            }
            tablaboletanotas += '</tr>';
            tablaboletanotas += '</thead>';
            tablaboletanotas += '<tbody>';
            var cont = 0;
            var cantidadcursos = datos.nota.notas.length;
            var sumatorianota1 = 0;
            var sumatorianota2 = 0;
            var sumatorianota3 = 0;
            var sumatorianota4 = 0;
            $.each(datos.nota.notas, function(index, value) {
                var nota1 = (es_decimal == 1 ? value.nota1 : parseInt(value.nota1.toFixed()));
                var nota2 = (es_decimal == 1 ? value.nota2 : parseInt(value.nota2.toFixed()));
                var nota3 = (es_decimal == 1 ? value.nota3 : parseInt(value.nota3.toFixed()));
                var nota4 = (es_decimal == 1 ? value.nota4 : parseInt(value.nota4.toFixed()));
                switch (cantidadingresonotas) {
                    case 1:
                        var promedio = (nota1) / 1;
                        break;
                    case 2:
                        var promedio = (nota1 + nota2) / 2;
                        break;
                    case 3:
                        var promedio = (nota1 + nota2 + nota3) / 3;
                        break;
                    case 4:
                        var promedio = (nota1 + nota2 + nota3 + nota4) / 4;
                        break;
                }
                if (es_decimal == 0) {
                    promedio = parseInt(promedio.toFixed());
                } else {
                    promedio = parseFloat(promedio.toFixed(2));
                }
                sumatorianota1 += nota1;
                sumatorianota2 += nota2;
                sumatorianota3 += nota3;
                sumatorianota4 += nota4;
                tablaboletanotas += '<tr>';
                tablaboletanotas += '<td>' + (++cont) + '</td>';
                tablaboletanotas += '<td>' + value.curso + '</td>';
                if (cantidadingresonotas == 1 || cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4) {
                    tablaboletanotas += '<td style="color :' + (nota1 < 60 ? colornotaperdio : colornotagano) + '">' + nota1 + '</td>';
                }
                if (cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4) {
                    tablaboletanotas += '<td style="color :' + (nota2 < 60 ? colornotaperdio : colornotagano) + '">' + nota2 + '</td>';
                }
                if (cantidadingresonotas == 3 || cantidadingresonotas == 4) {
                    tablaboletanotas += '<td style="color :' + (nota3 < 60 ? colornotaperdio : colornotagano) + '">' + nota3 + '</td> ';
                }
                if (cantidadingresonotas == 4) {
                    tablaboletanotas += '<td style="color :' + (nota4 < 60 ? colornotaperdio : colornotagano) + '">' + nota4 + '</td>';
                }
                tablaboletanotas += '<td style="color :' + (promedio < 60 ? colornotaperdio : colornotagano) + '">' + promedio + '</td>';
                tablaboletanotas += '</tr>';
            })
            var prom1 = (es_decimal == 1 ? parseFloat(sumatorianota1 / cantidadcursos) : parseInt((sumatorianota1 / cantidadcursos).toFixed()));
            var prom2 = (es_decimal == 1 ? parseFloat(sumatorianota2 / cantidadcursos) : parseInt((sumatorianota2 / cantidadcursos).toFixed()));
            var prom3 = (es_decimal == 1 ? parseFloat(sumatorianota3 / cantidadcursos) : parseInt((sumatorianota3 / cantidadcursos).toFixed()));
            var prom4 = (es_decimal == 1 ? parseFloat(sumatorianota4 / cantidadcursos) : parseInt((sumatorianota4 / cantidadcursos).toFixed()));
            if (cantidadingresonotas > 3) {
                promediocuadrodehonor = parseFloat((prom1 + prom2 + prom3) / 3);
            } else {
                promediocuadrodehonor = parseFloat((prom1 + prom2) / 2);
            }
            if (es_decimal == 0) {
                promediocuadrodehonor = parseInt(promediocuadrodehonor.toFixed());
            } else {
                promediocuadrodehonor = parseFloat(promediocuadrodehonor.toFixed(2));
            }
            tablaboletanotas += '<tr>';
            tablaboletanotas += '<td colspan="2"></td>';
            if (cantidadingresonotas == 1 || cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4) {
                tablaboletanotas += '<td style="color :' + (prom1 < 60 ? colornotaperdio : colornotagano) + '">' + prom1 + '</td>';
            }
            if (cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4) {
                tablaboletanotas += '<td style="color :' + (prom2 < 60 ? colornotaperdio : colornotagano) + '">' + prom2 + '</td>';
            }
            if (cantidadingresonotas == 3 || cantidadingresonotas == 4) {
                tablaboletanotas += '<td style="color :' + (prom3 < 60 ? colornotaperdio : colornotagano) + '">' + prom3 + '</td>';
            }
            if (cantidadingresonotas == 4) {
                tablaboletanotas += '<td style="color :' + (prom4 < 60 ? colornotaperdio : colornotagano) + '">' + prom4 + '</td>';
            }
            tablaboletanotas += '<td></td>';
            tablaboletanotas += '</tr>';
            tablaboletanotas += '</tbody>';
            tablaboletanotas += '</table>';
            $('#estudiante-boleta-nota-tabla').html(tablaboletanotas);
            $('#contenido-promediocuadrodehonor').text(promediocuadrodehonor);
        }

        if (datos.bitacora.length > 0) {
            $("#bitacora_ficha").dataTable().fnClearTable();
			count = 1;					
			$.each(datos.bitacora, function( index, value)
			{		
				$("#bitacora_ficha").dataTable().fnAddData([ 
					count++,
					value.user,
                    value.description,	
                    value.system,
                    value.created_at
				]);
			});
        } else {
            $('#bitacora_ficha tbody').html("<h3>Sin registros</h3>");
        }
    }
    $('#btn-print-list-payment-per-year').on('click', function() {
        html2canvas($('#list-payment-per-year'), {
            onrendered: function(canvas) {
                var imagen = canvas.toDataURL()
                var ventana = window.open('', 'dues');
                var img = ventana.document.createElement("img");
                img.setAttribute("src", imagen);
                ventana.document.body.appendChild(img);
                ventana.document.close();
                ventana.focus();
                setTimeout(function() {
                    ventana.window.print();
                }, 300);
            }
        });
    })

    // $('#content-historialestudiante #lista-recibos').on('click', '.boton-imprimir-boleta-recibo', function() {
    //     var id = $(this).data('idrecibo');
    //     html2canvas($("#content-receipts-number" + id)).then(canvas => {
    //         var imagen = canvas.toDataURL()
    //         var ventana = window.open('', 'receipts');
    //         var img = ventana.document.createElement("img");
    //         img.setAttribute("src", imagen);
    //         ventana.document.body.appendChild(img);
    //         ventana.document.close();
    //         ventana.focus();
    //         setTimeout(function() {
    //             ventana.window.print();
    //         }, 300);
    //     });
    // })

    $('#content-historialestudiante #lista-recibos').on('click', '.boton-imprimir-boleta-recibo', function() {
        var id = $(this).data('idrecibo');
        var contenidoImprimir = $('#recibos-estudiante' + id).clone();
        var contenedorImpresion = $('<div id="print-container-temp"></div>');
        var printStyles = `
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #print-container-temp, #print-container-temp * {
                visibility: visible;
            }
            #print-container-temp {
                position: absolute;
                left: 0;
                top: 0;
            }
        }
    </style>
`;
        $('head').append(printStyles);
        contenedorImpresion.append(contenidoImprimir);
        $('body').append(contenedorImpresion);
        window.print();
        contenedorImpresion.remove();
        $('head').find('style').last().remove();
    })

    $('#btn-print-report-card-student').on('click', function() {
        html2canvas($('#report-card-student'), {
            onrendered: function(canvas) {
                var imagen = canvas.toDataURL()
                var ventana = window.open('', 'card_student');
                var img = ventana.document.createElement("img");
                img.setAttribute("src", imagen);
                ventana.document.body.appendChild(img);
                ventana.document.close();
                ventana.focus();
                setTimeout(function() {
                    ventana.window.print();
                }, 300);
            }
        });
    })

    $('#btn-print-form-register').on('click', function() {
        html2canvas($('#registration-form-student'), {
            onrendered: function(canvas) {
                var imagen = canvas.toDataURL()
                var ventana = window.open('', 'registration_form');
                var img = ventana.document.createElement("img");
                img.setAttribute("src", imagen);
                ventana.document.body.appendChild(img);
                ventana.document.close();
                ventana.focus();
                setTimeout(function() {
                    ventana.window.print();
                }, 300);
            }
        });
    })

    $('#btn-download-registration-form-student').on('click', function() {
        window.location.href = "ws/web/ficha-inscripcion/"+uuidFicha+"/document-word";
    });
    
    /* fin informacion ficha, pagos y ficha de inscripcion */
    /* Inicio edicion cargos */
    $('#listado-inscripciones-table').on('click', '.btn-cargos-inscripcion', function() {
        var id = $(this).data("idficha");
        getCargosXfichaDeEstudianteEdit(id)
    });

    function getCargosXfichaDeEstudianteEdit(id) {
        $.getJSON("ws/web/getcargosxfichaestudiante/" + id, function(result) {
            if (result.result) {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                AgregarInformacionCargosxfichadeestudianteedit(result.records)
                $('#modal-edit-cargos-estudiante').modal("show");
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
    }

    function AgregarInformacionCargosxfichadeestudianteedit(datos) {
        $('#nombre-cargos-estudiante-edit').text("");
        $('#table-cargos-estudiante-edit tbody').html("");
        $('#nombre-cargos-estudiante-edit').text(datos.estudiante);
        var cont = 1;
        $.each(datos.cargos, function(index, valor) {
            var filcar = '<tr>';
            filcar += '<td>' + cont + '</td>';
            filcar += '<td>' + valor.cargo + '</td>';
            filcar += '<td><input type="text" class="form-control" value=' + valor.monto + ' ' + (valor.estado == 1 ? "disabled" : "") + ' id="inputeditarmontocargoficha' + valor.id + '" ></td>';
            filcar += '<td>';
                if(valor.aplica_mora){
                    filcar += '<span class="badge label label-info" title="Fecha limite de pago: '+valor.fecha_limite_pago+'. Mora: '+valor.frecuencia_aplicada+'">'+ valor.monto_mora_aplicada +'</span>';
                }
            filcar += '</td>';
            filcar += '<td>' + (valor.estado == 1 ? "<label class='label label-success'>Pagado</label>" : "<label class='label label-warning'>Pendiente</label>") + '</td>';
            filcar += '<td>';
            filcar += '<div class="btn-group-xs">';
            if (valor.estado == 1) {
                filcar += '<button class="btn btn-xs btn-success disabled">';
                filcar += '<i class="fa fa-send"></i>';
                filcar += '</button>';
                filcar += '<button class="btn btn-xs btn-danger disabled">';
                filcar += '<i class="fa fa-trash-o"></i>';
                filcar += '</button>';
            } else {
                filcar += '<button class="btn btn-xs btn-success btn-oneditarcargoestudiantes" value=' + valor.id + ' id="botoneditarcargoficha' + valor.id + '">';
                filcar += '<i class="fa fa-send"></i>';
                filcar += '</button> &nbsp;';
                filcar += '<button class="btn btn-xs btn-danger btn-eliminarcargoestudiantes" value=' + valor.id + '>';
                filcar += '<i class="fa fa-trash-o"></i>';
                filcar += '</button>';
            }
            filcar += '</div>';
            filcar += '</td>';
            filcar += '</tr>';
            $('#table-cargos-estudiante-edit tbody').append(filcar);
            cont++;
        });
    }
    $('#table-cargos-estudiante-edit tbody').on('click', '.btn-oneditarcargoestudiantes', function() {
        var idcargo = $(this).val();
        var datos = $('#inputeditarmontocargoficha' + idcargo).val();
        EnviarcargosFichaEditar(datos, idcargo)
    });

    function EnviarcargosFichaEditar(datos, id) {
        $.ajax({
            type: "post",
            url: "ws/web/cargosfichaeditar/" + id,
            data: {
                monto: datos
            },
            dataType: "json",
            success: function(result) {
                if (result.result) {
                    getCargosXfichaDeEstudianteEdit(result.records);
                    $.notify({
                        icon: "fa fa-check",
                        message: result.message
                    }, {
                        type: "success",
                        z_index: 10000,
                        delay: 5000
                    });
                } else {
                    $.notify({
                        icon: "fa fa-times",
                        message: result.message
                    }, {
                        type: "danger",
                        z_index: 10000,
                        delay: 5000
                    });
                }
            }
        });
    }
    $('#table-cargos-estudiante-edit tbody').on('click', '.btn-eliminarcargoestudiantes', function() {
        const idcargo = $(this).val();
        const fila = $(this).closest('tr');
        const cargo = fila.children('td').eq(1).text();
        const monto = fila.find('input').prop('defaultValue'); // El guardado, no el que se esté escribiendo
        const estudiante = $('#nombre-cargos-estudiante-edit').text();
        preguntar({
            titulo: "Eliminar cargo",
            texto: "¿Eliminar el cargo \"" + cargo + "\", de Q. " + monto + ", de " + estudiante + "?\nNo se puede deshacer.",
            boton: "Eliminar",
            peligro: true
        }, function() {
            EliminarCargoFichaEditar(idcargo, cargo);
        });
    });

    function EliminarCargoFichaEditar(id, cargo) {
        $.get("ws/web/eliminarcargoxfichaestudiante/" + id, function(result) {
            if (result.result) {
                getCargosXfichaDeEstudianteEdit(result.records);
                $.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        }).fail(function(respuesta) {
            avisarSinRespuesta(respuesta, "vuelve a abrir los cargos y revisa si se eliminó \"" + cargo + "\".");
        });
    }
    /* Fin edicion cargos */
    /* pagos... */
    $('#listado-inscripciones-table').on('click', '.btn-cobrar', function() {
        var id = $(this).data("idestudiante")
        ConsultarCargosXFichaDeEstudiante(id);
    });

    function ConsultarCargosXFichaDeEstudiante(id) {
        $('#botonircontenido-anularrecibos').val("");
        $.getJSON("ws/web/cargosficha/" + id, function(result) {
            if (result.result) {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $('#botonircontenido-anularrecibos').val(id);
                AgregarContenidoASessionStorage("#content-pago", JSON.stringify(id));
                AgregarInformacionAlumnoParaPagos(result.records)
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
    }

    function AgregarInformacionAlumnoParaPagos(datos) {
        var estudiantepago = "#estudiante-pago-";
        $(estudiantepago + 'imagen').attr("src", "");
        $(estudiantepago + 'imagen').attr("link", "");
        $(estudiantepago + 'estudiante-codigo').text("");
        $(estudiantepago + 'nombre-completo').text("");
        $(estudiantepago + 'grado').text("");
        listacargosenprocesodepago = [];
        listacargos = [];
        $('#tabla-cargos-pago tbody').html("");
        $('#cargos-alumno-pago').html("");
        $('#cobros-varios').html("");
        MostrarFooterTablaSiHayCargos();
        var resultado = datos;
        idregistropago = resultado.idficha;
        $(estudiantepago + 'imagen').attr("src", resultado.photo);
        $(estudiantepago + 'link').attr("href", resultado.photo);
        $(estudiantepago + 'estudiante-codigo').text(resultado.identification);
        $(estudiantepago + 'nombre-completo').text(resultado.name);
        $(estudiantepago + 'grado').text(resultado.grade);
        var cargos = datos;
        var listacargos = '';
        if (!$.isEmptyObject(cargos.inscripcion)) {
            listacargos += '<div class="panel-group">';
            listacargos += '<div class="panel panel-info">';
            listacargos += '<div class="panel-heading">';
            listacargos += '<h4 class="panel-title text-center">';
            listacargos += '<a data-toggle="collapse" href="#cargos-inscripcion-list">Inscripción</a>';
            listacargos += '</h4>';
            listacargos += '</div>';
            listacargos += '<div id="cargos-inscripcion-list" class="panel-collapse collapse in">';
            listacargos += '<ul class="list-group">';
            listacargos += AgregarCargoALista(cargos.inscripcion.cargo_id + "I", cargos.inscripcion, true, true);
            listacargos += '</ul>';
            listacargos += '</div>';
            listacargos += '</div>';
            listacargos += '</div>';
        }
        if (cargos.mensualidades.length > 0) {
            listacargos += '<div class="panel-group">';
            listacargos += '<div class="panel panel-info">';
            listacargos += '<div class="panel-heading">';
            listacargos += '<h4 class="panel-title text-center">';
            listacargos += '<a data-toggle="collapse" href="#cargos-mensualidades-list">Mensualidades</a>';
            listacargos += '</h4>';
            listacargos += '</div>';
            listacargos += '<div id="cargos-mensualidades-list" class="panel-collapse collapse in">';
            listacargos += '<ul class="list-group">';
            $.each(cargos.mensualidades, function(indice, valor) {
                listacargos += AgregarCargoALista(indice + valor.ficha_inscripcion_cargo_id + "M", valor, true, false);
            });
            listacargos += '</ul>';
            listacargos += '</div>';
            listacargos += '</div>';
            listacargos += '</div>';
        }
        if (cargos.otros.length > 0) {
            listacargos += '<div class="panel-group">';
            listacargos += '<div class="panel panel-info">';
            listacargos += '<div class="panel-heading">';
            listacargos += '<h4 class="panel-title text-center">';
            listacargos += '<a data-toggle="collapse" href="#cargos-otroscargos">Otros Cargos</a>';
            listacargos += '</h4>';
            listacargos += '</div>';
            listacargos += '<div id="cargos-otroscargos" class="panel-collapse collapse">';
            listacargos += '<ul class="list-group">';
            $.each(cargos.otros, function(indice, valor) {
                var id = valor.ficha_inscripcion_cargo_id != undefined ? valor.ficha_inscripcion_cargo_id : valor.cargo_id;
                listacargos += AgregarCargoALista(indice + id + "O", valor, false, false);
            });
            listacargos += '</ul>';
            listacargos += '</div>';
            listacargos += '</div>';
            listacargos += '</div>';
        }
        $('#cargos-alumno-pago').html(listacargos)
        if (cargos.varios.length > 0) {
            listacargosvarios = '<div class="panel-group">';
            listacargosvarios += '<div class="panel panel-info">';
            listacargosvarios += '<div class="panel-heading">';
            listacargosvarios += '<h4 class="panel-title text-center">';
            listacargosvarios += '<a data-toggle="collapse" href="#cargos-cargosvarios">Gastos Varios</a>';
            listacargosvarios += '</h4>';
            listacargosvarios += '</div>';
            listacargosvarios += '<div id="cargos-cargosvarios" class="panel-collapse collapse in">';
            listacargosvarios += '<ul class="list-group">';
            $.each(cargos.varios, function(indice, valor) {
                var id = valor.ficha_inscripcion_cargo_id != undefined ? valor.ficha_inscripcion_cargo_id : valor.cargo_id;
                listacargosvarios += AgregarCargosVariosALista(indice + id + "V", valor);
            });
            listacargosvarios += '</ul>';
            listacargosvarios += '</div>';
            listacargosvarios += '</div>';
            listacargosvarios += '</div>';
            $('#cobros-varios').html(listacargosvarios);
        }
        DejarEnDisabledBotonesDeEliminarYCheckboxDeTablaMensualidades('.checkseleccionarcargosmeses', true)
        //AgregarContenidoASessionStorage("#content-pago",JSON.stringify(datos));   
    }

    function AgregarCargoALista(indice, valor, esmes, esinscripcion) {
        return '<a href="javascript:void(0);" class="list-group-item"><span class="badge label label-warning" title="Monto por atrasos Q.'+ valor.monto_mora_aplicada + ', cobro de mora: ' + valor.frecuencia_aplicada + '. ' +valor.total_frecuencia_atrasada +' atrasado.">'+ ((valor.cobrar_mora && valor.vencio) ? 'Q.'+valor.total_mora_atrasada  : '') + '</span><span class="badge label ' + (valor.vencio ? "label-danger" : "label-success") + '" title="Fecha limite de pago">' + valor.fecha_limite_pago + '</span>' + '<span class="badge label label-info">Q.' + valor.monto + '</span>' + 
            //(esinscripcion ? '<span class="badge label label-info"><input type="checkbox" class="checkesinscripcionporabono" value='+indice+' title="Es un abono ?"></span>' : '')+
            (esinscripcion ? '<span class="badge badge-info"><select class="form-control form-control-sm checkesinscripcionporabono" data-indice=' + indice + '><option value="1">Normal</option><option value="2">Editada</option><option value="3">Abono</option></select></span>' : '') + '<label class="css-input css-checkbox css-checkbox-info">' + '<input  type="checkbox" class="checkseleccionarcargo ' + (esmes == true ? "checkseleccionarcargosmeses" : "") + '" ' + (esmes == true ? "disabled" : "") + '  ' + (esmes == true ? "data-esmes" : "") + ' ' + (esinscripcion == true ? "data-tipodeinscripcion='1'" : "") + '  value=' + indice + ' data-indice_c=' + indice + '  data-informacioncargo=\'' + (JSON.stringify(valor).replace(/\\'/g, "'")) + '\'  id="checkboxcargo' + indice + '" ><span></span>' + valor.descripcion + '</label>' + '</a>';
    }

    function AgregarCargosVariosALista(indice, valor) {
        return '<a href="javascript:void(0);" class="list-group-item"><span class="badge label label-warning" title="Monto por atrasos Q.'+ valor.monto_mora_aplicada + ', cobro de mora: ' + valor.frecuencia_aplicada + '. ' +valor.total_frecuencia_atrasada +' atrasado.">'+ ( (valor.cobrar_mora && valor.vencio) ? 'Q.'+valor.total_mora_atrasada  : '') + '</span><span class="badge label ' + (valor.vencio ? "label-danger" : "label-success") + '" title="Fecha limite de pago">' + valor.fecha_limite_pago + '</span>' + '<span class="badge label label-info">Q.' + valor.monto + '</span>' + '<span class="botonagregarcargosvarios" data-tipo="varios" data-indice_c=' + indice + ' data-informacioncargo=\'' + (JSON.stringify(valor).replace(/\\'/g, "'")) + '\'><button class="btn btn-xs btn-success"><i class="fa fa-plus"></i></button>  ' + valor.descripcion + '</span>' + '</a>';
    }
    $('#cargos-alumno-pago').on('change', '.checkesinscripcionporabono', function() {
        var tipo = $(this).val();
        var indice = $(this).data("indice");
        $('#checkboxcargo' + indice).removeData('tipodeinscripcion');
        $('#checkboxcargo' + indice).attr("data-tipodeinscripcion", tipo);
    })
    $('#cargos-alumno-pago').on('change', '.checkseleccionarcargo', function() {
        var indice = $(this).data("indice_c");
        if ($(this).is(":checked")) {
            AgregarCargoATabla($(this));
            DejarEnDisabledBotonesDeEliminarYCheckboxDeTablaMensualidades('.checkseleccionarcargosmeses', true)
        } else {
            EliminarCargosEnTabla(indice)
        }
    })
    $('#cobros-varios').on('click', '.botonagregarcargosvarios', function() {
        var datos = $(this).data("informacioncargo");
        AgregarCargoATabla($(this));
    })

    function AgregarCargoATabla(elemento) {
        var precioeditable = false;
        if ($('#tabla-cargos-pago tbody tr').length <= 7) {
            var datos = elemento.data("informacioncargo");
            var indice = elemento.data("indice_c");
            if (!validarSiExisteElCargoEnLaTabla(indice)) {
                var tipodeinscripcion = elemento.data("tipodeinscripcion");
                var addtr = "<tr id='filaCargoTabla" + indice + "' data-idcargo=" + indice + " class='cargosdetabla'>";
                addtr += "<td style='width: 20%;'>" + datos.descripcion + "</td>";
                addtr += "<td style='width: 15%;' id='cantidadcargo" + indice + "'>";
                if (elemento.data("tipo") && elemento.data("tipo") == "varios") {
                    addtr += "<div class='form-group  has-success' style='margin-top:-20px;'>";
                    addtr += "<div class='form-material'>";
                    addtr += "<input type='text' onclick='select()' class='form-control inputcargovariocantidad' value='1' data-idcargo=" + indice + ">";
                    addtr += "</div>";
                    addtr += "</div>";
                } else addtr += 1;
                addtr += "</td>";
                addtr += "<td style='width: 15%;' id='montocargo" + indice + "'>";
                if (tipodeinscripcion != undefined && (tipodeinscripcion == 2 || tipodeinscripcion == 3)) {
                    addtr += "<div class='form-group  has-success' style='margin-top:-20px;'>";
                    addtr += "<div class='form-material'>";
                    addtr += "<input type='text' onclick='select()' class='form-control inputcargoprecio'  value=" + datos.monto + " data-idcargo=" + indice + ">";
                    addtr += "</div>";
                    addtr += "</div>";
                } else addtr += "Q." + datos.monto;
                addtr += "</td>";
                //addtr += "<td id='montocargo"+indice+"'>Q."+datos.monto+"</td>";
                addtr += "<td style='width: 20%;' class='Subtotal' id='subtotalcargo" + indice + "'>";
                addtr += " Q." + (1 * parseFloat(datos.monto));
                addtr += "</td>";
                addtr += "<td style='width: 25%;' class='Mora' id='moracargo" + indice + "'>";
                if(datos.cobrar_mora && datos.vencio && (datos.total_mora_atrasada > 0)){
                    addtr += "<div class='form-group' style='margin-top:-15px;'>";
                        addtr += "<div class='input-group input-group-sm form-material form-material-success'>";
                            addtr += "<span class='input-group-addon' id='total_mora_atrasada'>Q.</span>"
                            addtr += "<input type='text'  onclick='select()' class='form-control input-monto-mora' aria-describedby='total_mora_atrasada'  value=" + datos.total_mora_atrasada + " data-idcargo=" + indice + " title='Mora por pago atrasado'>";
                        addtr += "</div>"
                    addtr += "</div>"
                }
                addtr += "</td>";
                addtr += "<td style='width: 5%;'><a class='btn btn-xs btn-danger btn-eliminarfilatabla' data-idcargo=" + indice + " id='botoneliminarfilaentabla" + indice + "'><i class='fa fa-trash'></i></a></td>";
                addtr += "</tr>";
                $('#tabla-cargos-pago tbody').append(addtr);
                CalcularTotalCargos();
                CalcularTotalMora();
                //precioeditable  =  elemento.data("esprecioeditable") ? true :false;   
                //esabono = elemento.data("esabono") ? true : false;
                tipodeinscripcion = listacargosenprocesodepago.push({
                    id: indice,
                    cargo_id: datos.cargo_id,
                    ficha_inscripcion_cargo_id: datos.ficha_inscripcion_cargo_id,
                    nombre: datos.descripcion,
                    cantidad: 1,
                    tipo_pago_inscripcion: tipodeinscripcion,
                    monto: datos.monto,
                    mora_aplicada: datos.cobrar_mora && datos.vencio,
                    monto_mora: datos.total_mora_atrasada,
                    fecha_limite_pago: datos.fecha_limite_pago,
                    frecuencia_aplicada: frecuencyLatePayments.indexOf(datos.frecuencia_aplicada.toUpperCase())+1,
                    monto_mora_aplicada: datos.monto_mora_aplicada,
                    total_mora_atrasada: datos.total_mora_atrasada
                });
                MostrarFooterTablaSiHayCargos();
            }
        } else {
            elemento.attr("checked", false)
            $.notify({
                icon: "fa fa-times",
                message: "Ya alcanzo el limite(8) de pagos en el recibo. Realize el recibo , luego genere otro ."
            }, {
                type: "info",
                z_index: 10000,
                delay: 5000
            });
        }
    }
    $('#tabla-cargos-pago tbody').on('change', '.inputcargovariocantidad', CalcularSubtotalConCantidad);

    function CalcularSubtotalConCantidad() {
        var valorinput = $(this).val();
        var indicecargo = $(this).data("idcargo");
        var montocargo = parseFloat($('#montocargo' + indicecargo).text().replace("Q.", ""));
        if (!Number(valorinput) || valorinput <= 0 || valorinput == "") {
            valorinput = 1;
            $(this).val("1");
        }
        var subtotal = (parseFloat(valorinput) * montocargo);
        $('#subtotalcargo' + indicecargo).text("Q." + subtotal);
        //cambia el valor de cantidad en arreglo de cargos..
        $.each(listacargosenprocesodepago, function(index, valor) {
            if (valor.id == indicecargo) {
                var json = {
                    id: valor.id,
                    cargo_id: valor.cargo_id,
                    ficha_inscripcion_cargo_id: valor.ficha_inscripcion_cargo_id,
                    nombre: valor.nombre,
                    cantidad: valorinput,
                    tipo_pago_inscripcion: valor.tipo_pago_inscripcion,
                    monto: valor.monto,
                    mora_aplicada: valor.mora_aplicada,
                    monto_mora: valor.monto_mora,
                    fecha_limite_pago: valor.fecha_limite_pago,
                    frecuencia_aplicada: valor.frecuencia_aplicada,
                    monto_mora_aplicada: valor.monto_mora_aplicada,
                    total_mora_atrasada: valor.total_mora_atrasada
                };
                listacargosenprocesodepago[index] = json;
                return false;
            }
        });
        CalcularTotalCargos();
    }
    $('#tabla-cargos-pago tbody').on('change', '.inputcargoprecio', CalcularSubtotalConMonto);

    function CalcularSubtotalConMonto() {
        var valorinput = originalmonto = $(this).val();
        var indicecargo = $(this).data("idcargo");
        var cantidadcargo = parseFloat($('#cantidadcargo' + indicecargo).text());
        if (!Number(valorinput) || valorinput <= 0 || valorinput == "") {
            valorinput = 0;
            $(this).val(0);
        }
        var subtotal = (parseFloat(valorinput) * cantidadcargo);
        $('#subtotalcargo' + indicecargo).text("Q." + subtotal);
        //cambia el valor de cantidad en arreglo de cargos..
        $.each(listacargosenprocesodepago, function(index, valor) {
            if (valor.id == indicecargo) {
                var json = {
                    id: valor.id,
                    cargo_id: valor.cargo_id,
                    ficha_inscripcion_cargo_id: valor.ficha_inscripcion_cargo_id,
                    nombre: valor.nombre,
                    cantidad: valor.cantidad,
                    tipo_pago_inscripcion: valor.tipo_pago_inscripcion,
                    monto: valorinput,
                    mora_aplicada: valor.mora_aplicada,
                    monto_mora: valor.monto_mora,
                    fecha_limite_pago: valor.fecha_limite_pago,
                    frecuencia_aplicada: valor.frecuencia_aplicada,
                    monto_mora_aplicada: valor.monto_mora_aplicada,
                    total_mora_atrasada: valor.total_mora_atrasada
                };
                listacargosenprocesodepago[index] = json;
                return false;
            }
        });
        CalcularTotalCargos();
    }

    function validarSiExisteElCargoEnLaTabla(indice) {
        var resultado = false;
        if ($('#tabla-cargos-pago tbody tr').length > 0) {
            $.each($('#tabla-cargos-pago tbody tr'), function(index, valor) {
                if ($(this).data("idcargo") == indice) {
                    resultado = true;
                    return false;
                }
            });
        } else {
            resultado = false;
        }
        return resultado;
    }
    $('#tabla-cargos-pago').on('click', '.btn-eliminarfilatabla', function() {
        var idregistro = $(this).data('idcargo');
        EliminarCargosEnTabla(idregistro);
    });

    function EliminarCargosEnTabla(idregistro) {
        if ($('#filaCargoTabla' + idregistro).remove()) {
            $('#checkboxcargo' + idregistro).attr("checked", false);
            var nuevalista = '';
            nuevalista = listacargosenprocesodepago.filter(function(valores) {
                return valores.id != idregistro;
            });
            listacargosenprocesodepago = nuevalista;
            CalcularTotalCargos();
            CalcularTotalMora();
            DejarEnDisabledBotonesDeEliminarYCheckboxDeTablaMensualidades('.checkseleccionarcargosmeses', true)
        }
        MostrarFooterTablaSiHayCargos();
    }

    function CalcularTotalCargos() {
        var sumasubtotal = 0;
        var subtotalval = 0;
        if ($('.Subtotal').text().replace('Q', '') == "" || $('.Subtotal').text().replace('Q', '') <= 0) {
            $('#TotalpagoCargos').text("");
        }
        $('.Subtotal').each(function() {
            sumasubtotal = $(this).text().replace('Q.', '');
            subtotalval +=  parseFloat(sumasubtotal);
            $('#TotalpagoCargos').text("Q." + subtotalval);
        });
    }

    function CalcularTotalMora(){
        $('#TotalPagoMora').text("");
        var monto = totalMora = 0; 

        $("#tabla-cargos-pago tbody .input-monto-mora").each(function(){
            monto = $(this).val();
            totalMora += parseFloat(monto);
        });

        $('#TotalPagoMora').text("Q." + totalMora);
        console.log(listacargosenprocesodepago);
    }

    $('#tabla-cargos-pago tbody').on('change', '.input-monto-mora', changeValueMora);

    function changeValueMora(){
        var mount = $(this).val();
        var idCargo = $(this).data("idcargo");
        
        if (!Number(mount) || mount <= 0 || mount == "") {
            mount = 0;
            $(this).val(0);
        }
        
        //cambia el valor de cantidad en arreglo de cargos..
        $.each(listacargosenprocesodepago, function(index, valor) {
            if (valor.id == idCargo) {
                var json = {
                    id: valor.id,
                    cargo_id: valor.cargo_id,
                    ficha_inscripcion_cargo_id: valor.ficha_inscripcion_cargo_id,
                    nombre: valor.nombre,
                    cantidad: valor.cantidad,
                    tipo_pago_inscripcion: valor.tipo_pago_inscripcion,
                    monto: valor.monto,
                    mora_aplicada: valor.mora_aplicada,
                    monto_mora: parseFloat(mount),
                    fecha_limite_pago: valor.fecha_limite_pago,
                    frecuencia_aplicada: valor.frecuencia_aplicada,
                    monto_mora_aplicada: valor.monto_mora_aplicada,
                    total_mora_atrasada: valor.total_mora_atrasada
                };
                listacargosenprocesodepago[index] = json;
                return false;
            }
        });
        CalcularTotalMora();
    }

    function MostrarFooterTablaSiHayCargos() {
        if ($('#tabla-cargos-pago tbody tr').length > 0) {
            $('#tabla-cargos-pago tfoot').show();
        } else {
            $('#tabla-cargos-pago tfoot').hide();
        }
    }
    /**Botones de accion de la tabla cargos pago **/
    $('#Boton-limpiar-tabla').on('click', function() {
        $('#tabla-cargos-pago tbody .cargosdetabla').each(function() {
            EliminarCargosEnTabla($(this).data('idcargo'));
        });
    });
    $('#Boton-pago-cargos-tabla').on('click', function() {
        var totalpago = ( parseFloat($('#TotalpagoCargos').text().replace('Q.', '')) + parseFloat($('#TotalPagoMora').text().replace('Q.', '')) ); // $('#TotalpagoCargos').text() ;
        $('#mostrar-total-pagos').text("");
        $('#mostrar-total-pagos').text(totalpago);
        $('#modal-crear-pago').modal("show");
        $('#modal-crear-pago #efectivo-pago').focus();
    })
    $('#Boton-cancelar-tabla').on('click', function() {
        preguntar({
            titulo: "Salir del cobro",
            texto: "¿Salir sin cobrarle a " + $('#estudiante-pago-nombre-completo').text() + "?\nSe pierden los cargos que elegiste. No se ha cobrado nada.",
            boton: "Salir sin cobrar",
            peligro: true
        }, TablaIndexListado);
    })
    //Modal-mostrar-total-pagos
    $('#btn-guardar-pago').on('click', function(e) {
        e.preventDefault();
        if (!pagoenproceso) {
            var efectivotransaccion = $('#efectivo-pago').val();
            var id_documento = $("input[name='id_documento']:checked").val();
            if (efectivotransaccion <= 0 || !Number(efectivotransaccion)) {
                $.notify({
                    icon: "fa fa-times",
                    message: "Error: Usted ingreso letras o valores menores que cero"
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            } else {
                if (efectivotransaccion >= ( parseFloat($('#TotalpagoCargos').text().replace('Q.', '')) + parseFloat($('#TotalPagoMora').text().replace('Q.', '')) )  ) {
                    $('#modal-crear-pago').modal("hide");
                    pagoenproceso = true;
                    $('#Boton-pago-cargos-tabla').button('loading');
                    genericAjax("POST", "ws/web/crearcobro", {
                        id_ficha: idregistropago,
                        vuelto: efectivotransaccion,
                        recibo_lineas: JSON.stringify(listacargosenprocesodepago),
                        id_documento: id_documento
                    }, function(result) {
                        if (result.result) {
                            MostrarBoletaPago(result.records);
                            $.notify({
                                icon: "fa fa-check",
                                message: result.message
                            }, {
                                type: "success",
                                z_index: 10000,
                                delay: 5000
                            });
                            $('#efectivo-pago').val("");
                            $("[name=id_documento]").val(["1"]);
                            pagoenproceso = false;
                            $('#Boton-pago-cargos-tabla').button('reset')
                        } else {
                            pagoenproceso = false;
                            $('#Boton-pago-cargos-tabla').button('reset')
                            $.notify({
                                icon: "fa fa-times",
                                message: result.message
                            }, {
                                type: "danger",
                                z_index: 10000,
                                delay: 5000
                            });
                        }
                    });
                } else {
                    $.notify({
                        icon: "fa fa-times",
                        message: "El efectivo debe ser mayor o igual al del total de pago."
                    }, {
                        type: "info",
                        z_index: 10000,
                        delay: 5000
                    });
                }
            }
        } else {
            $.notify({
                icon: "fa fa-times",
                message: "Hay un pago en proceso, por favor espere, se le informara cuando haya terminado"
            }, {
                type: "info",
                z_index: 10000,
                delay: 5000
            });
        }
    });
    /** fin botones accion**/
    function MostrarBoletaPago(datos) {
        console.log(datos);
        PintarDatosEstablecimiento('#content-boletapago', datos.parametros);
        $('#content-boletapago #estudiante-nombre').text("");
        $('#content-boletapago #estudiante-direccion').text("");
        $('#content-boletapago #estudiante-telefono').html("");
        $('#content-boletapago #estudiante-carnet').text("");
        $('#content-boletapago #estudiante-grado').text("");
        $('#content-boletapago #recibo-numero').html("");
        $('#content-boletapago #tabla-cargos-boletapago tbody').html("");
        $('#content-boletapago #usuario-nombre-cajero').text("");
        $('#content-boletapago #recibo-fecha').text("");

        $('#content-boletapago #fel-uuid').text("");
        $('#content-boletapago #fel-serie').text("");
        $('#content-boletapago #fel-numero').text("");
        $('#content-boletapago #fel-link').text("");
        $('#content-boletapago #fel-certificador').text("");
        $('#content-boletapago #fel-certificador-nit').text("");

        $('#content-boletapago #recibo-numero').html("#"+datos.no_recibo);
        $('#content-boletapago #estudiante-nombre').text(datos.estudiante);
        $('#content-boletapago #estudiante-direccion').text(datos.direccion);
        $('#content-boletapago #estudiante-telefono').html(showPhones(datos.telefonos));
        $('#content-boletapago #estudiante-carnet').text(datos.carnet);
        $('#content-boletapago #estudiante-grado').text(datos.grado);
        $('#content-boletapago #usuario-nombre-cajero').text(datos.atendido_por);
        $('#content-boletapago #recibo-fecha').text(datos.fecha_hora);

        if(datos.emisor_fel && datos.certificate){
            $('#fel-certificacion').show();
        }
        $('#content-boletapago #fel-uuid').text(datos.uuid);
        $('#content-boletapago #fel-serie').text(datos.serie);
        $('#content-boletapago #fel-numero').text(datos.numero);
        var felLink = '<a href="'+datos.link_fel+'" target="_blank">'+datos.link_fel+'</a>';
        $('#content-boletapago #fel-link').html(felLink);

        $('#content-boletapago #fel-certificador').text(datos.certificador);
        $('#content-boletapago #fel-certificador-nit').text(datos.nit_certificador);

        var detcargo = '';
        var totalcargo = datos.detalle.cargos.length;
        detcargo += '<table id="tabla-cargos-boletapago">';
        detcargo += '<thead>';
        detcargo += '<tr>';
        detcargo += '<th class="text-left" style="width: 5%;">#</th>';
        detcargo += '<th class="text-left" style="width: 50%;">Descripción</th>';
        detcargo += '<th class="text-center" style="width: 10%;">Valor</th>';
        detcargo += '<th class="text-center" style="width: 5%;">Cantidad</th>';
        detcargo += '<th class="text-center" style="width: 10%;">Mora</th>';
        detcargo += '<th class="text-right" style="width: 20%;">Subtotal</th>';
        detcargo += '</tr>';
        detcargo += '</thead>';
        detcargo += '<tbody>';
        $.each(datos.detalle.cargos, function(index, valor) {
            detcargo += '<tr>';
            detcargo += '<td class="text-left">' + (++index) + '</td>';
            detcargo += '<td class="text-left">' + (valor.descripcion) + '</td>';
            detcargo += '<td class="text-center">(&nbsp;&nbsp;'+  (valor.monto) + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;*</td>';
            detcargo += '<td class="text-center">' + valor.cantidad +'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</td>';
            detcargo += '<td class="text-center">+&nbsp;&nbsp;' + (valor.monto_mora) + '</td>';
            detcargo += '<td class="text-right">' + valor.subtotal + '</td>';
            detcargo += '</tr>';
        });
        detcargo += '<tr>';
        detcargo += '<td colspan="5" class="font-w600 text-right" style="border-top:1px solid black;">Total: </td>';
        detcargo += '<td class="text-right" style="border-top:1px solid black;">' + datos.sumatoriasubtotal + '</td>';
        detcargo += '</tr>';
        detcargo += '<tr>';
        detcargo += '<td colspan="5" class="font-w600 text-right">Efectivo: </td>';
        detcargo += '<td class="text-right">' + (datos.vuelto) + '</td>';
        detcargo += '</tr>';
        detcargo += '<tr>';
        detcargo += '<td colspan="5" class="font-w600 text-right">Vuelto: </td>';
        detcargo += '<td class="text-right">' + datos.total + '</td>';
        detcargo += '</tr>';
        detcargo += '</tbody>';
        detcargo += '</table>';
        /**/
        $('#content-boletapago #ContenidoTablasDePago').html(detcargo);
        var contentFrases = '';
        if(datos.emisor_fel && datos.certificate){
            $.each(datos.frases, function(index, frase) {
                contentFrases += '<li><p class="text-center" style="font-size:70%;">'+frase.frase+'</p></li>';
            });
        } else {
            contentFrases += '<li><p class="text-center" style="font-size:70%;">NOTA: Después de extenderse este recibo no se acepta ninguna devolución Exento de IVA Art. 8, Decreto No. 27-92 del Congreso de la República.</p></li>';
        }

        
        $('#content-boletapago #list-frases').html(contentFrases);

        AgregarContenidoASessionStorage("#content-boletapago", JSON.stringify(datos));
    }
    $('#Boton-terminar-pago').on('click', TerminarProcesoPago);

    function TerminarProcesoPago() {
        listacargosenprocesodepago = [];
        idregistropago = 0;
        cantidadcargosentabla = 0;
        idfichaeditarfichaestudiante = 0;
        sessionStorage.removeItem("efectivotransaccion");
        TablaIndexListado();
    }
    
    function DejarEnDisabledBotonesDeEliminarYCheckboxDeTablaMensualidades(selectorclasecheckbox, tieneotrasfuncionalidades) {
        var totalselects = $(selectorclasecheckbox + ':checked').length; //$('.meseslista'+resultado.id+':checked').length;
        var totalseleccionados = 0;
        var totalnoseleccionados = 0;
        $.each($(selectorclasecheckbox), function(index, value) {
            if ($(this).is(':checked')) {
                totalseleccionados = totalseleccionados + 1;
                if (totalseleccionados == totalselects) {
                    $(this).attr('disabled', false);
                    if (tieneotrasfuncionalidades) {
                        $('#botoneliminarfilaentabla' + $(this).val()).removeClass("disabled");
                    }
                } else {
                    $(this).attr('disabled', true);
                    if (tieneotrasfuncionalidades) {
                        $('#botoneliminarfilaentabla' + $(this).val()).addClass("disabled");
                    }
                }
            } else {
                totalnoseleccionados += 1;
                if (totalnoseleccionados == 1) {
                    $(this).attr('disabled', false);
                } else {
                    $(this).attr('disabled', true);
                }
            }
        });
    }
    /** Anular Recibos  **/
    $('#botonircontenido-anularrecibos').on('click', function() {
        var id = $(this).val();
        ConsultarRecibosXFicha(id);
        //AgregarContenidoASessionStorage('#content-anularrecibosestudiante',JSON.stringify({datos : "_"}));
    })

    function ConsultarRecibosXFicha(id) {
        $.getJSON("ws/web/consultarrecibosxfichaestudiante/" + id, function(result) {
            if (result.result) {
                $('#boton-retornar-a-pagos-estudiante').val(id);
                AgregarContenidoASessionStorage('#content-anularrecibosestudiante', JSON.stringify(id));
                AgregarRecibosALista(result.records);
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
    }

    function AgregarRecibosALista(datos) {
        $('#datos-recibo-anular').hide()
        $('#RecibosDelEstudiante').html("");
        $('#boton-anularrecibo').html("");
        $('#numero-recibo-anular').text("");
        $('#Nombre-estudiante-anular').text("");
        $.each(datos, function(index, valor) {
            var appendrecibos = '<a href="javascript:void(0);" class="list-group-item busquedarecibosficha" data-idrecibo=' + valor.id + ' data-busqueda=' + valor.no_recibo + '># ' + valor.no_recibo + '</a>';
            $('#RecibosDelEstudiante').append(appendrecibos)
        })
    }
    $('#RecibosDelEstudiante').on('click', '.busquedarecibosficha', function() {
        var id = $(this).data("idrecibo");
        ConsultarRecibo(id);
    });

    function ConsultarRecibo(id) {
        $('#datos-recibo-anular').hide()
        $('#boton-anularrecibo').html("");
        $('#numero-recibo-anular').text("");
        $('#Nombre-estudiante-anular').text("");
        $.getJSON("crud/recibos/" + id, function(result) {
            if (result.result) {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                AgregarDetallesReciboAnular(result.records)
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
    }

    function AgregarDetallesReciboAnular(datos) {
        $('#datos-recibo-anular').show()
        $('#numero-recibo-anular').text(datos.no_recibo);
        $('#Nombre-estudiante-anular').text(datos.estudiante);
        detcargo = '';
        detcargo += '<div class="col-sm-12">';
        detcargo += '<table  id="tabla-cargos-boletapago">';
        detcargo += '<thead>';
        detcargo += '<tr>';
        detcargo += '<th class="text-left" style="width: 5%;"></th>';
        detcargo += '<th class"text-left" style="width:50%;">Pago</th>';
        detcargo += '<th class="text-center" style="width: 20%;">Precio</th>';
        detcargo += '<th class="text-center" style="width: 20%;">Cantidad</th>';
        detcargo += '<th class="text-center" style="width: 20%;">Subtotal</th>';
        detcargo += '</tr>';
        detcargo += '</thead>';
        detcargo += '<tbody>';
        $.each(datos.detalles, function(index, valor) {
            detcargo += '<tr>';
            detcargo += '<td class="text-left">' + (++index) + '</td>';
            detcargo += '<td class="text-left">' + (valor.cargo) + '</td>';
            detcargo += '<td class="text-center">' + (valor.monto) + '</td>';
            detcargo += '<td class="text-center">' + valor.cantidad + '</td>';
            detcargo += '<td class="text-center">' + valor.subtotal + '</td>';
            detcargo += '</tr>';
        });
        detcargo += '<tr>';
        detcargo += '<td colspan="4" class="font-w600 text-right" style="border-top:1px solid black;">Total</td>';
        detcargo += '<td class="text-center" style="border-top:1px solid black;">' + datos.sumatoriasubtotal + '</td>';
        detcargo += '</tr>';
        detcargo += '<tr class="active">';
        detcargo += '<td colspan="4" class="font-w600 text-right">Efectivo</td>';
        detcargo += '<td class="text-center">' + (datos.vuelto) + '</td>';
        detcargo += '</tr>';
        detcargo += '<tr>';
        detcargo += '<td colspan="4" class="font-w600 text-right">Devolucion</td>';
        detcargo += '<td class="text-center">' + datos.total + '</td>';
        detcargo += '</tr>';
        detcargo += '</tbody>';
        detcargo += '</table>';
        detcargo += '</div>';
        detcargo += '<hr style="border:1px solid black">';
        $('#DetalleRecibosAnular').html(detcargo);
        if (datos.estado == 1) {
            var botonanularrecibo = "<button class='btn btn-danger col-xs-12' value=" + datos.idrecibo + " id='boton-confirar-anular-recibo' data-loading-text='Anulando recibo ...'><h3>Anular Recibo</h3></button>";
        } else {
            var botonanularrecibo = "<h1 class='text-center text-danger'>A N U L A D O</h1>";
        }
        $('#boton-anularrecibo').html(botonanularrecibo);
    }
    $('#boton-anularrecibo').on('click', '#boton-confirar-anular-recibo', function() {
        const id = $(this).val();
        const no = $('#numero-recibo-anular').text();
        preguntar({
            titulo: "Anular recibo",
            texto: "¿Anular el recibo No. " + no + " de " + $('#Nombre-estudiante-anular').text() + "?\nNo se puede deshacer.",
            boton: "Anular",
            peligro: true
        }, function() {
            AnularRecibo(id, no);
        });
    })

    function AnularRecibo(id, no) {
        if (!anulacionreciboenproceso) {
            anulacionreciboenproceso = true;
            $('#boton-confirar-anular-recibo').button("loading");
            $.post("ws/web/anularrecibo", { id: id, motivo: "Recibo anulado" }).done(function(result) {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: result.result ? "success" : "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }).fail(function(respuesta) {
                avisarSinRespuesta(respuesta, "revisa si el recibo No. " + no + " quedó anulado.");
            }).always(function() {
                $('#boton-confirar-anular-recibo').button("reset");
                anulacionreciboenproceso = false;
                ConsultarRecibo(id); // Muestra cómo quedó de verdad, también si falló
            });
        } else {
            $.notify({
                icon: "fa fa-times",
                message: "se esta anulando un recibo , por favor espere."
            }, {
                type: "info",
                z_index: 10000,
                delay: 5000
            });
        }
    }
    $('#textobusquedarecibosficha').on('keyup', function() {
        var filter = $(this).val().toString().toUpperCase();
        $.each($('#RecibosDelEstudiante .busquedarecibosficha'), function() {
            var coindicencia = $(this).data("busqueda").toString().toUpperCase().indexOf(filter);
            if (coindicencia > -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
    $('#boton-retornar-a-pagos-estudiante').on('click', function() {
        var id = $(this).val();
        ConsultarCargosXFichaDeEstudiante(id);
    })
    /*  Fin anular Recibos*/
    /* .. fin acciones de la pagina.*/
    function FormatearValoresnull(valornull) {
        if (valornull === null || valornull === "null") return 0;
        else return parseInt(valornull);
    }

    //print card from student

    $('#print-card-estudent').on('click', function() {
        html2canvas($('#card-student'), {
            onrendered: function(canvas) {
                var imagen = canvas.toDataURL()
                var ventana = window.open('', 'card-student');
                var img = ventana.document.createElement("img");
                img.setAttribute("src", imagen);
                ventana.document.body.appendChild(img);
                ventana.document.close();
                ventana.focus();
                setTimeout(function() {
                    ventana.window.print();
                }, 300);
            }
        });
    })
    
});