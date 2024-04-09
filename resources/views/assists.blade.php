<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>{{ Session::get('datosestablecimiento')['piepagina']}}</title>
        <meta name="description" content="{{ Session::get('datosestablecimiento')['establecimiento']}}">
        <meta name="author" content="gwlb">
        <meta name="robots" content="noindex, nofollow">
        <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="shortcut icon" href="{{ asset('assets/img/favicons/favicon.png') }}">
        <link rel="icon" type="image/png" href="{{ asset('assets/img/favicons/favicon-16x16.png') }}" sizes="16x16">
        <link rel="icon" type="image/png" href="{{ asset('assets/img/favicons/favicon-32x32.png') }}" sizes="32x32">
        <link rel="icon" type="image/png" href="{{ asset('assets/img/favicons/favicon-96x96.png') }}" sizes="96x96">
        <link rel="icon" type="image/png" href="{{ asset('assets/img/favicons/favicon-160x160.png') }}" sizes="160x160">
        <link rel="icon" type="image/png" href="{{ asset('assets/img/favicons/favicon-192x192.png') }}" sizes="192x192">
        <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('assets/img/favicons/apple-touch-icon-57x57.png') }}">
        <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('assets/img/favicons/apple-touch-icon-60x60.png') }}">
        <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('assets/img/favicons/apple-touch-icon-72x72.png') }}">
        <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/favicons/apple-touch-icon-76x76.png') }}">
        <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('assets/img/favicons/apple-touch-icon-114x114.png') }}">
        <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('assets/img/favicons/apple-touch-icon-120x120.png') }}">
        <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('assets/img/favicons/apple-touch-icon-144x144.png') }}">
        <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('assets/img/favicons/apple-touch-icon-152x152.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/favicons/apple-touch-icon-180x180.png') }}">
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('assets/css/materialize/materialize.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/asistencias/assists.css') }}">
    </head>
    <body>
        <!-- Inicio menu superior derecho -->
        <!-- Estructura de dropdown material -->
        <ul id="dropdown-menu" class="dropdown-content">
            <li><a href="javascript:void(0);">{{Auth::user()->short_name}}</a></li>
            <li class="divider"></li>
            <li><a tabindex="-1" href="api/config/logout"  onclick="clearStorage();">Salir</a></li>
        </ul>
        <nav>
            <div class="nav-wrapper grey darken-4">
                <ul class="right">
                    <li>
                        <a class="dropdown-trigger top-right-menu" href="javascript:void(0);" data-target="dropdown-menu">
                            <img class="top-right-menu__img" src="{{ Auth::user()->path_profile }}">
                            <i class="material-icons right">arrow_drop_down</i>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- Fin menu superior derecho -->

        <!-- Inicio seccion principal -->
        <div class="container">
            <div class="row section-icon-text mr-t3rem">
                <div class="col s3 center-align">
                    <i class="large material-icons">today</i>
                    <p class="section-icon-text__date"></p>
                </div>
                <div class="col s3 center-align">
                    <i class="large material-icons">access_time</i>
                    <p class="section-icon-text__time"></p>
                </div>
                <div class="col s3 center-align">
                    <i class="large material-icons">list</i>
                    <p class="section-icon-text__total-records">total</p>
                </div>
                <div class="col s3 center-align">
                    <i class="large material-icons">transfer_within_a_station</i>
                    <p class="section-icon-text__type-assistance" data-typeassistance="1">Entrada</p>
                </div>
            </div>

            <div class="row section-input mr-t3rem">
                <form class="col s12 section-input__form">
                    <div class="row">
                        <div class="input-field col s12">
                            <i class="material-icons prefix">assignment_ind</i>
                            <input id="carnet" type="text" class="section-input__carnet">
                            <label for="carnet" class="active">Carnet</label>
                        </div>
                    </div>
                </form>
            </div>

            <div class="row section-table mr-t3rem">
                <div class="col s12">
                    <table class="scroll striped attendance-list">
                        <thead class="attendance-list__header"></thead>
                        <tbody class="attendance-list__body"></tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Fin seccion principal -->

        <!-- Inicio floating action button -->
        <div class="fixed-action-btn section-floating-action-button">
            <a class="btn-floating btn-large black" href="javascript:void(0);">
                <i class="large material-icons">more_vert</i>
            </a>
            <ul>
                <li class="section-floating-action-button__configuration">
                    <a class="btn-floating green tooltipped  modal-trigger" href="#modal-types-assistance">
                        <i class="material-icons">settings</i>
                    </a>
                </li>
            </ul>
      </div>
        <!-- Fin floating action button -->

        <!-- Inicio modal con select tipos de asistencia -->
        <div id="modal-types-assistance" class="modal bottom-sheet section-select-types-assistance">
            <div class="modal-content">
                <div class="row">
                    <div class="input-field col s6">
                        <select class="section-select-types-assistance__select">
                            <option value="1">Entrada</option>
                            <option value="2">Salida</option>
                            <option value="3">Permiso</option>
                        </select>
                        <label>Tipos de asistencia</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="javascript:void(0);" class="modal-close waves-effect waves-green btn-flat">Cerrar</a>
            </div>
        </div>
        <!-- Fin modal con select tipos de asistencia -->

        <!-- Inicio modal motivo en tipo asistencia permiso -->
            <div id="modal-permission-reason" class="modal modal-fixed-footer">
                <div class="modal-content">
                    <h4 class="center-align">Motivo del permiso</h4>
                    <p>Por favor, especifica el motivo de la solicitud de permiso en el siguiente campo, luego presiona aceptar.</p>
                    <div class="row">
                        <form class="col s12 modal-permission-reason__form">
                            <div class="row">
                                <div class="input-field col s12">
                                    <i class="material-icons prefix">mode_edit</i>
                                    <textarea id="permission-reason" class="materialize-textarea modal-permission-reason__textarea"></textarea>
                                    <label for="permission-reason">Motivo (opcional)</label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="javascript:void(0);" class="modal-close waves-effect waves-green btn-flat">Cerrar</a>
                    <a href="javascript:void(0);" class="modal-close waves-effect waves-green btn-flat modal-permission-reason__accept-button">Aceptar</a>
                </div>
            </div>
        <!-- Fin modal motivo en tipo asistencia permiso -->

        <!-- Inicio modal saludo usuario -->
        <div id="modal-greeting-user" class="modal modal-fixed-footer">
            <div class="modal-content modal-greeting-user__modal-content">
                <div class="row modal-greeting-user__row-type-assistance">
                    <div class="col s12">
                        <span class="badge modal-greeting-user__type-assistance-text"></span>
                    </div>
                </div>
                <div class="row modal-greeting-user__row-user-information">
                    <div class="col s12">
                        <h4 class="center-align modal-greeting-user__greeting-message"></h4>
                        <div class="center-align modal-greeting-user__container-image">
                            <img src="" class="modal-greeting-user__image">
                        </div>
                        <p class="center-align modal-greeting-user__full-name"></p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Fin modal saludo usuario -->

        <script src="{{ asset('assets/js/core/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/js/materialize/materialize.min.js') }}"></script>
        <script src="{{ asset('app/js/asistencias/assists.js') }}"></script>
    </body>
</html>