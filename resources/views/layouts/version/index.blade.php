<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>GAW | Versión</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="shortcut icon" href="{{ asset('assets/img/favicons/favicon.png') }}">
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; color: #333; text-align: center; padding-top: 15vh; }
        .numero { font-size: 48px; margin: 10px 0; }
        .commit { display: inline-block; background: #44b4a6; color: #fff; border-radius: 4px; padding: 4px 12px; font-family: monospace; }
    </style>
</head>

<body>
    <h1>GAW</h1>
    <p>Versión publicada</p>
    <p class="numero">{{ $version }}</p>
    <p>Commit: <span class="commit">{{ $commit ?: 'No disponible' }}</span></p>
</body>

</html>
