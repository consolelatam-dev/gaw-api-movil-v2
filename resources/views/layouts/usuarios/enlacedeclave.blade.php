{{-- Lo comparten Estudiantes y Profesores: envía el enlace para elegir una contraseña nueva --}}
<div class="modal fade" id="modal-enlace-de-clave" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header  bg-primary">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Contraseña nueva</h3>
                </div>
                <div class="block-content block-content-full block-content-narrow">
                    <p id="enlace-de-clave-texto" class="push-30-t"></p>
                    <p id="enlace-de-clave-correo" class="font-w600"></p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button class="btn btn-primary" type="button" id="btn-enlace-de-clave" data-loading-text="Enviando ..."><i
                            class="si si-envelope-open pull-right"></i> Enviar enlace</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('app/js/usuarios/enlace-de-clave.js') }}?version={{ config('version.numero') }}"></script>
