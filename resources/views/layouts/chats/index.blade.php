<link rel="stylesheet" href="{{ asset('assets/css/pantallas-app.css') }}?version={{ config('version.numero') }}">
<div class="app-chats" id="chats" data-ciclo="{{ $ciclo }}" data-hoy="{{ $hoy }}">
    <div class="app-chats-lado">
        <section class="app-chats-parte" id="chats-vista-lista" aria-label="Lista de chats">
            <div class="app-chats-cabecera">
                <h1 class="app-chats-titulo">Chats</h1>
                <button class="btn btn-sm btn-success" type="button" id="chats-nuevo"><i class="fa fa-pencil"></i> Nuevo mensaje</button>
            </div>
            <div class="app-chats-deslizar" id="chats-deslizar">
                <div class="alert alert-warning" id="chats-error" role="alert" hidden>
                    <span></span> <button class="btn btn-xs btn-default" type="button">Reintentar</button>
                </div>
                <p class="app-chats-aviso" id="chats-aviso" role="status"></p>
                <div id="chats-lista"></div>
                <button class="btn btn-default btn-block" type="button" id="chats-anteriores" hidden>Ver anteriores</button>
            </div>
        </section>

        <section class="app-chats-parte" id="chats-vista-contactos" aria-label="Nuevo mensaje" hidden>
            <div class="app-chats-cabecera">
                <button class="app-chats-volver" type="button" id="contactos-volver" aria-label="Volver a la lista"><i class="fa fa-arrow-left"></i></button>
                <h2 class="app-chats-titulo">¿A quién le escribes?</h2>
            </div>
            @if ($esDocente)
            <div class="app-chats-elegir" id="contactos-elegir" hidden>
                <label for="contactos-clase">Clase</label>
                <select class="form-control" id="contactos-clase"></select>
            </div>
            @endif
            <div class="app-chats-deslizar">
                <div class="alert alert-warning" id="contactos-error" role="alert" hidden>
                    <span></span> <button class="btn btn-xs btn-default" type="button">Reintentar</button>
                </div>
                <p class="app-chats-aviso" id="contactos-aviso" role="status"></p>
                <div id="contactos-lista"></div>
            </div>
        </section>
    </div>

    <div class="app-chats-vacia" id="chats-vacia">
        @include('icono-chats', ['relleno' => false])
        <p>Elige una conversación para leerla.</p>
    </div>

    <section class="app-chats-parte app-chats-conversacion" id="chats-vista-conversacion" aria-label="Conversación" hidden>
        <div class="app-chats-cabecera">
            <button class="app-chats-volver" type="button" id="conversacion-volver" aria-label="Volver a la lista"><i class="fa fa-arrow-left"></i></button>
            <span class="app-chats-iniciales" id="conversacion-iniciales" aria-hidden="true"></span>
            <div class="app-chats-quien">
                <h2 class="app-chats-titulo" id="conversacion-con"></h2>
                <div class="app-chats-curso" id="conversacion-curso"></div>
            </div>
        </div>
        <p class="app-chats-revision">La administración del colegio puede revisar esta conversación.</p>
        <div class="alert alert-warning" id="conversacion-error" role="alert" hidden>
            <span></span> <button class="btn btn-xs btn-default" type="button">Reintentar</button>
        </div>
        <div class="app-chats-caja" id="conversacion-caja" tabindex="0" role="region" aria-label="Mensajes de la conversación">
            <div class="text-center"><button class="btn btn-xs btn-default" type="button" id="conversacion-anteriores" hidden>Ver anteriores</button></div>
            <div class="app-chat-aviso" id="conversacion-estado" role="status"></div>
            <div class="app-chat-mensajes" id="conversacion-mensajes"></div>
            <div class="app-chat-mensajes" id="conversacion-envios"></div>
        </div>
        <div class="app-chats-escribir">
            <button class="btn btn-sm btn-primary app-chat-nuevos" type="button" id="conversacion-nuevos" hidden><i class="fa fa-arrow-down"></i> Mensajes nuevos</button>
            <div class="app-chats-cerrada" id="conversacion-solo-lectura" hidden>Solo lectura: el curso terminó, cambió de docente o el alumno ya no está inscrito. Ya no se puede escribir aquí.</div>
            <div id="conversacion-escribir">
                <div class="text-danger" id="conversacion-falla" role="alert"></div>
                <div class="app-chats-cuadro">
                    <textarea id="conversacion-texto" rows="1" data-maximo="{{ $maximo }}" placeholder="Escribe un mensaje" aria-label="Escribe un mensaje" aria-describedby="conversacion-falla"></textarea>
                    <button type="button" id="conversacion-enviar" aria-label="Enviar" title="Enviar" disabled><i class="fa fa-arrow-up"></i></button>
                </div>
            </div>
        </div>
    </section>
</div>
@foreach (['e_learning/errores-de-tareas', 'e_learning/no-perder-lo-escrito', 'chats/globos-de-chat', 'chats/envios-de-chat', 'chats/conversacion-de-chat', 'chats/lista-de-chats', 'chats/contactos-de-chat', 'chats/chats'] as $archivo)
<script src="{{ asset("app/js/$archivo.js") }}?version={{ config('version.numero') }}"></script>
@endforeach
