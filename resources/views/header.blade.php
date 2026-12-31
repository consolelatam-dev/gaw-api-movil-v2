<header id="header-navbar" class="content-mini content-mini-full">
    <!-- Header Navigation Right -->
    <ul class="nav-header pull-right">
        @if (Auth::user()->tieneChats())
        <li>
            <link rel="stylesheet" href="{{ asset('assets/css/pantallas-app.css') }}?version={{ config('version.numero') }}">
            <button class="btn btn-default app-chats-arriba" type="button" id="chats-arriba" aria-label="Chats" onclick="location.hash = '#/chats'">
                @include('icono-chats', ['relleno' => true]) <span class="app-chats-palabra">Chats</span><span class="badge badge-danger hidden" id="chats-arriba-sin-leer"></span>
            </button>
        </li>
        @endif
        <li>
            <div class="btn-group">
                <button class="btn btn-default btn-image dropdown-toggle" data-toggle="dropdown" type="button">
                    

                    <img src="{{ Auth::user()->path_profile }}" alt="Avatar">

                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-right">
                    <li class="dropdown-header">{{Auth::user()->short_name}}</li>
                    <!-- <li>
                        <a tabindex="-1" href="base_pages_inbox.html">
                            <i class="si si-envelope-open pull-right"></i>
                            <span class="badge badge-primary pull-right">0</span>Inbox
                        </a>
                    </li>
                    <li>
                        <a tabindex="-1" href="base_pages_profile.html">
                            <i class="si si-user pull-right"></i>
                            <span class="badge badge-success pull-right">1</span>Perfil
                        </a>
                    </li>
                    <li>
                        <a tabindex="-1" href="javascript:void(0)">
                            <i class="si si-settings pull-right"></i>Settings
                        </a>
                    </li> -->
                    <li class="divider"></li>
                    <!-- <li class="dropdown-header">Acciones</li>
                    <li>
                        <a tabindex="-1" href="base_pages_lock.html">
                            <i class="si si-lock pull-right"></i>Bloquear
                        </a>
                    </li> -->
                    <li>
                        <a tabindex="-1" href="#" data-toggle="modal" data-target="#modal-cambiar-editar-perfil">
                            <i class="fa fa-user pull-right"></i>Editar Perfil
                        </a>
                        <a tabindex="-1" href="#" data-toggle="modal" data-target="#modal-cambiar-password">
                            <i class="si si-key pull-right"></i>Cambiar Contraseña
                        </a>

                        <a tabindex="-1" href="api/config/logout"  onclick="ClearStorage();">
                            <i class="si si-logout pull-right"></i>Salir
                        </a>

                    </li>
                </ul>
            </div>
        </li>
        <li>
            <!-- Layout API, functionality initialized in App() -> uiLayoutApi() -->
            <button class="btn btn-default" data-toggle="layout" data-action="side_overlay_toggle" type="button">
                <i class="fa fa-tasks"></i>
            </button>
        </li>
    </ul>
    <!-- END Header Navigation Right -->

    <!-- Header Navigation Left -->
    <ul class="nav-header pull-left">
        <li class="hidden-md hidden-lg">
            <!-- Layout API, functionality initialized in App() -> uiLayoutApi() -->
            <button class="btn btn-default" data-toggle="layout" data-action="sidebar_toggle" type="button">
                <i class="fa fa-navicon"></i>
            </button>
        </li>
        <li class="hidden-xs hidden-sm">
            <!-- Layout API, functionality initialized in App() -> uiLayoutApi() -->
            <button class="btn btn-default" data-toggle="layout" data-action="sidebar_mini_toggle" type="button">
                <i class="fa fa-ellipsis-v"></i>
            </button>
        </li>
    </ul>
    <!-- END Header Navigation Left -->
</header>

@include('editarperfil')
@include('cambiarpass')
<div class="modal fade" id="modal-configuracionsistema" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header  bg-primary">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Configuración sistema</h3>
                </div>
                <div class="block-content block-content-full block-content-narrow">
                    <form class="form-horizontal push-30-t push-50"  id="form-edit-configuracion">
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <input class="form-control" type="text"  name="establecimiento" id="establecimiento" placeholder="Ingrese el nombre del establecimiento">
                                    <label for="establecimiento">Establecimiento</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <input class="form-control" type="tel"  name="telefono" id="telefono" placeholder="Ingrese telefono del establecimiento">
                                    <label for="telefono">Telefono</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <textarea class="form-control" id="material-textarea-small" name="direccion" rows="3" placeholder="Ingrese direccion del establecimiento"></textarea>
                                    <label for="material-textarea-small">Dirección</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <input class="form-control" type="email"  name="correo" id="correo" placeholder="Ingrese correo electronico del establecimiento">
                                    <label for="correo">Correo</label>
                                </div>
                            </div>
                        </div>
                    </form>
                    <!-- END Reminder Form -->
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button class="btn btn-primary" type="submit">Cambiar contraseña</button>
                </div>
                </div>
        </div>
    </div>
</div>


<script src="{{ asset('app/js/header.js') }}?version={{ config('version.numero') }}"></script>
<script type="text/javascript">

    function ClearStorage()
    {
        sessionStorage.clear()
        localStorage.clear()
    }

</script>