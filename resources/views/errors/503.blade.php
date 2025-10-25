<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sitio en mantenimiento</title>

    <link rel="preload" as="font" href="{{ asset('fonts/opensans/OpenSans-Regular.woff2') }}" type="font/woff2" crossorigin>
    <link rel="preload" as="font" href="{{ asset('fonts/opensans/OpenSans-ExtraBold.woff2') }}" type="font/woff2" crossorigin>

    <style>
      @font-face {
        font-family: 'Open Sans';
        src: url('{{ asset('fonts/opensans/OpenSans-Regular.woff2') }}') format('woff2'),
             url('{{ asset('fonts/opensans/OpenSans-Regular.woff') }}') format('woff');
        font-weight: 400;
        font-style: normal;
        font-display: swap;
      }

      @font-face {
        font-family: 'Open Sans';
        src: url('{{ asset('fonts/opensans/OpenSans-SemiBold.woff2') }}') format('woff2'),
             url('{{ asset('fonts/opensans/OpenSans-SemiBold.woff') }}') format('woff');
        font-weight: 600;
        font-style: normal;
        font-display: swap;
      }

      @font-face {
        font-family: 'Open Sans';
        src: url('{{ asset('fonts/opensans/OpenSans-Bold.woff2') }}') format('woff2'),
             url('{{ asset('fonts/opensans/OpenSans-Bold.woff') }}') format('woff');
        font-weight: 700;
        font-style: normal;
        font-display: swap;
      }

      @font-face {
        font-family: 'Open Sans';
        src: url('{{ asset('fonts/opensans/OpenSans-ExtraBold.woff2') }}') format('woff2'),
             url('{{ asset('fonts/opensans/OpenSans-ExtraBold.woff') }}') format('woff');
        font-weight: 800;
        font-style: normal;
        font-display: swap;
      }

      :root{
        --primary:#003333;
        --accent:#006699;
        --muted:#555555;
      }

      *{margin:0; padding:0; box-sizing:border-box;}
      html,body{height:100%;}

      body{
        background:#ffffff;
        color:var(--primary);
        display:flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        text-align:center;
        padding:2.5rem 1.5rem;
        line-height:1.5;
        font-family:"Open Sans", Arial, Helvetica, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
      }

      img{
        max-width:880px;
        width:100%;
        height:auto;
        display:block;
        margin:0 auto 2.4rem auto;
      }

      h1{
        font-family:"Open Sans", Arial, Helvetica, sans-serif;
        font-weight:800;
        font-size: clamp(22px, 3vw, 34px);
        letter-spacing:-0.3px;
        margin-bottom:0.7rem;
        color:var(--primary);
        text-transform:none;
      }

      p{
        font-family:"Open Sans", Arial, Helvetica, sans-serif;
        font-size: clamp(13px, 1.45vw, 16px);
        color:var(--muted);
        max-width:60ch;
        margin:0 auto 1rem;
        font-weight:300;
      }

      p.support{
        margin-top:1.6rem;
        font-weight:400;
      }

      p.support a{
        color: var(--accent);
        font-weight:600;
        text-decoration:none;
      }

      p.support a:hover{
        text-decoration:underline;
      }
    </style>
  </head>

  <body>

    <img src="{{ asset('images/maintenance.webp') }}" alt="Sitio en mantenimiento">

    <h1>Sitio en mantenimiento</h1>

    <p>
      El sistema se encuentra temporalmente fuera de servicio debido a tareas de mantenimiento.
      Estamos trabajando para restablecer el acceso lo antes posible.
      Agradecemos su comprensión.
    </p>

    <p class="support">
      ¿Necesitas ayuda? Contáctanos en 
      <a href="mailto:xecasoft@gmail.com">xecasoft@gmail.com</a>
    </p>

  </body>
</html>
