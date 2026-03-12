<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Solvencias</title>
        <style>
            @font-face {
                font-family: 'OpenSans';
                src: url('assets/fonts/OpenSans-Regular.ttf') format('truetype');
            }

            @page {
                margin: 85px 20px 10px 20px;
            }

            body {
                margin: 0;
                padding: 0;
                font-family: 'OpenSans', sans-serif;
                color: #646464;
            }

            .card {
                page-break-inside: avoid;
                padding: 0;
            }

            .header {
                padding: 20px 30px;
                border: 2px solid #ddd;
                border-bottom: none;
                font-size: 28px;
                line-height: 1;
            }

            .content {
                padding: 25px 30px;
                border: 2px solid #ddd;
            }

            .aligned {
                display: inline-block;
                vertical-align: middle;
            }

            .header .icon {
                margin-right: 8px;
            }

            .barcode .icon {
                margin-right: 8px;
            }

            .barcode {
                line-height: 1;
            }

            .content h1 {
                text-align: center;
                padding: 25px 0;
                margin: 0;
                font-size: 48px;
                color: #000000;
                letter-spacing: 8px;
            }

            .details {
                width: 100%;
            }

            .details p {
                font-size: 20px;
                margin: 12px 0;
            }

            .left {
                float: left;
                width: 50%;
            }

            .right {
                float: left;
                width: 50%;
                padding-left: 32px;
            }

            .both {
                clear: both;
            }

            .highlight {
                color: #999999;
            }
        </style>
    </head>
    <body>
        @foreach($solvencias as $index => $solvencia)
        @php $esSolvente = isset($solvencia['esta_solvente']) ? $solvencia['esta_solvente'] : true; @endphp
        <div class="card" @if($index > 0) style="page-break-before: always;" @endif>
            <div class="header">
                @if($esSolvente)
                    <img class="icon aligned" src="images/check.png" width="28" height="28">
                @else
                    <span class="aligned" style="color: #000000; font-weight: bold; font-size: 28px;">X</span>
                @endif
                <span class="aligned">{{$solvencia['nombre_mes_solvencia']}}</span>
            </div>
            <div class="content">
                <h1>{{ $esSolvente ? 'S O L V E N T E' : 'NO SOLVENTE' }}</h1>
                <div class="details">
                    <div class="left">
                        <p>{{$solvencia['nombre_estudiante']}}</p>
                        <p>{{$solvencia['grado']}}</p>
                        <p class="barcode">
                            <img class="icon aligned" src="images/barcode.png" width="28" height="28">
                            <span class="aligned">{{$solvencia['carnet']}}</span>
                        </p>
                    </div>
                    <div class="right">
                        <p>Generado por <span class="highlight">{{Auth::user()->first_name}} {{Auth::user()->last_name}}</span></p>
                        <p class="highlight"><?php echo Date('Y-m-d H:i:s') ?></p>
                    </div>
                    <div class="both"></div>
                </div>
            </div>
        </div>
        @endforeach
    </body>
</html>
