$(document).ready(function () {

    

    let carnet = document.body.dataset.carnet;

    $('#loading').show();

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
    const attendance = {
        "carnet": carnet,
        "typeAssistance": 1,
        "registrationDatetime": datetimeFormatted
    };

    $.ajax({
        url: "store",
        type: "POST",
        dataType: "json",
        data: attendance,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            $('#loading').hide();
            if(response.result){
                let records = response.records;
                $('#title').text(response.message);
                $('#fullName').text(records.fullName);
                $('#photo').attr('src', ASSET_URL + records.imagePath);
                $('#date').text(datetimeFormatted);

                $('#attendance-card')
                    .addClass('success')
                    .fadeIn();

                // 🔔 Reproducir sonido
                //document.getElementById('success-sound').play();

                // ⏱️ Ocultar texto después de 3 segundos
                setTimeout(() => {
                    $('#check').fadeOut();
                }, 3000);
            } else {
                $('#title').text(response.message);
                if(response.records && 
                    response.records.assistance_already_registered !== undefined
                    && response.records.assistance_already_registered){
                    $('#photo').attr('src', ASSET_URL + "images/happy.png");
                } else {
                    $('#photo').attr('src', ASSET_URL + "images/sad-face.png");
                }
                

                $('#attendance-card')
                    .addClass('failed')
                    .fadeIn();
                $('#check').hide();
            }

            $('#result').fadeIn();
        },
        error: function (error) {
            $('#loading').hide();
            let response = error.responseJSON;
            console.error(response);
            if(response.message && 
                response.message !== undefined
                && response.message != ""){
                    $('#title').text(response.message);            
            } else {
                $('#title').text("Ocurrio un error inesperado, por favor contacte al administrador."); 
            }

            $('#photo').attr('src', ASSET_URL + "images/sad-face.png");
            $('#attendance-card')
                .addClass('failed')
                .fadeIn();
            $('#check').hide();
        }
    });

});