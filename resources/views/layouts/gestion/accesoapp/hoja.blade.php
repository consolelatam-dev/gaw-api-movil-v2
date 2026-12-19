<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <title>Códigos para la app</title>
        <style>
            @page { margin: 26px 30px; }
            body { margin: 0; font-family: Helvetica, sans-serif; font-size: 12px; color: #222; }
            .titulo { height: 24px; font-size: 11px; color: #666; }
            table { width: 100%; border-collapse: collapse; table-layout: fixed; }
            td { width: 50%; padding: 0; border: 1px dashed #999; vertical-align: top; }
            .papel { height: 168px; padding: 10px 16px; overflow: hidden; }
            .nombre { font-size: 15px; font-weight: bold; }
            .codigo { margin: 7px 0 6px; font-family: Courier, monospace; font-size: 28px; font-weight: bold; letter-spacing: 2px; }
            .nota { padding-top: 60px; text-align: center; color: #888; }
            .salto { page-break-before: always; }
        </style>
    </head>
    <body>
        @foreach ($paginas as $numero => $filas)
            <div class="titulo @if ($numero > 0) salto @endif">
                {{ $titulo }}. Generada el {{ date('d/m/Y') }}. Entrega cada papel solo a su dueño.
            </div>
            <table>
                @foreach ($filas as $fila)
                    <tr>
                        @foreach ($fila as $papel)
                            <td>
                                <div class="papel">
                                    @if (isset($papel['codigo']))
                                        <div>{{ $colegio }}</div>
                                        <div class="nombre">{{ $papel['nombre'] }}</div>
                                        <div>{{ $papel['detalle'] }}</div>
                                        <div class="codigo">{{ $papel['codigo'] }}</div>
                                        <div>1. Abre la app y escribe el código del colegio: <b>{{ $codigoDelColegio }}</b></div>
                                        <div>2. Toca "Activar mi cuenta con un código".</div>
                                        <div>3. Escribe el código de este papel.</div>
                                        <div>Sirve una vez, hasta el {{ $vence }}. No lo compartas.</div>
                                    @elseif ($papel)
                                        <div class="nota">{{ $papel['nombre'] }}<br>{{ $papel['nota'] }}</div>
                                    @endif
                                </div>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </table>
        @endforeach
    </body>
</html>
