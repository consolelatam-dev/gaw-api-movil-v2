function clearStorage() {
    sessionStorage.clear()
    localStorage.clear()
}

document.addEventListener("DOMContentLoaded", function() {    
    function capitalizeWord(word) {
        return word.charAt(0).toUpperCase() + word.slice(1);
    }
    
    function paintDate() {
        const currentDate = new Date();
        const currentDay = currentDate.getDate();
        const currentMonthName = currentDate.toLocaleDateString('es-ES', { month: 'long' });
        const currentYear = currentDate.getFullYear();
        const dateFormat = `${currentDay} de ${capitalizeWord(currentMonthName)} del ${currentYear}`;
        $(".section-icon-text__date").text(dateFormat);
    }
    
    function updateClock() {
        const currentDate = new Date();
        let hours = currentDate.getHours();
        let minutes = currentDate.getMinutes();
        let seconds = currentDate.getSeconds();
        let period = (hours >= 12) ? "PM" : "AM";
    
        hours = (hours > 12) ? hours - 12 : hours;
        hours = (hours == 0) ? 12 : hours;
    
        hours = (hours < 10) ? "0" + hours : hours;
        minutes = (minutes < 10) ? "0" + minutes : minutes;
        seconds = (seconds < 10) ? "0" + seconds : seconds;
    
        let formattedTime = `${hours}:${minutes}:${seconds} ${period}`;
        $(".section-icon-text__time").text(formattedTime);
    }
    
    function countAssists() {
        $(".section-icon-text__total-records").text("");
    
        let counter = 0;
        counter = $(".attendance-list__body tr").length;
        $(".section-icon-text__total-records").text(`Total de registros ${counter}`);
    }

    function cleanTable() {
        $(".attendance-list__header").empty();
        $(".attendance-list__body").empty();
    }

    function cleanInputCarnet() {
        $(".section-input__carnet").val("");
        document.querySelector(".section-input__carnet").focus();
    }
    
    function carnetExistsInTheTable(carnet) {
        let carnetExists = false;
    
        if($(".attendance-list__body tr").length <= 0) {
            return carnetExists;
        }
    
        $.each($(".attendance-list__body tr"), function() {
            if($(this).data('carnet') == carnet) {
                carnetExists = true;
                return;
            }
        });
    
        return carnetExists;
    }
    
    function selectCarnetInTheTable(carnet) {
        $.each($(".attendance-list__body tr"), function() {
            if($(this).data('carnet') == carnet) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    
        $(".section-input__carnet").val("");
        document.querySelector(".section-input__carnet").focus();
    }

    function showModalGreetingUser(userInformation) {
        let typeAssistance = $(".section-icon-text__type-assistance").data("typeassistance");
        let typeAssistanceText = "";
        let greetingUser = "";

        if(typeAssistance == 1) {
            greetingUser = userInformation.gender == 0 ? "Bienvenida" : "Bienvenido";
            typeAssistanceText = "Entrada";
            $(".modal-greeting-user__type-assistance-text").removeClass("red");
        } else if(typeAssistance == 2) {
            greetingUser = "Hasta luego";
            typeAssistanceText = "Salida";
            $(".modal-greeting-user__type-assistance-text").addClass("red");
        } else if(typeAssistance == 3) {
            greetingUser = "Hasta luego";
            typeAssistanceText = "Permiso";
            $(".modal-greeting-user__type-assistance-text").removeClass("red");
        }

        const fullName = userInformation.fullName;
        const image = userInformation.imagePath;

        $(".modal-greeting-user__type-assistance-text").text(typeAssistanceText);
        $(".modal-greeting-user__greeting-message").text(greetingUser);
        $(".modal-greeting-user__full-name").text(fullName);
        $(".modal-greeting-user__image").attr("src", image);


        const modalWelcomeUser = $("#modal-greeting-user");
        let instance = M.Modal.getInstance(modalWelcomeUser);
        instance.open();

        setTimeout(function() {
            instance.close();
            cleanInputCarnet();
        }, 1000);
    }

    function paintAttendanceTable(typeAssistance, rows) {
        if(typeAssistance == 1 || typeAssistance == 2) {
            let newRowHeaders = "<tr>";
            newRowHeaders += "<th>Identificación</th>";
            newRowHeaders += "<th>Fecha / Hora</th>";
            newRowHeaders += "<th>Tipo</th>";
            newRowHeaders += "</tr>";

            $(".attendance-list__header").append(newRowHeaders);

            $.each(rows, function(_, val) {
                let newRow = `<tr data-carnet="${val.carnet}">`;
                newRow += "<td>" + val.carnet + "</td>";
                newRow += "<td>" + val.datetime + "</td>";
                newRow += '<td><span class="badge">' + val.typeAssistance + '</span></td>';
                newRow += "</tr>";

                $('.attendance-list__body').prepend(newRow);
            });
        } else if(typeAssistance == 3) {
            let newRowHeaders = "<tr>";
            newRowHeaders += "<th>Identificación</th>";
            newRowHeaders += "<th>Fecha / Hora</th>";
            newRowHeaders += "<th>Motivo</th>";
            newRowHeaders += "<th>Tipo</th>";
            newRowHeaders += "</tr>";
            
            $(".attendance-list__header").append(newRowHeaders);

            $.each(rows, function(_, val) {
                let newRow = `<tr data-carnet="${val.carnet}">`;
                newRow += "<td>" + val.carnet + "</td>";
                newRow += "<td>" + val.datetime + "</td>";
                newRow += "<td>" + val.reason + "</td>";
                newRow += '<td><span class="badge">' + val.typeAssistance + '</span></td>';
                newRow += "</tr>";

                $('.attendance-list__body').prepend(newRow);
            });
        }
    }

    function fillAttendanceTable() {
        let typeAssistance = $(".section-icon-text__type-assistance").data("typeassistance");
        let filter = { "typeAssistance": typeAssistance };

        $.ajax({
            url: "crud/asistencias",
            type: "GET",
            data: filter,
            dataType: "json",
            success: function(response) {
                cleanTable();
                cleanInputCarnet();

                if(!response.result) {
                    countAssists();

                    M.toast({
                        html: "Ha ocurrido un error al obtener el listado de asistencias, recarga la página",
                        classes: "red lighten-1",
                        displayLength: 2000,
                    });
                    return;
                }

                if(response.records.length <= 0) {
                    countAssists();
                    return;
                }

                paintAttendanceTable(typeAssistance, response.records);
                countAssists();
            },
            error: function(xhr, _, __) {
                let message = "Por el momento no es posible acceder al sistema";

                cleanInputCarnet();
                cleanTable();
    
                if(xhr.status == 404) {
                    message = xhr.responseJSON.message;
                    M.toast({
                        html: message,
                        classes: "red lighten-1",
                        displayLength: 2000,
                    });
                    countAssists();
                    return;
                }
    
                M.toast({
                    html: message,
                    classes: "red lighten-1",
                    displayLength: 2000,
                });
                countAssists();
            }
        });
    }
    
    function storeAttendance(carnet, reason) {
        const currentDate = new Date();
        let day = currentDate.getDate();
        let month = currentDate.getMonth() + 1;
        let year = currentDate.getFullYear();
        let hours = currentDate.getHours();
        let minutes = currentDate.getMinutes(); 
        let seconds = currentDate.getSeconds();
    
        day = (day < 10) ? "0" + day : day;
        month = (month < 10) ? "0" + month : month;
        hours = (hours < 10) ? "0" + hours : hours;
        minutes = (minutes < 10) ? "0" + minutes : minutes;
        seconds = (seconds < 10) ? "0" + seconds : seconds;
    
        let datetimeFormatted = `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
        let typeAssistance = $(".section-icon-text__type-assistance").data("typeassistance");
        const attendance = {
            "carnet": carnet,
            "registrationDatetime": datetimeFormatted,
            "typeAssistance": typeAssistance,
            "reason": reason,
        };
    
        $.ajax({
            url: "crud/asistencias",
            type: "POST",
            data: attendance,
            success: function(response) {
                if(!response.result) {
                    M.toast({
                        html: "Ha ocurrido un error al registrar la asistencia, inténtalo de nuevo",
                        classes: "red lighten-1",
                        displayLength: 2000,
                    });
                    return;
                }

                showModalGreetingUser(response.records);
                fillAttendanceTable();

                M.toast({
                    html: response.message,
                    classes: "green darken-1",
                    displayLength: 2000,
                });
            },
            error: function(xhr, _, __) {
                let message = "Por el momento no es posible acceder al sistema";
    
                if(xhr.status == 404) {
                    message = xhr.responseJSON.message;
                    M.toast({
                        html: message,
                        classes: "red lighten-1",
                        displayLength: 2000,
                    });
    
                    $(".section-input__carnet").val("");
                    document.querySelector(".section-input__carnet").focus();
                    return;
                }
    
                M.toast({
                    html: message,
                    classes: "red lighten-1",
                    displayLength: 2000,
                });
    
                $(".section-input__carnet").val("");
                document.querySelector(".section-input__carnet").focus();
            }
        });
    }
    
    function firstPageLoad() {
        // Inicializacion componentes de material
        $(".dropdown-trigger").dropdown();
        $('.fixed-action-btn').floatingActionButton();
        $('select').formSelect();

        const modalWindows = $(".modal");
        M.Modal.init(modalWindows, {
            onCloseEnd: function() {
                $(".modal-permission-reason__textarea").val("");
                cleanInputCarnet();
            }
        });
        // Fin inicializacion componentes de material
    
        paintDate();
        updateClock();
        countAssists();
        cleanInputCarnet();
        fillAttendanceTable();
    }
    
    $(".section-select-types-assistance__select").on("change", function(event) {
        const typesOfAssistance = {
            1: "Entrada",
            2: "Salida",
            3: "Permiso",
        };
    
        const selectedTypeOfAssistance = $(this).val();
        $(".section-icon-text__type-assistance").data("typeassistance", selectedTypeOfAssistance);
        $(".section-icon-text__type-assistance").text(typesOfAssistance[selectedTypeOfAssistance]);
        
        $(".section-input__carnet").val("");
        document.querySelector(".section-input__carnet").focus();
        fillAttendanceTable();
    });
    
    $(".section-input__form").on("submit", function(event) {
        event.preventDefault();
    });

    $(".modal-permission-reason__form").on("submit", function(event) {
        event.preventDefault();
    });

    $(".modal-permission-reason__accept-button").on("click", function(event) {
        const carnet = $(".section-input__carnet").val();
        let reason = $(".modal-permission-reason__textarea").val();

        reason = (reason == null || reason.trim() == "") ? "El motivo del permiso no ha sido indicado" : reason;

        $(".modal-permission-reason__textarea").val("");
        const modalPermissionReasonEl = $("#modal-permission-reason");
        let instance = M.Modal.getInstance(modalPermissionReasonEl);
        instance.close();
        storeAttendance(carnet, reason);
    });
    
    $(".section-input__carnet").on("keyup", function(event) {
        if(event.key == undefined || event.key == null) {
            return;
        }
    
        if(event.key.toLowerCase() != "enter") {
            return;
        }
    
        let carnet = $(this).val();
    
        if(carnet == null || carnet.trim() == "") {
            $(".attendance-list__body tr").show();
            return;
        }
    
        carnet = carnet.trim();
        carnet = carnet.replace(/\s+/g, '');
    
        if(carnetExistsInTheTable(carnet)) {
            selectCarnetInTheTable(carnet);
            return;
        }

        let typeAssistance = $(".section-icon-text__type-assistance").data("typeassistance");

        if(typeAssistance == 1 || typeAssistance == 2) {
            storeAttendance(carnet, "");
        } else if(typeAssistance == 3) {
            const modalPermissionReasonEl = $("#modal-permission-reason");
            let instance = M.Modal.getInstance(modalPermissionReasonEl);
            instance.open();
            $(".modal-permission-reason__textarea").val("");
            document.querySelector(".modal-permission-reason__textarea").focus();
        }
    });

    
    firstPageLoad();
    setInterval(updateClock, 1000);
});
