 <div><span>Establecimiento</span>{{ Session::get('datosestablecimiento')['establecimiento']}}</div>
<div><span>Direccion</span>{{ Session::get('datosestablecimiento')['direccion']}}</div>
<div><span>Director</span> {{Session::get('datosestablecimiento')['nombre']}}</div>
<div><span>Email</span>{{ Session::get('datosestablecimiento')['correo']}}</div>
<div><span>Telefono</span>{{Session::get('datosestablecimiento')['telefono']}}</div>
<div><span>Url</span><a>{{ Session::get('datosestablecimiento')['pagina']}}</a></div>