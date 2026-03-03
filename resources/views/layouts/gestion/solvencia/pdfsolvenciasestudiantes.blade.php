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

            body {
                box-sizing: border-box;
                font-family: 'OpenSans', sans-serif;
                color: #646464;
            }

            .card {
                margin: 20px;
            }

            .header,
            .content {
                padding: 20px;
                border: 1px solid #ddd;
            }

            .header {
                font-size: 16px;
                border-bottom: none;
            }

            .header,
            .barcode {
                line-height: 1;
            }

            .aligned {
                display: inline-block;
                vertical-align: middle;
            }

            .header .icon,
            .barcode .icon {
                margin-right: 5px;
            }

            .content h1 {
                text-align: center;
                padding: 0;
                margin: 0;
            }

            .details {
                width: 100%;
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

            .content h1 {
                color: #000000;
            }
        </style>
    </head>
    <body>
        @foreach($solvencias as $index => $solvencia)
        @if($index > 0 && $index % 3 == 0)
            <div style="page-break-before: always;"></div>
        @endif
        @php $esSolvente = isset($solvencia['esta_solvente']) ? $solvencia['esta_solvente'] : true; @endphp
        <div class="card">
            <div class="header">
                @if($esSolvente)
                    <img class="icon aligned" src="images/check.png" width="20" height="20">
                @else
                    <span class="aligned" style="color: #000000; font-weight: bold; font-size: 20px;">X</span>
                @endif
                <span class="aligned">{{$solvencia['nombre_mes_solvencia']}}</span>
            </div>
            <div class="content">
                <h1>{{ $esSolvente ? 'SOLVENTE' : 'NO SOLVENTE' }}</h1>
                <div class="details">
                    <div class="left">
                        <p>{{$solvencia['nombre_estudiante']}}</p>
                        <p>{{$solvencia['grado']}}</p>
                        <p class="barcode">
                            <img class="icon aligned" src="images/barcode.png" width="20" height="20">
                            <span class="aligned">{{$solvencia['carnet']}}</span>
                        </p>
                    </div>
                    <div class="right">
                        <p>Generado por <span class="highlight">{{Auth::user()->first_name}}{{Auth::user()->last_name}}</span></p>
                        <p class="highlight"><?php echo Date('Y-m-d H:i:s') ?></p>
                    </div>
                    <div class="both"></div>
                </div>
            </div>
        </div>
        @endforeach
    </body>
</html>