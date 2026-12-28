$(document).ready(function () {

    /* Variables setteadas. */
    listCursosToRecordGrado = [];
    idGradoSeleccionado = 0;
    idCicloSeleccionado = 0;
    inProcess = false;
    idCursoSeleccionado = 0;

    /* Call list ciclos activos. */
    $.getJSON("ws/web/ciclosactivos", function (result) {
        $('#ciclo_id').html("");
        if (result.result) {
            var optciclo = '';
            result.records.forEach(function (valor) {
                optciclo += '<option value=' + valor.id + '>' + valor.ciclo + '</option>';
            });
            $('#ciclo_id').html(optciclo).select2();
            idCicloSeleccionado = result.records[0].id;
            $('#ciclo_id').val(idCicloSeleccionado);
            fillSelectGradosActivos(idCicloSeleccionado);
        }
    });

    /* Change value list ciclos activos */
    $('#ciclo_id').on('change', function () {
        idCicloSeleccionado = $(this).val();
        fillSelectGradosActivos(idCicloSeleccionado);
    });

    /* Fill list grados activos by ciclo */
    function fillSelectGradosActivos(ciclo) {
        $.getJSON("ws/web/grados-activos/" + ciclo, function (result) {
            $('#lst-grados-activos').html("");
            if (result.result) {
                var grados = '';
                result.records.forEach(function (valor) {
                    grados += '<option value=' + valor.id + '>' + valor.name + '</option>';
                });
                $('#lst-grados-activos').html(grados).select2();
                idGradoSeleccionado = result.records[0].id;
                dataGradoSeleccionado(idGradoSeleccionado);
            } else {
                $('#content-grado').html("");
                $('#lst-grados-activos').html('<option>' + result.message + '</option>').select2();
            }
        });
    }

    /* Change value grados activos */
    $('#lst-grados-activos').on('change', function () {
        idGradoSeleccionado = $(this).val();
        dataGradoSeleccionado(idGradoSeleccionado);
    });

    /** Content Grados del ciclo */

    /* Show data grado select on content*/
    function dataGradoSeleccionado(idgrado) {
        $('#content-grado').html("");
        $.getJSON("ws/web/consultarpaginateciclosgradosxciclo/" + idgrado, function (result) {
            if (result.result) {
                var gradBlock = '';
                record = result.records
                gradBlock += '<div class="col-xs-12 col-lg-12 col-md-12" data-busqueda="' + record.grado + '">';
                gradBlock += '<div class="block block-themed block-rounded block-bordered">';
                gradBlock += '<div class="block-header bg-flat-light">';
                gradBlock += '<ul class="block-options">';
                gradBlock += '<li>';
                gradBlock += record.btn_assign_class;
                gradBlock += '</li>';
                gradBlock += '</ul>';
                gradBlock += '<h3 class="block-title">' + record.grado + '</h3>';
                gradBlock += '</div>';
                gradBlock += '<div class="block-content">';
                if (record.es_semestral) {
                    gradBlock += '<ul class="nav nav-tabs  nav-tabs-alt" data-toggle="tabs">';
                    gradBlock += '<li class="active">';
                    gradBlock += '<a href="#semestreI-cursos' + record.id + '">I Semestre</a>';
                    gradBlock += '</li>';
                    gradBlock += '<li class="">';
                    gradBlock += '<a href="#semestreII-cursos' + record.id + '">II Semestre</a>';
                    gradBlock += '</li>';
                    gradBlock += '</ul>';
                    gradBlock += '<div class="tab-content">';
                    gradBlock += '<div class="tab-pane active" id="semestreI-cursos' + record.id + '">';
                    gradBlock += '<div class="panel-group">';
                    gradBlock += '<div class="panel panel-info">';
                    gradBlock += '<div class="panel-heading">';
                    gradBlock += '<h4 class="panel-title text-center">';
                    gradBlock += 'Cursos';
                    gradBlock += '</h4>';
                    gradBlock += '</div>';
                    gradBlock += '<div>';
                    if (record.cursos.length > 5)
                        gradBlock += '<input type="text" class="form-control search-curso-from-grado-selected" placeholder="buscar curso" data-idgrado=' + record.id + ' onclick="select()"><br>';
                    gradBlock += '<ul class="list-group ' + (record.cursos.length > 5 ? "list-curso-grado" : "") + '">';
                    if (record.cursos.length > 0) {
                        $.each(record.cursos, function (indice, valor) {
                            if (valor.periodo == 1) {
                                gradBlock += '<a class="list-group-item search-index-curso-from-grado-selected' + record.id + '" data-busqueda="' + valor.curso.nombre + '">' + valor.boton + valor.curso.nombre + ' | ' + valor.teacher_name + '</a>';
                            }
                        });
                    }
                    else {
                        gradBlock += '<a class="list-group-item">No tiene ningun curso</a>';
                    }
                    gradBlock += '</ul>';
                    gradBlock += '</div>';
                    gradBlock += '</div>';
                    gradBlock += '</div>';
                    gradBlock += '</div>';
                    gradBlock += '<div class="tab-pane" id="semestreII-cursos' + record.id + '">';
                    gradBlock += '<div class="panel-group">';
                    gradBlock += '<div class="panel panel-info">';
                    gradBlock += '<div class="panel-heading">';
                    gradBlock += '<h4 class="panel-title text-center">';
                    gradBlock += 'Cursos';
                    gradBlock += '</h4>';
                    gradBlock += '</div>';
                    gradBlock += '<div>';
                    if (record.cursos.length > 5)
                        gradBlock += '<input type="text" class="form-control search-curso-from-grado-selected" placeholder="buscar curso" data-idgrado=' + record.id + ' onclick="select()"><br>';
                    gradBlock += '<ul class="list-group ' + (record.cursos.length > 5 ? "list-curso-grado" : "") + '">';
                    if (record.cursos.length > 0) {
                        $.each(record.cursos, function (indice, valor) {
                            if (valor.periodo == 2) {
                                gradBlock += '<a class="list-group-item search-index-curso-from-grado-selected' + record.id + '" data-busqueda="' + valor.curso.nombre + '">' + valor.boton + valor.curso.nombre + ' | ' + valor.teacher_name + '</a>';
                            }
                        });
                    }
                    else {
                        gradBlock += '<a class="list-group-item">No tiene ningun curso</a>';
                    }
                    gradBlock += '</ul>';
                    gradBlock += '</div>';
                    gradBlock += '</div>';
                    gradBlock += '</div>';
                    gradBlock += '</div>';
                    gradBlock += '</div>';
                } else {
                    gradBlock += '<div class="panel-group">';
                    gradBlock += '<div class="panel panel-info">';
                    gradBlock += '<div class="panel-heading">';
                    gradBlock += '<h4 class="panel-title text-center">';
                    gradBlock += 'Cursos';
                    gradBlock += '</h4>';
                    gradBlock += '</div>';
                    gradBlock += '<div>';
                    if (record.cursos.length > 5)
                        gradBlock += '<input type="text" class="form-control search-curso-from-grado-selected" placeholder="buscar curso" data-idgrado=' + record.id + ' onclick="select()"><br>';
                    gradBlock += '<ul class="list-group ' + (record.cursos.length > 5 ? "list-curso-grado" : "") + '">';
                    if (record.cursos.length > 0) {
                        $.each(record.cursos, function (indice, valor) {
                            gradBlock += '<a class="list-group-item search-index-curso-from-grado-selected' + record.id + '" data-busqueda="' + valor.curso.nombre + '">' + valor.boton + valor.curso.nombre + ' | ' + valor.teacher_name + '</a>';
                        });
                    }
                    else {
                        gradBlock += '<a class="list-group-item">No tiene ningun curso</a>';
                    }
                    gradBlock += '</ul>';
                    gradBlock += '</div>';
                    gradBlock += '</div>';
                    gradBlock += '</div>';
                }
                gradBlock += '</div>';
                gradBlock += '</div>';
                gradBlock += '</div>';

                $('#content-grado').html(gradBlock);
                $('[data-toggle="tabs"] a, .js-tabs a').click(function (e) {
                    e.preventDefault();
                    console.log("clickeado")
                    $(this).tab('show');
                });
            } else {
                $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
            }
        })
    }

    /** Search curso by name from grado selected */
    $('#content-grado').on('keyup', '.search-curso-from-grado-selected', function () {
        var idgrado = $(this).data("idgrado");
        var filter = $(this).val().toUpperCase();
        $.each($('#content-grado a.search-index-curso-from-grado-selected' + idgrado + ''), function () {
            var coindicencia = $(this).data("busqueda").toUpperCase().indexOf(filter);
            if (coindicencia > -1) {
                $(this).show();
            }
            else {
                $(this).hide();
            }
        });

    });

    /** Btn assignees docente to curso */
    $('#content-grado').on('click', '.btn-assign-docente-curso', function () {
        var nombrecurso = $(this).data("curso");
        idCursoSeleccionado = $(this).val();

        $('#modal-assign-docente-curso #nombre').text(nombrecurso);
        $('#modal-assign-docente-curso #user_id').html("");

        $.getJSON("ws/web/usuariosporrol/3", function (result) {
            if (result.result) {
                var opt = '<option>Seleccione un docente</option>';
                $.each(result.records, function (index, value) {
                    opt += '<option value=' + value.id + '>' + value.first_name + ' ' + value.last_name + '</option>';
                })
                $('#modal-assign-docente-curso #user_id').html(opt).select2();
            }
        })
        $('#modal-assign-docente-curso').modal("show");
    });

    /** Btn save docente to curso */
    $('#modal-assign-docente-curso #btn-add').on('click', function (e) {
        e.preventDefault();
        genericAjax("POST", "ws/web/asignardocenteacuso/" + idCursoSeleccionado, $('#form-assign-docente-curso').serialize(), function (result) {
            if (result.result) {
                $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                $("#modal-assign-docente-curso").modal("hide");
                idCursoSeleccionado = 0;
                dataGradoSeleccionado(idGradoSeleccionado);
            }
            else {
                $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
            }
        });

    });

    /** Btn updating docente from curso selected */
    $('#content-grado').on('click', '.btn-edit-docente-curso', function () {
        var nombrecurso = $(this).data("curso");
        idCursoSeleccionado = $(this).val();
        $('#modal-edit-docente-curso #nombre').text(nombrecurso);
        $('#modal-edit-docente-curso #docente_id').html("").val("");

        $.getJSON("ws/web/usuariosporrol/3", function (result) {
            if (result.result) {
                var opt = '<option>Seleccione un docente</option>';
                $.each(result.records, function (index, value) {
                    opt += '<option value=' + value.id + '>' + value.first_name + ' ' + value.last_name + '</option>';
                })
                $('#modal-edit-docente-curso #docente_id').html(opt).select2();
            }
        }, setTimeout(function () {
            $.getJSON("crud/docentecursos/" + idCursoSeleccionado, function (result) {
                if (result.result) {
                    $('#modal-edit-docente-curso #docente_id').val(result.records.user_id).trigger("change");

                    $('#modal-edit-docente-curso').modal("show");
                }
            })

        }, 400));

    });

    /** Btn update docente from curso */
    $('#modal-edit-docente-curso #btn-edit').on('click', function (e) {
        e.preventDefault();
        genericAjax("POST", "ws/web/asignardocenteacuso/" + idCursoSeleccionado, $('#form-edit-docente-curso').serialize(), function (result) {
            if (result.result) {
                $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                $("#modal-edit-docente-curso").modal("hide");
                idCursoSeleccionado = 0;
                dataGradoSeleccionado(idGradoSeleccionado);
            }
            else {
                $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
            }
        });

    });


    /* When clic on btn assign couses hide content grado and show window assign
   curso to grado */
    $('#content-grado').on('click', '.btn-assign-courses', function () {
        idGradoSeleccionado = $(this).data('idgrado');
        cursosDisponiblesAndAssigneesByGrado(idGradoSeleccionado);
    });


    /* Asignaciones cursos a grados */

    /** Function get all cursos disponibles and cursos assignees from grado */
    function cursosDisponiblesAndAssigneesByGrado(idGrado) {
        $.getJSON("ws/web/consultararreglocursosparaasignacioncursosagradosxgrado/" + idGrado, function (result) {
            if (result.result) {
                hideContent();
                addContentAssignCursoToGrado(result.records);
            } else {
                console.error(result.message);
            }
        });
    }

    /** Show cursos disponibles and cursos asignados from grado */
    function addContentAssignCursoToGrado(record) {
        listCursosToRecordGrado = [];
        $("#content-assign-cursos-agrado").show();
        showContentBtnIfExistCursoOnGrado();

        $('#cursos-activos').html("");
        $('#cursos-grado').html("");
        $('.nombre-grado').html("");
        $('.nombre-grado').html(record.grado);
        if (record.sinasignar.length > 0) {
            $.each(record.sinasignar, function (indice, valor) {
                if (record.es_semestral == 1)
                    var appendCursosActivos = '<a href="javascript:void(0);" class="list-group-item busqueda-cursos-sin-asignar" data-estado="0" data-semestre="1" data-idcurso=' + valor.id + ' data-busqueda="' + valor.nombre + '" id="idcurso_lista' + valor.id + '">' +
                        '<button class="badge btn btn-success elegir-semestre-curso"  data-idcurso=' + valor.id + '>Semestre</button>' +
                        valor.nombre +
                        '</a>';
                else
                    var appendCursosActivos = '<a href="javascript:void(0);" class="list-group-item busqueda-cursos-sin-asignar" data-estado="0" data-idcurso=' + valor.id + ' data-busqueda="' + valor.nombre + '">' + valor.nombre + '</a>';
                $('#cursos-activos').append(appendCursosActivos)
            })
        }
        if (record.asignadosagrado.length > 0) {

            $.each(record.asignadosagrado, function (indice, valor) {
                var appendCursosActivos = '<a href="javascript:void(0);" class="list-group-item busqueda-cursos-grado" data-estado="1" data-idcurso=' + valor.id + ' data-busqueda="' + valor.nombre + '">' + valor.nombre +
                    '<button class="badge btn btn-danger btn-eliminar-curso" data-idcurso=' + valor.id + '><i class="fa fa-trash"></i></button>' +
                    '<button class="badge btn ' + (valor.estado == 1 ? "btn-success" : "btn-warning") + ' btn-habilitar-deshabilitar-curso" data-estado=' + valor.estado + ' data-idcurso=' + valor.id + '>' +
                    '<i class="fa fa-eye"></i>' +
                    '</button>' +
                    ((record.es_semestral == 1) ? '<button class="badge badge-info editar-semestre-curso" data-idcurso=' + valor.id + '>' + valor.periodo + ' Semestre</button>' : '') +
                    '</a>';
                $('#cursos-grado').append(appendCursosActivos)
            })
        }
    }

    /** Search cursos dispnibles by name */
    $('#search-cursos-disponibles').on('keyup', function () {
        var filter = $(this).val().toUpperCase();
        $.each($('#cursos-activos  .busqueda-cursos-sin-asignar'), function () {
            var coindicencia = $(this).data("busqueda").toUpperCase().indexOf(filter);
            if (coindicencia > -1) {
                $(this).show();
            }
            else {
                $(this).hide();
            }
        });
    });

    /** Search cursos from grado by name */
    $('#search-cursos-grado').on('keyup', function () {
        var filter = $(this).val().toUpperCase();
        $.each($('#cursos-grado  .busqueda-cursos-grado'), function () {
            var coindicencia = $(this).data("busqueda").toUpperCase().indexOf(filter);
            if (coindicencia > -1) {
                $(this).show();
            }
            else {
                $(this).hide();
            }
        });
    });

    /** Drag and drop cursos disponbibles to cursos from grado */
    dragula([document.querySelector('#cursos-activos'), document.querySelector('#cursos-grado')], { //plugin dragula facilita el uso de drag and droop
        isContainer: function (el) {
            return false;
        },
        moves: function (el, source, handle, sibling) {
            if ($(el).data('estado') == 0) {
                return true
            }
            else if ($(el).data('estado') == 1) {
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
    }).on('drop', function (el, target, source, sibling) {
        var contenido = $(target).data("contenido");
        var idcurso = $(el).data("idcurso");
        var semestre = $(el).data("semestre");
        

        if (contenido == "cursos-activos") {

            $('#cursos-activos .elegir-semestre-curso').prop("disabled", false);
            var nuevalista = [];
            nuevalista = listCursosToRecordGrado.filter(function (valores) {
                return valores.id != idcurso;
            });
            listCursosToRecordGrado = nuevalista;
        } else if (contenido == "cursos-grado") {
            $('#cursos-grado .elegir-semestre-curso').prop("disabled", true);

            listCursosToRecordGrado.push({ id: idcurso, semestre: semestre });
        }
        
        showContentBtnIfExistCursoOnGrado();
    });

    /** Save cursos assignees to grado */
    $('#btn-save-cursos-grado').on('click', function () {
        genericAjax("POST", "crud/docentecursos", { idgrado: idGradoSeleccionado, cursos: JSON.stringify(listCursosToRecordGrado) }, function (result) {
            if (result.result) {
                $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                cursosDisponiblesAndAssigneesByGrado(idGradoSeleccionado);
            }
            else {
                $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
            }
        });
    });

    /** Pregunta el semestre del curso de esa fila; alElegir recibe 1 o 2 */
    function elegirSemestre(fila, alElegir) {
        preguntar({
            titulo: "Semestre del curso",
            texto: "¿En qué semestre va " + fila.attr("data-busqueda") + "?",
            botones: [{ texto: "Primer semestre", valor: 1 }, { texto: "Segundo semestre", valor: 2 }]
        }, alElegir);
    }

    /** Change semestre curso: solo se recuerda, se envía con el botón Guardar */
    $('#cursos-activos').on('click', '.elegir-semestre-curso', function () {
        var boton = $(this), fila = boton.closest('.busqueda-cursos-sin-asignar');
        elegirSemestre(fila, function (semestre) {
            fila.data("semestre", semestre);
            boton.text(semestre + " Semestre");
        });
    });

    /** Modal habilitar o deshabilitar curso del grado */
    $('#cursos-grado').on('click', '.btn-habilitar-deshabilitar-curso', function () {
        var estado = $(this).data("estado");
        idCursoSeleccionado = $(this).data('idcurso');


        $('#modal-habilitar-desabilitar-curso-cabecera').removeClass("bg-success");
        $('#modal-habilitar-desabilitar-curso-cabecera').removeClass("bg-warning");
        $('#btn-habilitar-desabilitar-curso-boton').text("");
        $('#btn-habilitar-desabilitar-curso-boton').removeClass("btn-success");
        $('#btn-habilitar-desabilitar-curso-boton').removeClass("btn-warning");


        switch (estado) {
            case 1:
                $('#modal-habilitar-desabilitar-curso-cabecera').addClass("bg-warning");
                $('#btn-habilitar-desabilitar-curso-boton').addClass("btn-warning");
                $('#btn-habilitar-desabilitar-curso-boton').text("Desabilitar Curso");
                break;
            case 0:
                $('#modal-habilitar-desabilitar-curso-cabecera').addClass("bg-success");
                $('#btn-habilitar-desabilitar-curso-boton').addClass("btn-success");
                $('#btn-habilitar-desabilitar-curso-boton').text("Habilitar Curso");
                break;
        }

        $('#modal-habilitar-desabilitar-curso').modal("show");
    });

    /** Btn enable disable curso from grado */
    $('#btn-habilitar-desabilitar-curso-boton').on('click', function (e) {
        e.preventDefault();
        if (!inProcess) {
            inProcess = true;
            var boton = $(this).button('loading');
            genericAjax("POST", "ws/web/cambiarestadocurso/" + idCursoSeleccionado, null, function (result) {
                if (result.result) {
                    $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                    $("#modal-habilitar-desabilitar-curso").modal("hide");
                    cursosDisponiblesAndAssigneesByGrado(idGradoSeleccionado);
                } else {
                    $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
                }
                boton.button('reset');
                inProcess = false;
                idCursoSeleccionado = 0;
            });
        }
        else {
            $.notify({ icon: "fa fa-warning", message: "Informacion : Aun se esta procesando la inforacion anterior..." }, { type: "warning", z_index: 10000, delay: 5000 });
        }
    });

    /** Btn delete curso from grado */
    $('#cursos-grado').on('click', '.btn-eliminar-curso', function (e) {
        idCursoSeleccionado = $(this).data('idcurso');
        $("#modal-delete-curso-grado").modal("show");
    });

    /** Frm delete curso from grado */
    $('#form-delete-curso-grado').on('submit', eliminar);

    function eliminar(e) {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action") + "/" + idCursoSeleccionado, $(this).serialize(), function (result) {
            if (result.result) {
                $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                cursosDisponiblesAndAssigneesByGrado(idGradoSeleccionado);
                $("#modal-delete-curso-grado").modal("hide");

            }
            else {
                $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
            }
        });
    }

    /** Update semestre to curso from grado */
    $('#cursos-grado').on('click', '.editar-semestre-curso', function () {
        var idcurso = $(this).data('idcurso');
        elegirSemestre($(this).closest('.busqueda-cursos-grado'), function (semestre) {
            genericAjax("PUT", "crud/docentecursos/" + idcurso, { semestre: semestre }, function (result) {
                if (result.result) {
                    $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                    cursosDisponiblesAndAssigneesByGrado(idGradoSeleccionado);
                }
                else {
                    $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
                }
            });
        });
    });

    /** show / hide btn save cursos assignees grado */
    function showContentBtnIfExistCursoOnGrado() {
        if (listCursosToRecordGrado.length > 0) {
            $('#content-btn-assign-curso-grado').show();
        } else {
            $('#content-btn-assign-curso-grado').hide();
        }
    }

    /* Fin contenido asignaciones cursos a grados */

    /** Modulo de notas */
    $('#content-grado').on('click', '.btn-assign-notas', function () {
        idCursoSeleccionado = $(this).val();
        docenteCursosByCicloGrado(idGradoSeleccionado);
    });

    /* Fill list cursos activos by grado */
    function docenteCursosByCicloGrado(idGradoSeleccionado) {
        $.getJSON("ws/web/teacher-coures-ciclo-grado/" + idGradoSeleccionado, function (result) {
            $('#lst-docente-cursos').html("");
            if (result.result) {
                docenteCursos = "";
                result.records.forEach(function (value) {
                    docenteCursos += '<option value=' + value.id_docente_curso + '>' + value.course_name + '</option>';
                });
                $('#lst-docente-cursos').html(docenteCursos).select2();
                $('#lst-docente-cursos').val(idCursoSeleccionado).trigger("change");
            } else {
                $('#lst-docente-cursos').html('<option>' + result.message + '</option>').select2();
            }
        });
    }

    /* Change value grados activos */
    $('#lst-docente-cursos').on('change', function () {
        cambiarDeCurso($(this), function(){
            vaciarNotas();
            notasByCurso(idCursoSeleccionado);
        });
    });

    /** La lista vuelve al curso de antes mientras se pregunta: solo pasa al elegido si se puede perder lo escrito. */
    function cambiarDeCurso(lista, mostrar){
        var elegido = lista.val();
        // change.select2 solo actualiza lo que muestra la lista: no vuelve a entrar acá
        lista.val(idCursoSeleccionado).trigger('change.select2');
        siSePuedePerderLoEscrito(function(){
            lista.val(elegido).trigger('change.select2');
            idCursoSeleccionado = elegido;
            mostrar();
        });
    }

    /** Mientras llega la otra clase no queda a la vista la anterior: se leerían como notas de la clase elegida. */
    function vaciarNotas(){
        $('#table-notas-alumnos thead, #table-notas-alumnos tbody').html('');
        $('#content-assign-notas').find('#teacher-name, #nombre-grado, #notas-curso').html('');
    }

    /** En lugar de la tabla, dice que no cargó y deja reintentar: elegir la misma clase otra vez en la lista no hace nada. */
    function mostrarQueNoCargo(contenido, respuesta, reintentar){
        var boton = $('<button type="button" class="btn btn-default btn-sm btn-reintentar-clase">Reintentar</button>').on('click', reintentar);
        var mensaje = $('<p class="text-danger"></p>').text(mensajeDeError(respuesta, "No se pudo cargar esta clase. Revise la conexión e intente de nuevo."));
        hideContent();
        $(contenido).show().find('table tbody').first().empty()
            .append($('<tr></tr>').append($('<td class="text-center"></td>').append(mensaje, boton)));
    }

    function notasByCurso(idCurso) {
        $.getJSON("ws/web/consultarnotasxcurso/" + idCurso, function (result) {
            if(idCurso !== idCursoSeleccionado){
                return; // Ya se eligió otra clase: esta respuesta llegó tarde
            }
            if (result.result) {
                let record = result.records;
                hideContent();
                $("#content-assign-notas").show();
                $("#content-assign-notas #teacher-name").html("");
                $("#content-assign-notas #nombre-grado").html("");
                $("#content-assign-notas #notas-curso").html("");
                $("#content-assign-notas #teacher-name").html(record.teacher);
                $("#content-assign-notas #nombre-grado").html( record.grado );
                $("#content-assign-notas #notas-curso").html( record.curso );
                contentListNotasCurso(record);
            } else {
                $.notify({ icon: "fa fa-check", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
            }
        }).fail(function(respuesta){
            if(idCurso === idCursoSeleccionado){
                vaciarNotas();
                mostrarQueNoCargo('#content-assign-notas', respuesta, function(){ notasByCurso(idCurso); });
            }
        });
    }

    /** Sin nota llega como null y se muestra vacía. Un 0 es una nota. */
    function textoDeNota(nota){
        return nota === null ? '' : String(nota);
    }

    function botonesDeColumna(unidad){
        return '<button class="btn btn-info btn-sm btn-head-add-nota" data-nota="' + unidad + '" title="Agregar / Editar notas"><i class="fa fa-pencil"></i> Editar</button>'
            + '<button class="btn btn-success btn-sm btn-head-save-nota" data-nota="' + unidad + '" title="Guardar los cambios" style="display: none;"><i class="fa fa-save"></i> Guardar</button> '
            + '<button class="btn btn-default btn-sm btn-head-cancel-nota" data-nota="' + unidad + '" title="Volver a las notas guardadas" style="display: none;">Cancelar</button>';
    }

    /** Seminario y Práctica Supervisada van por fases y sin promedio, igual que en la boleta. */
    function tituloDeNota(unidad, especial){
        return especial ? 'Fase ' + ['I', 'II', 'III', 'IV'][unidad - 1] : 'Nota ' + unidad;
    }

    /** Un curso especial no muestra promedio, pero al finalizar gaw igual decide quién aprueba: eso sí se dice. */
    function celdaDeResultado(nota){
        return '<td class="text-muted">' + (nota.fin_ingreso_notas ? nota.resultado : 'Sin finalizar') + '</td>';
    }

    /** Con unidades vacías el promedio las cuenta como 0, igual que la boleta: va en gris y dice cuántas faltan. */
    function celdaDePromedio(nota, unidades){
        var faltan = nota.fin_ingreso_notas ? 0 : unidadesVacias(nota, unidades);
        if(faltan > 0){
            return '<td class="text-muted"><h3>' + nota.promedio + '</h3><small>' + (faltan === 1 ? 'Falta 1 nota' : 'Faltan ' + faltan + ' notas') + '</small></td>';
        }
        return '<td style="color:' + nota.promedio_color + '"><h3>' + nota.promedio + '</h3>'
            + '<small style="color:' + nota.promedio_color + '">' + (nota.fin_ingreso_notas ? ' ' + nota.resultado : '') + '</small></td>';
    }

    function unidadesVacias(nota, unidades){
        var vacias = 0;
        for(var unidad = 1; unidad <= unidades; unidad++){
            if(nota['nota' + unidad] === null){ vacias++; }
        }
        return vacias;
    }

    function contentListNotasCurso(record){
        var printHead = '';
        var printBody = '';
        var cantidadIngresoNotas = record.cantidad_ingreso_notas;
        var addEditNota = record.manage;

        printHead += '<tr>';
        printHead += '<th ' + (!addEditNota ? "colspan="+ cantidadIngresoNotas +"" : "")+'>';
            printHead += '<div class="remove-margin-t has-success remove-margin-b">';
                printHead += '<input class="form-control" type="text" id="buscar-estudiante" placeholder="Buscar estudiante..">';
            printHead += '</div>';
        printHead += '</th>';
        if(addEditNota){
            if(cantidadIngresoNotas == 1 || cantidadIngresoNotas == 2 || cantidadIngresoNotas == 3 || cantidadIngresoNotas == 4){
                printHead += '<th class="text-center col-head-nota">';
                    if(record.can_added_nota_1){
                        printHead += botonesDeColumna(1);
                    }
                printHead += '</th>';
            }

            if(cantidadIngresoNotas == 2 || cantidadIngresoNotas == 3 || cantidadIngresoNotas == 4){
                printHead += '<th class="text-center col-head-nota">';
                    if(record.can_added_nota_2){
                        printHead += botonesDeColumna(2);
                    }
                printHead += '</th>';
            }

            if(cantidadIngresoNotas == 3 || cantidadIngresoNotas == 4){
                printHead += '<th class="text-center col-head-nota">';
                    if(record.can_added_nota_3){
                        printHead += botonesDeColumna(3);
                    }
                printHead += '</th>';
            }

            if(cantidadIngresoNotas == 4 ){
                printHead += '<th class="text-center col-head-nota">';
                    if(record.can_added_nota_4){
                        printHead += botonesDeColumna(4);
                    }
                printHead += '</th>';
            }

            printHead += '<th class="text-center col-head-nota">';
                if(record.can_close_added_notas){
                    printHead += '<button class="btn btn-info xs" id="btn-fin-in-notas" data-aprueban="' + record.aprueban + '" data-reprueban="' + record.reprueban + '"><i class="fa fa-save"></i> Finalizar</button>'
                }
            printHead += '</th>';
        }
        printHead += '</tr>';

        printHead += '<tr>';
            printHead += '<th class="text-center">Estudiante</th>';
            if(cantidadIngresoNotas == 1 || cantidadIngresoNotas == 2 || cantidadIngresoNotas == 3 || cantidadIngresoNotas == 4){
                printHead += '<th class="text-center">' + tituloDeNota(1, record.especial) + '</th>';
            }

            if(cantidadIngresoNotas == 2 || cantidadIngresoNotas == 3 || cantidadIngresoNotas == 4){
                printHead += '<th class="text-center">' + tituloDeNota(2, record.especial) + '</th>';
            }

            if(cantidadIngresoNotas == 3 || cantidadIngresoNotas == 4){
                printHead += '<th class="text-center">' + tituloDeNota(3, record.especial) + '</th>';
            }

            if(cantidadIngresoNotas == 4 ){
                printHead += '<th class="text-center">' + tituloDeNota(4, record.especial) + '</th>';
            }
            printHead +='<th class="text-center">' + (record.especial ? 'Resultado' : 'Promedio') + '</th>';
        printHead +='</tr>';

        record.notas.forEach(function(nota){
            printBody += '<tr class="fila-notas-estudiante' + (nota.fin_ingreso_notas ? ' finalizada' : '') + '" data-idnota='+nota.id_nota+'>';
                printBody += '<td class="font-w600">'+ nota.estudiante +'</td>';
                if(cantidadIngresoNotas == 1 || cantidadIngresoNotas == 2 || cantidadIngresoNotas == 3 || cantidadIngresoNotas == 4){
                    printBody += '<td>'; 
                        printBody += '<div class="">';
                            if(addEditNota)
                                printBody += '<input type="text" value="'+textoDeNota(nota.nota1)+'" data-original="'+textoDeNota(nota.nota1)+'" class="form-control form-control-sm input-nota-1 input-nota-is-valid" disabled data-idnota='+nota.id_nota+' onclick="select()">';
                            else
                                printBody += '<h3 class="text-center" style="color :'+ nota.nota1_color +'">'+textoDeNota(nota.nota1)+'</h3>';
                        printBody += '</div>';
                    printBody += '</td>';
                }

                if(cantidadIngresoNotas == 2 || cantidadIngresoNotas == 3 || cantidadIngresoNotas == 4){
                    printBody += '<td>'; 
                        printBody += '<div class="">';
                            if(addEditNota)
                                printBody += '<input type="text" value="'+textoDeNota(nota.nota2)+'" data-original="'+textoDeNota(nota.nota2)+'" class="form-control form-control-sm input-nota-2 input-nota-is-valid" disabled data-idnota='+nota.id_nota+' onclick="select()">';
                            else
                                printBody += '<h3 class="text-center" style="color :'+ nota.nota2_color +'">'+textoDeNota(nota.nota2)+'</h3>';
                        printBody += '</div>';
                    printBody += '</td>';
                }

                if(cantidadIngresoNotas == 3 || cantidadIngresoNotas == 4){
                    printBody += '<td>'; 
                        printBody += '<div class="">';
                            if(addEditNota)
                                printBody += '<input type="text" value="'+textoDeNota(nota.nota3)+'" data-original="'+textoDeNota(nota.nota3)+'" class="form-control form-control-sm input-nota-3 input-nota-is-valid" disabled data-idnota='+nota.id_nota+' onclick="select()">';
                            else
                                printBody += '<h3 class="text-center" style="color :'+ nota.nota3_color +'">'+textoDeNota(nota.nota3)+'</h3>';
                        printBody += '</div>';
                    printBody += '</td>';
                }

                if(cantidadIngresoNotas == 4 ){
                    printBody += '<td>'; 
                        printBody += '<div class="">';
                            if(addEditNota)
                                printBody += '<input type="text" value="'+textoDeNota(nota.nota4)+'" data-original="'+textoDeNota(nota.nota4)+'" class="form-control form-control-sm input-nota-4 input-nota-is-valid" disabled data-idnota='+nota.id_nota+' onclick="select()">';
                            else
                                printBody += '<h3 class="text-center" style="color :'+ nota.nota4_color +'">'+textoDeNota(nota.nota4)+'</h3>';
                        printBody += '</div>';
                    printBody += '</td>';
                }
                printBody += record.especial ? celdaDeResultado(nota) : celdaDePromedio(nota, cantidadIngresoNotas);
            printBody +='</tr>';
        });

        $('#table-notas-alumnos').data('especial', record.especial);
        $('#table-notas-alumnos thead').html(printHead);
        $('#table-notas-alumnos tbody').html(printBody);

    }


    /* Search coincidence table-notas-alumnos */

    $('#table-notas-alumnos thead').on('keyup','#buscar-estudiante',function(){
        var filter = $(this).val().toUpperCase();
        $.each($('#content-assign-notas #table-notas-alumnos tbody tr'),function(){
            var td = $(this)[0].childNodes[0];
            var coindicencia = $(td).text().toUpperCase().indexOf(filter);
            
            if(coindicencia > -1){
                //$(td).text() == filter ? $(td).text().css({color : "yellow"}) : "";
                $(this).show();
            }
            else{
                $(this).hide();
            }
        });
    });

    /* End search table-notas-alumnos */

    

    /** Remove class display on btn actions head columns notas */

    $('#table-notas-alumnos thead').on('click','.col-head-nota .btn-head-add-nota',function(){
        $('.btn-head-add-nota').css("display", "none");
        $('.btn-head-save-nota, .btn-head-cancel-nota').css("display", "none");
        $('#btn-fin-in-notas').css("display", "none");
        $(this).parent().find('.btn-head-save-nota, .btn-head-cancel-nota').show();
        enableInputsNotasByBimestre( $(this).data('nota') );
    });

    /** Validate nota input */
    $('#content-assign-notas #table-notas-alumnos tbody').on('keyup','.input-nota-is-valid', validateNotaInput);
    function validateNotaInput(e)
    {
        e.preventDefault();
        var elemento = $(this);
        var texto = $.trim(elemento.val());
        // Se mira lo escrito y no la tecla: si no, moverse con Shift+Tab o las flechas borraría la nota
        if(e.keyCode == 32 || !/^\d*$/.test(texto) || parseInt(texto) > 100){
            texto = "";
        }
        if(elemento.val() !== texto){
            elemento.val(texto);
        }
        pintarNota(elemento);
    }

    function pintarNota(elemento){
        var texto = $.trim(elemento.val());
        var grupo = elemento.parent().parent();
        grupo.removeClass("has-error has-success");
        // Una fase no va en rojo: un 15 de 15 no es una nota perdida
        if(texto !== "" && !elemento.closest('table').data('especial')){
            grupo.addClass(parseInt(texto) < 60 ? "has-error" : "has-success");
        }
    }

    /**When click btn save nota */
    $('#table-notas-alumnos thead').on('click','.col-head-nota .btn-head-save-nota',function(e){
        e.preventDefault();
        var bimestre = $(this).data('nota');
        var cambiadas = notasCambiadas('.input-nota-' + bimestre);
        if(cambiadas.length === 0){
            $.notify({ icon: "fa fa-info", message: "No hay cambios para guardar." }, { type: "info", z_index: 10000, delay: 5000 });
            notasByCurso(idCursoSeleccionado);
            return;
        }
        var boton = $(this), datos = {nota: bimestre, docente_curso_id: idCursoSeleccionado, notas: JSON.stringify(cambiadas)};
        preguntarAntesDeGuardar(cambiadas, function(){ enviarNotas("ws/web/asignarnotas", datos, boton, notasByCurso); });
    });

    /** Solo las que el docente cambió: así no pisa las de otros ni guarda ceros que nadie puso. */
    function notasCambiadas(campos){
        var notas  = [];
        $(campos).each(function(){
            var texto = $.trim($(this).val());
            if(texto !== $(this).attr('data-original')){
                notas.push({nota: texto === "" ? null : texto, idnota: $(this).attr('data-idnota')});
            }
        });
        return notas;
    }

    function preguntarAntesDeGuardar(cambiadas, alAceptar){
        var borradas = cambiadas.filter(function(cambio){ return cambio.nota === null; }).length;
        preguntar({
            titulo: "Guardar notas",
            texto: "¿Está seguro de registrar el ingreso de notas al curso?\nNotas que cambian: " + cambiadas.length
                + (borradas > 0 ? "\nDe ellas, quedan sin nota: " + borradas : "") + "\nPuede editar luego las notas.",
            boton: "Guardar"
        }, alAceptar);
    }

    /** Guarda, finaliza o cierra, y vuelve a pedir la tabla. Si falla, avisa, deja lo escrito y el botón vuelve a funcionar. */
    function enviarNotas(url, datos, boton, volverAPedir){
        if(inProcess){
            $.notify({ icon: "fa fa-warning", message: "Informacion : Aun se esta procesando el registro de notas..." }, { type: "warning", z_index: 10000, delay: 5000 });
            return;
        }
        inProcess = true;
        boton.prop("disabled", true);
        $.ajax({ type: "POST", url: url, data: datos, dataType: "json" }).done(function(result){
            if(result.result){
                volverAPedir(idCursoSeleccionado);
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
            } else {
                avisarQueNoSeGuardo(result);
            }
        }).fail(function(xhr){
            avisarQueNoSeGuardo(xhr.status == 403 || xhr.status == 409 || xhr.status == 422 ? xhr.responseJSON : null);
        }).always(function(){
            inProcess = false;
            boton.prop("disabled", false);
        });
    }

    function avisarQueNoSeGuardo(respuesta){
        var mensaje = respuesta && respuesta.message ? respuesta.message
            : "No se pudo confirmar que se guardó. Lo escrito sigue en la tabla: revise la conexión e intente de nuevo.";
        $.notify({icon: "fa fa-times" , message: mensaje},{type: "danger", z_index: 10000, delay: 10000});
    }

    /** Finalizar ingreso de notas */
    $('#content-assign-notas #table-notas-alumnos').on('click','#btn-fin-in-notas',function( e ){
        e.preventDefault();
        var boton = $(this), notas = [];
        $('#content-assign-notas #table-notas-alumnos .fila-notas-estudiante').each(function(){
            notas.push({idnota: $(this).attr('data-idnota')});
        });
        var datos = {docente_curso_id: idCursoSeleccionado, notas : JSON.stringify(notas)};
        preguntar({
            titulo: "Finalizar notas",
            texto: preguntaAntesDeFinalizar(boton.data('aprueban'), boton.data('reprueban'), $('#table-notas-alumnos').data('especial')),
            boton: "Finalizar",
            peligro: true // Las notas ya no se editan
        }, function(){ enviarNotas("ws/web/finalizaringresonotasbimestres", datos, boton, notasByCurso); });
    });

    /** Si nadie aprueba, lo más probable es que las notas se sumen en lugar de ser sobre 100. */
    function preguntaAntesDeFinalizar(aprueban, reprueban, especial){
        return "¿Está seguro de terminar el ingreso de notas al curso?\nAprueban: " + aprueban + "\nReprueban: " + reprueban
            + (especial ? "\nATENCIÓN: este curso va por fases, pero gaw va a promediar estas notas para decidir quién aprueba." : "")
            + (aprueban === 0 && !especial ? "\nATENCIÓN: ningún alumno aprueba. El promedio espera notas sobre 100 en cada unidad." : "")
            + "\nYa no podrá editar las notas.";
    }

    /** Vuelve a las notas que trajo el servidor y cierra la columna. No guarda nada. */
    function descartarLoEscrito(){
        $('#table-notas-alumnos, #table-recuperaciones-alumnos').find('tbody .input-nota-is-valid').each(function(){
            $(this).val($(this).attr('data-original')).prop('disabled', true).parent().parent().removeClass('has-error has-success');
        });
        $('.btn-head-save-nota, .btn-head-cancel-nota').hide();
        $('.btn-head-add-nota, #btn-fin-in-notas').show();
        $('#btn-save-notas-recuperacion, #btn-cancel-notas-recuperacion').hide();
        $('#btn-enable-notas-recuperacion').show();
    }

    $('#table-notas-alumnos, #table-recuperaciones-alumnos').find('thead').on('click','.btn-head-cancel-nota, #btn-cancel-notas-recuperacion',function(){
        if(inProcess){
            $.notify({ icon: "fa fa-warning", message: "Las notas se están guardando. Espere un momento." }, { type: "warning", z_index: 10000, delay: 5000 });
            return;
        }
        siSePuedePerderLoEscrito(descartarLoEscrito);
    });

    /** Cuántas notas escritas todavía no están guardadas. Solo cuenta la columna abierta de la tabla que se ve. */
    function notasSinGuardar(){
        if($('#btn-save-notas-recuperacion:visible').length > 0){
            return notasCambiadas('.input-nota-recuperacion').length;
        }
        var abierta = $('#content-assign-notas:visible .btn-head-save-nota:visible').data('nota');
        return abierta ? notasCambiadas('.input-nota-' + abierta).length : 0;
    }

    /** Llama a seguir si no hay nada que perder, o si la persona acepta perderlo. Antes lo descarta, para no volver a preguntar por lo mismo. */
    function siSePuedePerderLoEscrito(seguir){
        var cuantas = notasSinGuardar();
        if(cuantas === 0){
            seguir();
            return;
        }
        preguntar({
            titulo: "Notas sin guardar",
            texto: "Hay notas sin guardar: " + cuantas + "\nSi continúa, se pierden. ¿Desea continuar?",
            boton: "Descartar",
            peligro: true // Lo escrito no se recupera
        }, function(){
            descartarLoEscrito();
            seguir();
        });
    }

    /**
     * El enrutador (Sammy) llama acá antes de cambiar de pantalla, sea por el menú, por Atrás o por la dirección. Con false, no cambia.
     * Necesita la respuesta en el momento: se le dice que no, se pregunta y, con el sí, se va al destino guardado.
     */
    function puedeCambiarDePantalla(){
        if(location.hash === '#/gestiongrados' || notasSinGuardar() === 0){
            return true;
        }
        var destino = sammy.getLocation();
        history.replaceState(null, '', '#/gestiongrados');
        // Sin esto, el enrutador cree que ya está en la otra pantalla y el siguiente clic no haría nada
        sammy.last_location = ['get', sammy.getLocation()];
        // Atrás con una pregunta abierta vale como No: se cierra antes de preguntar por la salida
        preguntar.cerrar(function(){
            siSePuedePerderLoEscrito(function(){
                history.replaceState(null, '', destino);
                sammy.trigger('location-changed');
            });
        });
        return false;
    }

    function avisarAlCerrar(e){
        if(notasSinGuardar() > 0){
            e.preventDefault();
            return 'Hay notas sin guardar.'; // Los navegadores de hoy muestran su propio mensaje
        }
    }

    // Este archivo se vuelve a cargar cada vez que se entra a Grados: se registra una sola vez y se usa la última versión
    if(!window.guardiaDeNotas){
        sammy.before(function(){ return window.guardiaDeNotas(); });
    }
    window.guardiaDeNotas = puedeCambiarDePantalla;
    $(window).off('beforeunload.notas').on('beforeunload.notas', avisarAlCerrar);

    /** Habilitar columna para ingreso de notas del bimestre seleccionado */
    function enableInputsNotasByBimestre(bimestre){
        // Solo pinta: abrir la columna no puede cambiar una nota
        // Lo finalizado no se abre, aunque la clase siga abierta para alguien que se inscribió después
        $('#table-notas-alumnos tr:not(.finalizada) .input-nota-'+bimestre).removeAttr("disabled").each(function(){ pintarNota($(this)); });
    }

    /** Fin modulo de notas */

    /** Modulo de recuperaciones */
    $('#content-grado').on('click', '.btn-notas-recuperacion', function () {
        idCursoSeleccionado = $(this).val();
        docenteCursosByCicloGradoRecuperacion(idGradoSeleccionado);
    });
    

    /* Fill list cursos activos by grado for recuperaciones*/
    function docenteCursosByCicloGradoRecuperacion(idGradoSeleccionado) {
        $.getJSON("ws/web/teacher-coures-ciclo-grado/" + idGradoSeleccionado, function (result) {
            $('#lst-docente-cursos-recuperacion').html("");
            if (result.result) {
                docenteCursos = "";
                result.records.forEach(function (value) {
                    docenteCursos += '<option value=' + value.id_docente_curso + '>' + value.course_name + '</option>';
                });
                $('#lst-docente-cursos-recuperacion').html(docenteCursos).select2();
                $('#lst-docente-cursos-recuperacion').val(idCursoSeleccionado).trigger("change");
            } else {
                $('#lst-docente-cursos-recuperacion').html('<option>' + result.message + '</option>').select2();
            }
        });
    }

    /* Change value grados activos for recuperaciones */
    $('#lst-docente-cursos-recuperacion').on('change', function () {
        cambiarDeCurso($(this), function(){
            vaciarRecuperacion();
            notasRecuperacionByCurso(idCursoSeleccionado);
        });
    });

    /** Mientras llega la otra clase no queda a la vista la anterior: Cerrar no se deshace. */
    function vaciarRecuperacion(){
        $('#table-recuperaciones-alumnos thead, #table-recuperaciones-alumnos tbody').html('');
        $('#content-assign-notas-recuperacion').find('#teacher-name, #nombre-grado, #notas-curso, #cursos-min-perder-grado').html('');
    }
    
    /** Get all course reproach by course */
    function notasRecuperacionByCurso(idCurso) {
        $.getJSON("ws/web/students-reproach-course/" + idCurso, function (result) {
            if(idCurso !== idCursoSeleccionado){
                return; // Ya se eligió otra clase: esta respuesta llegó tarde
            }
            if (result.result) {
                let record = result.records;
                hideContent();
                $("#content-assign-notas-recuperacion").show();
                $("#content-assign-notas-recuperacion #teacher-name").html("");
                $("#content-assign-notas-recuperacion #nombre-grado").html("");
                $("#content-assign-notas-recuperacion #notas-curso").html("");
                $("#content-assign-notas-recuperacion #teacher-name").html(record.teacher);
                $("#content-assign-notas-recuperacion #nombre-grado").html( record.grado );
                $("#content-assign-notas-recuperacion #notas-curso").html( record.curso );
                $("#content-assign-notas-recuperacion #cursos-min-perder-grado").html( record.min_cursos_perder );
                contentListNotasRecuperacionCurso(record);
            } else {
                $.notify({ icon: "fa fa-check", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
            }
        }).fail(function(respuesta){
            if(idCurso === idCursoSeleccionado){
                vaciarRecuperacion();
                mostrarQueNoCargo('#content-assign-notas-recuperacion', respuesta, function(){ notasRecuperacionByCurso(idCurso); });
            }
        });
    }

    /** Print on table list courses reproach */
    function contentListNotasRecuperacionCurso(record){
        var printHead = '';
        var printBody = '';

        printHead += '<tr>';
        printHead += '<th colspan="4">';
            printHead += '<div class="remove-margin-t has-success remove-margin-b">';
                printHead += '<input class="form-control" type="text" id="buscar-estudiante-recuperacion" placeholder="Buscar estudiante..">';
            printHead += '</div>';
        printHead += '</th>';
        printHead += '</tr>';

        printHead += '<tr>';
            printHead += '<th class="text-center">Estudiante</th>';
            printHead += '<th class="text-center">';
                printHead += record.manage ? botonesDeRecuperacion(record) : 'Nota de recuperación';
            printHead += '</th>';
            printHead += '<th class="text-center">Cursos perdidos</th>';
            printHead +='<th class="text-center">Resultado</th>';
        printHead +='</tr>';

        record.recuperacion.forEach(function(recuperacion){
            printBody += '<tr class="fila-notas-estudiante" data-idnota='+recuperacion.id_nota+'>';
                printBody += '<td class="font-w600">'+ recuperacion.estudiante +'</td>';
                
                printBody += '<td>' + (recuperacion.fin_ingreso_recuperaciones ? notaDeRecuperacion(recuperacion) : campoDeRecuperacion(recuperacion)) + '</td>';
                printBody += '<td class="text-center">'+recuperacion.btn_courses_reproach+'</td>';
                printBody += resultadoDeRecuperacion(recuperacion);
            printBody +='</tr>';
        });

        if(record.perdieron.length > 0){
            printBody += '<tr class="danger"><th class="text-center" colspan="4">Estudiantes sin derecho a recuperación</th></tr>'
            record.perdieron.forEach(function(perdieron){
                printBody += '<tr>';
                    printBody += '<td class="font-w600">'+perdieron.estudiante+'</td>';
                    printBody += '<td>' + notaDeRecuperacion(perdieron) + '</td>';
                    printBody += '<td class="text-center">'+perdieron.btn_courses_reproach+'</td>';
                    printBody += '<td class="text-center" style="color:'+ perdieron.color+'"><h3>'+perdieron.resultado_recuperacion +'</h3></td>';
                printBody += '</tr>';
            });
        }

        $('#table-recuperaciones-alumnos thead').html(printHead);
        $('#table-recuperaciones-alumnos tbody').html(printBody);

    }

    function botonesDeRecuperacion(record){
        return '<button class="btn btn-info btn-sm" id="btn-enable-notas-recuperacion" title="Agregar / Editar notas de recuperación"><i class="fa fa-pencil"></i> Editar</button> '
            + '<button class="btn btn-success btn-sm" id="btn-save-notas-recuperacion" title="Guardar los cambios, sin cerrar" style="display: none;"><i class="fa fa-save"></i> Guardar</button> '
            + '<button class="btn btn-default btn-sm" id="btn-cancel-notas-recuperacion" title="Volver a las notas guardadas" style="display: none;">Cancelar</button> '
            + '<button class="btn btn-warning btn-sm" id="btn-cerrar-recuperacion" title="Terminar la recuperación de esta clase" data-aprueban="' + record.aprueban
            + '" data-reprueban="' + record.reprueban + '" data-sin-nota="' + record.sin_nota + '"><i class="fa fa-lock"></i> Cerrar</button>';
    }

    function campoDeRecuperacion(fila){
        var texto = textoDeNota(fila.nota_recuperacion);
        return '<div><input type="text" value="' + texto + '" data-original="' + texto + '" class="form-control form-control-sm input-nota-recuperacion input-nota-is-valid" disabled data-idnota="'
            + fila.id_nota + '" onclick="select()"></div>';
    }

    function notaDeRecuperacion(fila){
        if(fila.nota_recuperacion === null){
            return '<div class="text-center text-muted">Sin nota</div>';
        }
        return '<h3 class="text-center" style="color:' + fila.color + '">' + fila.nota_recuperacion + '</h3>';
    }

    /** Sin nota y sin cerrar todavía no aprobó ni reprobó. */
    function resultadoDeRecuperacion(fila){
        if(fila.nota_recuperacion === null && !fila.fin_ingreso_recuperaciones){
            return '<td class="text-center text-muted">Sin nota</td>';
        }
        return '<td class="text-center" style="color:' + fila.color + '"><h3>' + fila.resultado_recuperacion + '</h3></td>';
    }

    /** Guardar no cierra: se puede corregir después. */
    $('#table-recuperaciones-alumnos thead').on('click','#btn-save-notas-recuperacion',function(e){
        e.preventDefault();
        var cambiadas = notasCambiadas('.input-nota-recuperacion');
        if(cambiadas.length === 0){
            $.notify({ icon: "fa fa-info", message: "No hay cambios para guardar." }, { type: "info", z_index: 10000, delay: 5000 });
            notasRecuperacionByCurso(idCursoSeleccionado);
            return;
        }
        var boton = $(this), datos = {docente_curso_id: idCursoSeleccionado, notas: JSON.stringify(cambiadas)};
        preguntarAntesDeGuardar(cambiadas, function(){ enviarNotas("ws/web/asignar-notas-recuperaciones", datos, boton, notasRecuperacionByCurso); });
    });

    $('#table-recuperaciones-alumnos thead').on('click','#btn-cerrar-recuperacion',function(e){
        e.preventDefault();
        if(notasSinGuardar() > 0){
            $.notify({ icon: "fa fa-warning", message: "Hay notas sin guardar. Guárdelas o cancele antes de cerrar." }, { type: "warning", z_index: 10000, delay: 5000 });
            return;
        }
        // Van los alumnos que se ven: si no son los de la clase, el servidor no cierra
        var vistas = $('.input-nota-recuperacion').map(function(){ return {idnota: $(this).attr('data-idnota')}; }).get();
        var boton = $(this), datos = {docente_curso_id: idCursoSeleccionado, notas: JSON.stringify(vistas)};
        preguntar({
            titulo: "Cerrar recuperación",
            texto: preguntaAntesDeCerrar(boton.data('aprueban'), boton.data('reprueban'), boton.data('sin-nota')),
            boton: "Cerrar recuperación",
            peligro: true // Las notas de recuperación ya no se cambian
        }, function(){ enviarNotas("ws/web/cerrar-recuperaciones", datos, boton, notasRecuperacionByCurso); });
    });

    function preguntaAntesDeCerrar(aprueban, reprueban, sinNota){
        return "¿Está seguro de cerrar la recuperación de este curso?\nAprueban: " + aprueban + "\nReprueban: " + reprueban
            + "\nQuedan sin nota y reprobados: " + sinNota + "\nYa no podrá cambiar las notas de recuperación.";
    }

    $('#table-recuperaciones-alumnos').on('click','.btn-courses-reproach',function(e){
        e.preventDefault();
        $('#table-show-courses-reproach-student tbody').html(""); 
        var idEnrollment = $(this).val();
        var student = $(this).data('student');
        
        $("#modal-show-courses-reproach-student #student").html("");
        $("#modal-show-courses-reproach-student #student").html(student);
        $.getJSON("ws/web/courses-reproach-student/"+idEnrollment,function(result){
          if(result.result){
             var trCourse = "";
             result.records.forEach(function (course,index){
                trCourse += '<tr>';
                    trCourse += '<td>';
                        trCourse += (++index);
                    trCourse += '</td>';
                    trCourse += '<td class="font-w600">';
                        trCourse += course.curso;
                    trCourse += '</td>';
                trCourse += '</tr>';
             });
            $('#table-show-courses-reproach-student tbody').html(trCourse);
            $('#modal-show-courses-reproach-student').modal('show');
          }else{
            $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
          }
        });
      })


    /* Search coincidence table-recuperaciones-alumnos */

    $('#table-recuperaciones-alumnos thead').on('keyup','#buscar-estudiante-recuperacion',function(){
        var filter = $(this).val().toUpperCase();
        $.each($('#content-assign-notas-recuperacion #table-recuperaciones-alumnos tbody tr'),function(){
            var td = $(this)[0].childNodes[0];
            var coindicencia = $(td).text().toUpperCase().indexOf(filter);
            
            if(coindicencia > -1){
                //$(td).text() == filter ? $(td).text().css({color : "yellow"}) : "";
                $(this).show();
            }
            else{
                $(this).hide();
            }
        });
    });

    /** Remove class display on btn actions head columns notas */

    $('#table-recuperaciones-alumnos thead').on('click','#btn-enable-notas-recuperacion',function(e){
        e.preventDefault();
        $(this).css("display", "none");
        $('#btn-save-notas-recuperacion, #btn-cancel-notas-recuperacion').show();
        enableInputsNotasRecuperacion();
    });

    /** Habilitar columna para ingreso de notas de recuperacion */
    function enableInputsNotasRecuperacion(){
        // Solo pinta: abrir la columna no puede cambiar una nota
        $('.input-nota-recuperacion').removeAttr("disabled").each(function(){ pintarNota($(this)); });
    }

    /** Validate nota input */
    $('#content-assign-notas-recuperacion #table-recuperaciones-alumnos tbody').on('keyup','.input-nota-is-valid', validateNotaInput);

    /** Fin modulo de recupreaciones */

    /** Btn hide content cursos disponibles and show content grado */
    $('.btn-content-grado').on('click', function () {
        siSePuedePerderLoEscrito(function(){
            hideContent();
            idCursoSeleccionado = 0; // Una clase que venía en camino ya no se abre
            $("#grado-seleccionado").show();
            listCursosToRecordGrado = [];
            inProcess = false;
            dataGradoSeleccionado(idGradoSeleccionado);
        });
    });

    /** Visible / Invisible btn head action notas */


    /** Hidden all ids contents window */
    function hideContent() {
        $("#grado-seleccionado").hide();
        $("#content-assign-cursos-agrado").hide();
        $("#content-assign-notas").hide();
        $("#content-assign-notas-recuperacion").hide();
    }

});