<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>{{ Session::get('datosestablecimiento')['piepagina']}}</title>

    <meta name="description" content="{{ Session::get('datosestablecimiento')['establecimiento']}}">
    <meta name="author" content="gwlb">
    <meta name="robots" content="noindex, nofollow">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
        

    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 80px;
            background-color: #f5f7fa;
        }

        #loading {
            display: none;
        }

        #result {
            display: none;
        }

        .check {
            font-size: 60px;
            color: green;
        }

        img {
            margin-top: 20px;
            width: 180px;
            border-radius: 10px;
        }

        .attendance-card {
            width: 280px;
            margin: 30px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            padding: 20px;
            text-align: center;
            border: 3px solid transparent;
            animation: fadeIn 0.5s ease-in-out;
        }

        .photo-container img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 15px;
        }

        .info-container h3 {
            margin: 0;
            font-weight: bold;
        }

        .check-icon {
            font-size: 48px;
            color: #1bb300;
            margin-top: 10px;
        }

        /* Estado éxito */
        .attendance-card.success {
            border-color: #28a745;
            animation: successPulse 1s ease-in-out;
        }

        /* Estado fallido */
        .attendance-card.failed {
            border-color: #ffc107;
            animation: successPulse 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Animación del borde */
        @keyframes successPulse {
            0% {
                box-shadow: 0 0 0 rgba(40,167,69,0.6);
            }
            50% {
                box-shadow: 0 0 25px rgba(40,167,69,0.8);
            }
            100% {
                box-shadow: 0 0 0 rgba(40,167,69,0.6);
            }
        }
    </style>

    <script>
        const ASSET_URL = "{{ asset('/') }}";
    </script>
    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="{{ asset('app/js/asistencias/attendance.js') }}"></script>
</head>
    <body data-carnet="{{ $carnet }}">
    <!-- <audio id="success-sound" preload="auto">
        <source src="{{ asset('sounds/success.mp3') }}" type="audio/mpeg">
    </audio> -->

    <h2 id="title">Registro de Asistencia</h2>
    <div id="loading">
        <p>Registrando asistencia...</p>
        <img src="https://i.imgur.com/llF5iyg.gif" width="60">
    </div>

    <div id="attendance-card" class="attendance-card" style="display:none">

        <div class="photo-container">
            <img id="photo" src="" alt="Foto">
        </div>

        <div class="info-container">
            <h3 id="fullName"></h3>
            <h3 id="date"></h3>
            <div id="check" class="check-icon">✔</div>
        </div>

    </div>
        
    </body>
</html>
