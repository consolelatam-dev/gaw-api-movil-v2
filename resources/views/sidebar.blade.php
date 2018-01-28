<nav id="sidebar">
                <!-- Sidebar Scroll Container -->
    <div id="sidebar-scroll">
        <!-- Sidebar Content -->
        <!-- Adding .sidebar-mini-hide to an element will hide it when the sidebar is in mini mode -->
        <div class="sidebar-content">
            <!-- Side Header -->
            <div class="side-header side-content bg-white-op">
                <!-- Layout API, functionality initialized in App() -> uiLayoutApi() -->
                <button class="btn btn-link text-gray pull-right hidden-md hidden-lg" type="button" data-toggle="layout" data-action="sidebar_close">
                    <i class="fa fa-times"></i>
                </button>
                <!-- Themes functionality initialized in App() -> uiHandleTheme() -->
                <div class="btn-group pull-right">
                   
                </div>
                <a class="h5 text-white" href="#/dashboard">
                    <i class="fa fa-circle-o-notch text-primary"></i> <span class="h4 font-w600 sidebar-mini-hide">{{ Session::get('datosestablecimiento')['piepagina']}}</span>
                </a>
            </div>
            <!-- END Side Header -->

            <!-- Side Content -->
            <div class="side-content">
                <ul class="nav-main">
                    <li id="menu-dashboard" class="active">
                        <a href="#/dashboard" class="active"><i class="si si-speedometer"></i><span class="sidebar-mini-hide">Dashboard</span></a>
                    </li>
                    <li class="nav-main-heading"><span class="sidebar-mini-hide">Modulos</span></li>
                    @can('content-usuariosregistradores')
                        <li  id="side-li-usuarios">
                            <a class="nav-submenu" data-toggle="nav-submenu" href="#"><i class="si si-users"></i><span class="sidebar-mini-hide">Usuarios</span></a>
                            <ul>
                                <li  id="side-li-usuarios-externos">
                                    <a class="nav-submenu" data-toggle="nav-submenu" href="#">Externo</a>
                                    <ul>
                                        <li>
                                            <a href="#/estudiantes"  id="side-li-usuarios-externos-estudiantes">Estudiantes</a>
                                        </li>
                                        <li>
                                            <a href="#/encargados" id="side-li-usuarios-externos-encargados">Encargados</a>
                                        </li>
                                    </ul>
                                </li>
                                <li id="side-li-usuarios-internos">
                                    <a class="nav-submenu" data-toggle="nav-submenu" href="#">Interno</a>
                                    <ul>
                                        @can('content-admin')
                                            <li id="menu-admin">
                                                <a href="#/admin" id="side-li-usuarios-internos-administradores">Admin</a>
                                            </li>
                                            <li>
                                                <a href="#/secretarias" id="side-li-usuarios-internos-secretarias">Secretarías</a>
                                            </li>
                                        @endcan
                                        <li>
                                            <a href="#/profesores" id="side-li-usuarios-internos-profesores">Profesores</a>
                                        </li>
                                        <!--<li>
                                            <a href="base_ui_blocks_draggable.html">Conserjeria</a>
                                        </li>-->
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    @endcan
                    @can('content-usuariosregistradores')            
                        <li id="side-li-catalogos">
                            <a class="nav-submenu" data-toggle="nav-submenu" href="#"><i class="fa fa-book"></i><span class="sidebar-mini-hide">Catálogos</span></a>
                            <ul>
                                <li>
                                    <a href="#/departamentos" id="side-li-catalogos-departamentos">Departamentos <span class="label label-warning">Primeros</span></a>
                                </li>
                                <li>
                                    <a href="#/municipios" id="side-li-catalogos-municipios">Municipios <span class="label label-warning">Primeros</span></a>
                                </li>

                                <li>
                                    <a href="#/secciones" id="side-li-catalogos-secciones">Secciones  <span class="label label-warning">Primeros</span></a>
                                </li>
                                <li>
                                    <a href="#/cargos" id="side-li-catalogos-cargos">Pagos  <span class="label label-warning">Primeros</span></a>
                                </li>
                                <li>
                                    <a href="#/grados" id="side-li-catalogos-grados">Grados  <span class="label label-warning">Primeros</span></a>
                                </li>
                                <li>
                                    <a href="#/cursos" id="side-li-catalogos-cursos">Cursos  <span class="label label-warning">Primeros</span></a>
                                </li>
                                <li>
                                    <a href="#/tipofaltas" id="side-li-catalogos-tipofaltas">Tipo de faltas</a>
                                </li>

                                @can('content-admin')
                                    <li>
                                        <a href="#/cajas" id="side-li-catalogos-cajas">Cajas <span class="label label-warning">Primeros</span></a>
                                    </li>
                                @endif
                                <li>
                                    <a href="#/ciclos" id="side-li-catalogos-ciclos">Ciclos  <span class="label label-danger">Segundo</span></a>
                                </li>
                            </ul>
                        </li>
                    @endcan                  
                    <li>
                        <a href="#" class="nav-submenu" data-toggle="nav-submenu"><i class="si si-grid"></i><span class="sidebar-mini-hide"> Gestión</span></a>
                        <ul>
                         @can('content-usuariosregistradores')
                            <li>
                                <a href="#/gestiongrados">Grados <span class="label label-danger">Ultimo</span></a>
                            </li>
                         @endcan
                         @can('content-docentes')
                            <li>
                                <a href="#/gestiongrados">Grados <span class="label label-danger">Ultimo</span></a>
                            </li>
                         @endcan
                         @can('content-usuariosregistradores')
                            <li>
                                <a href="#/inscripcion">Estudiante   <span class="label label-danger">Ultimo</span></a>
                            </li>
                         @endcan
                         @can('content-usuariosregistradores')
                            <li>
                                <a href="#/disciplina">Disciplina</a>
                            </li>
                         @endcan
                         @can('content-docentes')
                            <li>
                                <a href="#/disciplina">Disciplina</a>
                            </li>
                         @endcan

                         @can('content-usuariosregistradores')
                            <li>
                                <a href="#/frases">Frases</a>
                            </li>
                         @endcan
                         @can('content-docentes')
                            <li>
                                <a href="#/frases">Frases</a>
                            </li>
                         @endcan
                         @can('content-usuariosregistradores')
                            <li>
                                <a href="#/solvencia">Solvencia<span class="label label-success">Nuevo</span> </a>
                            </li>
                           <li>
                                <a href="#/cobrossms">Cobros por sms <span class="label label-success">Nuevo</span></a>
                            </li>
                          @endcan
                         @can('content-usuariosregistradores')
                            <li>
                                <a href="#/solicitud_credencial">Solicitudes credenciales <span class="label label-success">4</span></a>
                            </li>
                         @endcan
                         @can('content-usuariosregistradores')
                            <li>
                                <a href="#/caja">Cajero</a>
                            </li>
                         @endcan
                        </ul>
                    </li>
                    @can('content-estudiantesyencargados')
                    <li>
                        <a href="#/e_learning"><i class="si si-note"></i> <span class="label label-succes"></span> Tareas</a>
                    </li>
                    @endcan
                    @can('content-docentes')
                    <li>
                        <a href="#/e_learning"><i class="si si-note"></i> <span class="label label-succes"></span> Tareas</a>
                    </li>
                    @endcan
                    @can('content-usuariosregistradores')
                    <li id="side-li-reportes">
                        <a class="nav-submenu" data-toggle="nav-submenu" href="#"><i class="fa fa-list-alt"></i><span class="sidebar-mini-hide">Reportes</span></a>
                        <ul>
                            <li>
                                <a href="#/ventas" id="">Recibos</a>
                            </li>
                            <li>
                                <a href="#/reporte_consolidado_pago" id="">Consolidado Pagos</a>
                            </li>
                            <li>
                                <a href="#/inscripciones" id="">Inscripciones</a>
                            </li>
                            <li>
                                <a href="#/asistencias" id="">Asistencias</a>
                            </li>
                            <li>
                                <a href="#/notas" id="">Notas</a>
                            </li>
                        </ul>
                    </li>
                    <li id="side-li-graficas"><a class="nav-submenu" data-toggle="nav-submenu" href="#"><i class="fa fa-list-alt"></i><span class="sidebar-mini-hide">Graficas</span></a>
                        <ul>
                            <li>
                                <a href="#/graficacuadrodehonor" id="">Cuadros de honor</a>
                            </li>
                        </ul>
                    </li>
                    @endcan
                </ul>
            </div>
            <!-- END Side Content -->
        </div>
        <!-- Sidebar Content -->
    </div>
    <!-- END Sidebar Scroll Container -->
</nav>