/**
 * Las pestañas Notas y Solvencia del Inicio del alumno (W-15). Las faltas llegan en la misma respuesta (W-16). El servidor decide el ciclo, el bloqueo y el promedio; aquí solo
 * se muestran.
 *
 * alCargar(respuesta)  llegaron las notas de un ciclo
 */
function crearNotasDelAlumno(alCargar) {
    const NOTA_MINIMA = 60;
    const FASES = ["Fase I", "Fase II", "Fase III", "Fase IV"];
    const GRUPOS = [
        { id: "vencidos", nombre: "Vencido", icono: "fa fa-remove text-danger" },
        { id: "por_vencer", nombre: "Por vencer", icono: "fa fa-clock-o text-muted" },
        { id: "pagados", nombre: "Pagado", icono: "fa fa-check text-success" },
    ];
    // Cada pedido lleva un número: si se elige otro ciclo antes de que responda, la respuesta vieja se descarta
    let ultimoPedido = 0;

    function avisar(lugar, texto) {
        $(lugar).text(texto || "").prop("hidden", !texto);
    }

    /** Sin ciclo, el servidor elige en cuál abrir. */
    function mostrar(ciclo, semestre) {
        const pedido = ++ultimoPedido;
        $("#mis-notas-tabla, #mis-notas-fases, #mis-notas-mensaje, #mi-solvencia, #mis-faltas-tabla, #mis-faltas-mensaje, .mis-notas-error").prop("hidden", true);
        avisar(".mis-notas-aviso", "Cargando...");
        $.ajax({ url: "ws/web/notas-alumno", data: ciclo ? { ciclo: ciclo, semestre: semestre } : {}, dataType: "json" }).done(function(respuesta) {
            if(pedido !== ultimoPedido) return;
            const sinCiclos = respuesta.ciclos.length === 0;
            avisar(".mis-notas-aviso", sinCiclos ? "Todavía no tienes una inscripción." : null);
            if(sinCiclos) return;
            pintarFiltros(respuesta);
            pintarNotas(respuesta);
            pintarSolvencia(respuesta);
            alCargar(respuesta);
        }).fail(function(error) {
            if(pedido !== ultimoPedido) return;
            avisar(".mis-notas-aviso", null);
            mostrarErrorConReintento(".mis-notas-error", mensajeDeError(error, "No se pudieron cargar tus notas, pagos y faltas. Revisa tu conexión e intenta de nuevo."), function() {
                mostrar(ciclo, semestre);
            });
        });
    }

    function pintarFiltros(respuesta) {
        $("#ciclo_id").empty().append(respuesta.ciclos.map(function(uno) {
            return $("<option></option>", { value: uno.id, text: uno.ciclo });
        })).val(respuesta.ciclo_id).trigger("change.select2");
        $("#mis-notas-semestres").prop("hidden", !respuesta.semestral);
        $('input[name="semestre"][value="' + respuesta.semestre + '"]').prop("checked", true);
    }

    // ---------- Notas

    function pintarNotas(respuesta) {
        $("#mis-notas-titulo").text("Notas: " + respuesta.grado + ", " + respuesta.ciclo);
        if(respuesta.bloqueadas) {
            avisar("#mis-notas-mensaje", "Tus notas de " + respuesta.ciclo + " están bloqueadas porque hay un pago vencido. Habla con tu encargado o con secretaría.");
            return;
        }
        if(respuesta.cursos.length === 0) {
            avisar("#mis-notas-mensaje", "Todavía no tienes cursos en este ciclo.");
            return;
        }
        const titulos = [];
        for(let unidad = 1; unidad <= respuesta.unidades; unidad++) titulos.push("Nota " + unidad);
        const especiales = respuesta.cursos.filter(function(curso) { return curso.especial; });
        const normales = respuesta.cursos.filter(function(curso) { return !curso.especial; });
        pintarTabla("#mis-notas-tabla", titulos.concat("Promedio"), normales, function(curso) {
            return curso.notas.map(celdaDeNota).concat(celdaDePromedio(curso, respuesta.unidades));
        });
        pintarTabla("#mis-notas-fases", FASES, especiales, function(curso) {
            return curso.notas.map(celdaDeFase);
        });
    }

    /** Sin cursos, la tabla no se muestra. */
    function pintarTabla(lugar, titulos, cursos, celdas) {
        $(lugar + " thead").empty().append($("<tr></tr>").append(["No.", "Curso"].concat(titulos).map(columna)));
        $(lugar + " tbody").empty().append(cursos.map(function(curso, i) {
            return filaDeCurso(curso, i + 1, celdas(curso));
        }));
        $(lugar).prop("hidden", cursos.length === 0);
    }

    function columna(texto) {
        return $("<th></th>", { "class": "text-center", scope: "col", text: texto });
    }

    function celdaDePromedio(curso, unidades) {
        const promedio = celdaDeNota(curso.promedio);
        if(curso.con_nota > 0 && curso.con_nota < unidades) {
            promedio.append($("<small></small>", { "class": "text-muted", text: curso.con_nota + " de " + unidades + " unidades" }));
        }
        return promedio;
    }

    function filaDeCurso(curso, numero, celdas) {
        return $("<tr></tr>").append(
            $("<td></td>", { text: numero }),
            // En un teléfono, la tabla no parte los textos: un nombre largo dejaría las notas fuera de la pantalla
            $("<td></td>", { style: "white-space: normal;", text: curso.nombre }),
            celdas
        );
    }

    /** Una nota vacía no es un 0: el docente todavía no la puso. */
    function celdaDeNota(nota) {
        if(nota === null) return $("<td></td>", { "class": "text-muted", text: "Sin nota" });
        return $("<td></td>").append($("<h3></h3>", { style: "color: " + (nota < NOTA_MINIMA ? "#d26a5c" : "#34a263"), text: nota }));
    }

    /** Una fase no va en rojo ni en verde: un 15 de 15 no es una nota perdida. */
    function celdaDeFase(nota) {
        if(nota === null) return celdaDeNota(null);
        return $("<td></td>").append($("<h3></h3>", { text: nota }));
    }

    // ---------- Solvencia

    /** Dice "al día" y no "no debes nada": gaw puede no haber creado todavía un cobro. */
    function pintarSolvencia(respuesta) {
        const solvencia = respuesta.solvencia;
        const debe = solvencia.vencidos.length > 0;
        $("#mi-solvencia-titulo").text("Pagos de " + respuesta.ciclo);
        $("#mi-solvencia").empty().append(
            $("<div></div>", {
                "class": "alert " + (debe ? "alert-warning" : "alert-success"),
                text: debe ? "Hay pagos vencidos. Habla con tu encargado o con secretaría." : "Estás al día.",
            }),
            $("<div></div>", { "class": "row" }).append(GRUPOS.map(function(grupo) {
                return columnaDeCobros(grupo, solvencia[grupo.id]);
            }))
        ).prop("hidden", false);
    }

    function columnaDeCobros(grupo, cobros) {
        const lista = $("<ul></ul>", { "class": "list-unstyled" }).append(cobros.map(function(cobro) {
            const fecha = grupo.id === "pagados" ? null : cobro.vence ? "Fecha límite: " + cobro.vence : "Sin fecha";
            return $("<li></li>", { "class": "push-5" }).append(
                $("<i></i>", { "class": grupo.icono, "aria-hidden": "true" }), " ",
                document.createTextNode(cobro.nombre),
                fecha ? $("<div></div>", { "class": "text-muted font-s13", text: fecha }) : null
            );
        }));
        return $("<div></div>", { "class": "col-sm-4" }).append(
            $("<h4></h4>", { "class": "push-10", text: grupo.nombre + " (" + cobros.length + ")" }),
            cobros.length === 0 ? $("<p></p>", { "class": "text-muted", text: "Ninguno" }) : lista
        );
    }

    return { mostrar: mostrar };
}
