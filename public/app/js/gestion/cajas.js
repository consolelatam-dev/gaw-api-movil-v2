$(document).ready(function () {

    uuidusuario = 0;
    cerrandocajausuariotransaccion = 0;
    ventanaimpresionactiva = '';

    envioderecibosenproceso = false;
    paginatornumeroseleccionado = 1;

    var socket = io.connect("http://159.203.135.21:8081/cierredecaja");
    var canalsocket;// = JSON.parse(localStorage.getItem("datosestablecimiento")).piepagina;


    $.post("ws/web/parametros", function (result) {
        if (result.result) {
            canalsocket = result.records.PIE_PAGINA;
        }
    });

    (function () {


        $.getJSON("ws/web/obtenerinformacioncajausuario", function (result) {
            if (result.result) {

                $('#informacion-alumno-nombre_completo').text("");
                $('#informacion-sesion-totalaccessos').text("");
                $('#informacion-sesion-fechahorainiciosesion').text("");
                $('#informacion-sesion-numerotransaccioens').text("");
                $('#informacion-sesion-efectivosesion').text("");
                $('#informacion-alumno-foto').attr("src", "");


                var resultado = result.records;

                var usuario = resultado.usuario;
                var sesion = resultado.caja.sesionactiva;
                var recibos = sesion.recibos;



                uuidusuario = usuario.id;
                $('#informacion-alumno-nombre_completo').text(usuario.nombre_completo);
                $('#informacion-sesion-totalaccessos').text(sesion.cantidadaccesos);
                $('#informacion-sesion-fechahorainiciosesion').text(sesion.fechahorainiciosesion);
                $('#informacion-sesion-numerotransaccioens').text(sesion.numerotransacciones);
                $('#informacion-sesion-efectivosesion').text(sesion.efectivocerro);

                $('#informacion-alumno-foto').attr("src", resultado.usuario.foto);




                if (recibos.length > 0) {
                    $.each(recibos, function (index, value) {
                        var innrecibo = '<tbody class="js-table-sections-header">';
                        innrecibo += '<tr  style="' + (value.estado ? 'background-color:#c3e6cb' : 'background-color:#f5c6cb') + '">';
                        innrecibo += '<td class="text-center">';
                        innrecibo += '<i class="fa fa-angle-right"></i>';
                        innrecibo += '</td>';
                        innrecibo += '<td class="font-w600" colspan="2">' + value.no_recibo + (value.estado ? '' : ' ANULADO') + '</td>';
                        innrecibo += '<td>' + value.estudiante.solo_estudiante.nombre_completo + '</td>';
                        innrecibo += '<td>Q.' + value.total_receipt + '</td>';
                        innrecibo += '<td class="hidden-xs">';
                        innrecibo += '<em class="text-muted">' + value.created_at + '</em>';
                        innrecibo += '</td>';
                        innrecibo += '</tr>';
                        innrecibo += '</tbody>';
                        innrecibo += '<tbody>';
                        innrecibo += '<tr>';
                        innrecibo += '<th>#</th>';
                        innrecibo += '<th>Cargo</th>';
                        innrecibo += '<th>Cantidad</th>';
                        innrecibo += '<th>Precio</th>';
                        innrecibo += '<th>Mora</th>';
                        innrecibo += '<th>Subtotal</th>';
                        innrecibo += '</tr>';
                        var contfil = 0;
                        var totalcomra = 0;
                        $.each(value.detalle, function (indice, valor) {

                            var cargos = (valor.ficha_cargo.cargo_grado) != null ? valor.ficha_cargo.cargo_grado.cargo : valor.ficha_cargo.cargo;

                            contfil++;
                            totalcomra += ((parseFloat(valor.monto) * parseFloat(valor.cantidad)) + valor.monto_mora);

                            innrecibo += '<tr>';
                            innrecibo += '<td class="text-center">' + contfil + '</td>';
                            innrecibo += '<td class="font-w600 text-success">' + cargos.descripcion + '</td>';
                            innrecibo += '<td char="font-w600">';
                            innrecibo += '<span class="badge badge-success">' + valor.cantidad + '</span>';
                            innrecibo += '</td>';
                            innrecibo += '<td>Q.' + valor.monto + '</td>';
                            innrecibo += '<td>Q.' + valor.monto_mora + '</td>';
                            innrecibo += '<td>Q.' + ((valor.cantidad * valor.monto) + valor.monto_mora) + '</td>';
                            innrecibo += '</tr>';
                        });
                        innrecibo += '<tr>';
                        innrecibo += '<td colspan="5"></td>';
                        innrecibo += '<td ><h3>Q.' + totalcomra + '</h3></td>';
                        innrecibo += '</tr>';
                        innrecibo += '</tbody>';

                        $('#tabla-recibos-usuario-sesion').append(innrecibo);
                    });
                    App.initHelper('table-tools');
                }
            }
        });

    }());
    sessionActivaContenido = function () {
        if (sessionStorage.getItem("contenidoactivo_cajas")) {
            $('#content-caja,#content-historial-sesiones').hide();

            var jsonobtenido = JSON.parse(sessionStorage.getItem("contenidoactivo_cajas"));
            var contenido = jsonobtenido.contenido;
            var datos = $.parseJSON(jsonobtenido.datos);

            switch (contenido) {
                case '#content-caja':
                    ContenidoCaja();
                    break;
                case '#content-historial-sesiones':
                    ConsultarHistorialSesiones();
                    break;
                default:
                    ContenidoCaja();
            }
        }
        else {
            ContenidoCaja();
        }
    }();


    function AgregarContenidoASessionStorage(contenido, datos) {
        $('#content-caja,#content-historial-sesiones').hide();
        sessionStorage.removeItem("contenidoactivo_cajas");
        var jsoncontenido = {
            contenido: contenido,
            datos: datos
        }

        sessionStorage.setItem("contenidoactivo_cajas", JSON.stringify(jsoncontenido));
        $(contenido).show();
    }

    function ContenidoCaja() {
        AgregarContenidoASessionStorage("#content-caja", JSON.stringify("_"));
    }

    $('#btn-ver-historial-sesiones').on('click', function () {
        ConsultarHistorialSesiones();
    })

    function ConsultarHistorialSesiones() {
        $.getJSON("ws/web/paginatesesionesxcajero?page=" + paginatornumeroseleccionado, function (result) {
            if (result.result) {
                console.log(result.records)
                dibujarListaSesiones(result.records);
                //console.log(result)
            } else {
                $.notify({ icon: "fa fa-times", message: result.message }, { type: "error", z_index: 10000, delay: 5000 });
            }
        })

    }


    function dibujarListaSesiones(datos) {
        $('#paginate_sesiones').html("");
        $('#sesiones-cajero').html("");
        $('#paginate_sesiones').bootpag({
            total: datos.last_page,
            page: datos.current_page,
            maxVisible: 10,
            leaps: true,
            firstLastUse: true,
            first: '←',
            last: '→',
            wrapClass: 'pagination',
            activeClass: 'active',
            disabledClass: 'disabled',
            nextClass: 'next',
            prevClass: 'prev',
            lastClass: 'last',
            firstClass: 'first'
        }).on('page', function (event, num) {
            paginatornumeroseleccionado = num;
            ConsultarHistorialSesiones();
            //ConsultarReportes($('#notasalumnosbimestres-formulariodatosconsultareportes').serialize());
            $('#paginate_sesiones').off('page');
        });
        var innerhtml = "";
        $.each(datos.data, function (index, value) {
            innerhtml += '<a class="list-group-item listasesiones buscarsesionesporid" data-busqueda=' + value.id + ' href="javascript:void(0);" data-id=' + value.id + '><strong style="color:red">No.' + value.id + '</strong> | Fecha abrio :  <time>' + value.fecha_hora_abrio + ' <strong>  | Fecha cerro : </strong>' + value.fecha_hora_cerro + '</time></a>';
        })

        $('#sesiones-cajero').html(innerhtml)

        AgregarContenidoASessionStorage("#content-historial-sesiones", JSON.stringify("_"));

    }


    var idSesion = 0;
    $('#sesiones-cajero').on('click', '.listasesiones', function () {
        idSesion = $(this).data('id');
        consultarRecibosXSesion(idSesion);
    })


    function consultarRecibosXSesion(id) {
        $.getJSON("ws/web/consultarrecibosxsesioncaja/" + id, function (result) {
            if (result.result) {
                console.log(result);
                dibujarTablaRecibos(result.records)
            } else {
                $.notify({ icon: "fa fa-times", message: result.message }, { type: "info", z_index: 10000, delay: 5000 });
            }
        })
    }


    function dibujarTablaRecibos(datos) {
        $('#tabla-recibos-por-sesion tbody').html("");
        var innerHtml = "";
        $.each(datos, function (index, value) {
            innerHtml += '<tr class="buscarreciboxnumero" data-busqueda=' + value.no + '>';
            innerHtml += '<td>' + value.no + '</td>';
            innerHtml += '<td>' + value.estudiante + '</td>';
            innerHtml += '<td>' + value.grado + '</td>';
            innerHtml += '<td><time>' + value.fecha + '</time></td>';
            if (value.fel) {
                if (value.certificate) {
                    if (value.anulado) {
                        innerHtml += '<td><label class="label label-danger">ANULADO</label></td>';
                    } else {
                        innerHtml += '<td><div class="text-center"><div class="btn-group btn-group-sm"><a class="btn btn-danger btn-anular " href="javascript:void(0)" data-idrecibo="' + value.idrecibo + '"><i class="fa fa-times"></i></a></div></div></td>';
                    }
                } else {
                    innerHtml += '<td><div class="text-center"><div class="btn-group btn-group-sm"><a class="btn btn-success btn-certificar " href="javascript:void(0)" data-idrecibo="' + value.idrecibo + '"><i class="fa fa-check"></i></a></div></div></td>';
                }

            }
            innerHtml += '<td><input type="checkbox" name="recibo" class="agregarreciboalistadeimpresion" data-idrecibo=' + value.id + '></td>';
            innerHtml += '</tr>';
        });
        $('#tabla-recibos-por-sesion tbody').html(innerHtml);
    }

    /** El número y el estudiante, como se ven en la lista: para que la pregunta diga qué recibo es. */
    function reciboDeLaFila(boton) {
        const celdas = $(boton).closest('tr').children('td');
        return { no: celdas.eq(0).text(), estudiante: celdas.eq(1).text() };
    }

    $('#tabla-recibos-por-sesion tbody').on('click', '.btn-anular', function () {
        const id = $(this).data('idrecibo');
        const recibo = reciboDeLaFila(this);
        preguntar({
            titulo: "Anular recibo",
            texto: "¿Anular el recibo No. " + recibo.no + " de " + recibo.estudiante + "?\nNo se puede deshacer.",
            boton: "Anular",
            peligro: true
        }, function () {
            AnularRecibo(id, recibo.no);
        });
    });

    processAnular = false;
    function AnularRecibo(id, no) {
        if (!processAnular) {
            processAnular = true;
            $('.btn-anular').attr("disabled", true);
            $.post("ws/web/anularrecibo", { id: id, motivo: "Recibo anulado" }).done(function (result) {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: result.result ? "success" : "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }).fail(function (respuesta) {
                avisarSinRespuesta(respuesta, "revisa si el recibo No. " + no + " quedó anulado.");
            }).always(function () {
                $('.btn-anular').attr("disabled", false);
                processAnular = false;
                consultarRecibosXSesion(idSesion);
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

    $('#tabla-recibos-por-sesion tbody').on('click', '.btn-certificar', function () {
        const id = $(this).data('idrecibo');
        const recibo = reciboDeLaFila(this);
        preguntar({
            titulo: "Certificar recibo",
            texto: "¿Certificar ante la SAT el recibo No. " + recibo.no + " de " + recibo.estudiante + "?\nNo se puede deshacer: si tiene un error, habrá que anularlo.",
            boton: "Certificar",
            peligro: true
        }, function () {
            certificarRecibo(id, recibo.no);
        });
    });

    processCertificar = false;
    function certificarRecibo(id, no) {
        if (!processCertificar) {
            processCertificar = true;
            $('.btn-certificar').attr("disabled", true);
            $.post("ws/web/certificar-recibo/" + id).done(function (result) {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: result.result ? "success" : "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }).fail(function (respuesta) {
                avisarSinRespuesta(respuesta, "revisa si el recibo No. " + no + " quedó certificado.");
            }).always(function () {
                $('.btn-certificar').attr("disabled", false);
                processCertificar = false;
                consultarRecibosXSesion(idSesion);
            });
        } else {
            $.notify({
                icon: "fa fa-times",
                message: "se esta certificando un recibo , por favor espere."
            }, {
                type: "info",
                z_index: 10000,
                delay: 5000
            });
        }
    }

    $('#tabla-recibos-por-sesion tbody').on('change', '.agregarreciboalistadeimpresion', function () {
        if ($(this).is(":checked")) {
            $(this).prop("checked", true);
            //CalcularEfectivoCobrar($(this),"+");
            SumarORestarMensajes("+");
        } else {
            $(this).prop("checked", false);
            //CalcularEfectivoCobrar($(this),"-");
            SumarORestarMensajes("-");
        }
    });


    $('#checkseleccionartodoslosrecibos').on('change', function () {
        $('#cantidad-mensajes-enviar').text("0")
        $('#tabla-recibos-por-sesion .agregarreciboalistadeimpresion').each(function () {
            $(this).prop("checked", false);
        });
        if ($(this).is(":checked")) {
            DejarTodosLosCheckEnActivo();
        } else {
            QuitarTolosLosCheckActivos();
        }
    })

    var DejarTodosLosCheckEnActivo = function () {
        $('#tabla-recibos-por-sesion .agregarreciboalistadeimpresion').each(function () {
            $(this).prop("checked", true);
            //CalcularEfectivoCobrar($(this),"+");
            SumarORestarMensajes("+");
        });
    }
    var QuitarTolosLosCheckActivos = function () {
        $('#tabla-recibos-por-sesion .agregarreciboalistadeimpresion').each(function () {
            $(this).prop("checked", false);
            SumarORestarMensajes("-");
            //CalcularEfectivoCobrar($(this),"-");        
        });
    }


    function SumarORestarMensajes(signo) {
        var cantidadactual = parseInt($('#cantidad-mensajes-enviar').text());
        (signo == "+" ? cantidadactual++ : (cantidadactual > 0 ? cantidadactual-- : 0));
        (cantidadactual > 0 ? $('#cantidad-mensajes-enviar').parent().removeAttr('disabled') : $('#cantidad-mensajes-enviar').parent().attr('disabled', true));
        $('#cantidad-mensajes-enviar').text(cantidadactual)
    }


    $('#boton-enviar-mensajes').on('click', function () {
        var arreglo_recibos_imprimir = [];
        $('.agregarreciboalistadeimpresion').each(function () {
            var idrecibo = $(this).data('idrecibo');
            if ($(this).is(":checked")) {
                arreglo_recibos_imprimir.push({ "id": idrecibo });
            }
        });
        if (arreglo_recibos_imprimir.length > 0) {
            EnviarRecibosImprimir(arreglo_recibos_imprimir);
        } else {
            $.notify({ icon: "fa fa-times", message: "Información: Seleccione algún registro." }, { type: "info", z_index: 10000, delay: 5000 });
        }
    });

    var EnviarRecibosImprimir = function (datos) {
        if (!envioderecibosenproceso) {
            $('#boton-enviar-mensajes').button("loading");
            envioderecibosenproceso = true;
            $.post("ws/web/imprimirrecibosxsesion", { recibos: JSON.stringify(datos) }, function (result) {
                if (result.result) {
                    $.notify({ icon: "fa fa-times", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                } else {

                    $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
                }

                $('#boton-enviar-mensajes').button("reset");
                envioderecibosenproceso = false;
            })
        } else {
            $.notify({ icon: "fa fa-times", message: "Información:Se esta procesando el envio de sms, por favor espere" }, { type: "info", z_index: 10000, delay: 5000 });
        }
    }

    $('#textobusquedasesion').on('keyup', function () {
        var filter = $(this).val().toString().toUpperCase();
        $.each($('#sesiones-cajero .buscarsesionesporid'), function () {
            var coindicencia = $(this).data("busqueda").toString().toUpperCase().indexOf(filter);

            if (coindicencia > -1) {
                $(this).show();
            }
            else {
                $(this).hide();
            }
        });
    });

    $('#textobusquedarecibo').on('keyup', function () {
        var filter = $(this).val().toString().toUpperCase();
        $.each($('#tabla-recibos-por-sesion tbody .buscarreciboxnumero'), function () {
            var coindicencia = $(this).data("busqueda").toString().toUpperCase().indexOf(filter);

            if (coindicencia > -1) {
                $(this).show();
            }
            else {
                $(this).hide();
            }
        });
    });



    $('#boton-retornar-caja').on('click', function () {
        ContenidoCaja();
    })











    $('#boton-abrirmodalcerrarcaja').on('click', function () {
        $('#modal-cerrarcajaporusuario').modal("show");
        $("#form-cerrarcajaporusuario")[0].reset();
        $("#form-cerrarcajaporusuario").validate().resetForm();
        $("#form-cerrarcajaporusuario").find('div').removeClass('has-error');
    })

    $('#btn-cerrarcajadeusuario').on('click', function () {
        if (!cerrandocajausuariotransaccion) {
            cerrandocajausuariotransaccion = true;
            var boton = $(this).button('loading');

            var datos = { ip: '127.0.0.1', latitude: '14.6475812', longitude: '-90.5107137' };

            genericAjax("POST", "ws/web/cerrarcaja/" + uuidusuario, $('#form-cerrarcajaporusuario').serialize() + "&ip_cerro=" + datos.ip + "&latitud_cerro=" + datos.latitude + "&longitud_cerro=" + datos.longitude, function (result) {
                if (result.result) {
                    $.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });

                    socket.emit("cerrar_" + canalsocket, result.records.sessionappconnect);

                    MostrarBoletaCierreDeCaja(result.records);
                }
                else {
                    $.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
                }
                boton.button('reset');
                cerrandocajausuariotransaccion = false;
            });
            /*$.getJSON('//freegeoip.net/json/?callback=?', function(data) {
          

            });*/
        }
        else {
            $.notify({ icon: "fa fa-times", message: "Informacion : Aun se esta procesando la información anterior..." }, { type: "info", z_index: 10000, delay: 5000 });
        }
    });


    function MostrarBoletaCierreDeCaja(datos) {
        var modal = "#contenido-boleta-sesion-caja";
        $(modal + ' #fechaabrio').text("");
        $(modal + " #fechacerro").text("")
        $(modal + " #cantidadtransacciones").text("")
        $(modal + " #cantidadaccessos").text("")
        $(modal + " #efectivoabrio").text("")
        $(modal + " #efectivocerro").text("")
        $(modal + " #diferenciaefectivo").text("")
        $(modal + " #observacionesabrio").text("")
        $(modal + " #observacionescerro").text("")
        $(modal + " #estadosesion").html("");

        var resultado = datos;

        $(modal + ' #fechaabrio').text(resultado.fecha_hora_abrio);
        $(modal + " #fechacerro").text(resultado.fecha_hora_cerro)
        $(modal + " #cantidadtransacciones").text(resultado.no_transacciones)
        $(modal + " #cantidadaccessos").text(resultado.cantidad_accesos)
        $(modal + " #efectivoabrio").text(resultado.efectivo_abrio)
        $(modal + " #efectivocerro").text(resultado.efectivo_cerro)
        $(modal + " #diferenciaefectivo").text(resultado.diferencia)
        $(modal + " #observacionesabrio").text(resultado.observaciones_abrio)
        $(modal + " #observacionescerro").text(resultado.observaciones_cerro)

        $('#footer-contenido-cerrarcaja').hide();
        $('#contenido-ingreso-obseraciones').hide();
        $('#contenido-boleta-sesion-caja').show();
        $('#footer-contenido-imprimir-boletacaja').show();
    }

    $('#btn-imprimir-boleta').on('click', function () {
        html2canvas($('#contenido-boleta-sesion-caja'),
            {
                onrendered: function (canvas) {
                    var imagen = canvas.toDataURL()
                    var ventana = ventanaimpresionactiva = window.open('', 'imprimirboletacierredecaja');
                    var img = ventana.document.createElement("img");
                    img.setAttribute("src", imagen);
                    ventana.document.body.appendChild(img);

                    ventana.document.close();

                    ventana.focus();
                    setTimeout(function () {
                        ventana.window.print();
                    }, 300);
                }
            });
    });

    $('#btn-salir-boletacaja').on('click', function () {
        if (ventanaimpresionactiva) {
            ventanaimpresionactiva.close();

        }
        $("#modal-cerrarcajaporusuario").modal("hide");
        document.location.reload();

    })


    $("#hibernar").on('change', function (e) {
        genericAjax("GET", "ws/web/hibernarsesioncaja", false, function (result) {
            if (result) {
                jQuery.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                setTimeout(function () { $('#main-container').load('layouts/caja'); }, 500);
            }
            else {
                $(this).prop("checked", true);
                jQuery.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 500 });
            }
        });
    });


    $("#btn-cambiar-clave").on('click', function (e) {
        genericAjax("POST", "ws/web/cambiarclave", $("#form-cambiar-clave").serialize(), function (result) {
            if (result.result) {
                $("#form-cambiar-clave")[0].reset();
                $("#modal-cambiar-clave").modal('hide');
                jQuery.notify({ icon: "fa fa-check", message: result.message }, { type: "success", z_index: 10000, delay: 5000 });
                setTimeout(function () { $('#main-container').load('layouts/caja'); }, 500);
            }
            else {
                jQuery.notify({ icon: "fa fa-times", message: result.message }, { type: "danger", z_index: 10000, delay: 5000 });
            }
        });
        e.preventDefault();
    });

})

