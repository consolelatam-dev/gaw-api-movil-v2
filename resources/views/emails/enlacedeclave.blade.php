<div style="max-width:480px;margin:0 auto;padding:24px;font-family:Arial, sans-serif;font-size:16px;color:#333333">
    <p style="font-size:20px;font-weight:bold">{{ $colegio }}</p>
    <p>Recibimos un pedido para elegir una contraseña nueva en tu cuenta.</p>
    <p style="margin:24px 0">
        <a href="{{ $enlace }}" style="background:#5c90d2;color:#ffffff;padding:12px 20px;text-decoration:none">Elegir mi contraseña</a>
    </p>
    <p>El enlace vence en 1 hora y sirve una sola vez.</p>
    <p>Si no lo pediste, no hagas nada: tu contraseña sigue igual.</p>
    <p style="font-size:13px;color:#777777">Si el botón no abre, copia esta dirección en el navegador:<br>{{ $enlace }}</p>
</div>
