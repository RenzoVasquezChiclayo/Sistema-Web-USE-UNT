    <!-- Sidebar menu-->
    <!-- añadido 050925 -->
    <?php
    if (session_status() === PHP_SESSION_NONE) {
        @session_start();
    }
    $ud   = $_SESSION['userData']  ?? null;  // datos de usuario (o null si no hay sesión)
    $perm = $_SESSION['permisos'] ?? [];     // permisos (o array vacío)
    ?>
    <!--  -->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <aside class="app-sidebar">
        <div class="app-sidebar__user">
            <?php if (empty($_SESSION['userData']['imagen'])) { ?>
                <img class="app-sidebar__user-avatar img-fluid" src="<?= media(); ?>/images/avatar.png" alt="User Image">
            <?php } else { ?>
                <img class="app-sidebar__user-avatar img-fluid" src="<?= media(); ?>/archivos/usuarios/<?= $_SESSION['userData']['imagen'] ?>" alt="User Image">
            <?php } ?>

            <div>
                <p class="app-sidebar__user-name"><?= $_SESSION['userData']['nombres']; ?></p>
                <p class="app-sidebar__user-designation"><?= $_SESSION['userData']['nombrerol']; ?></p>
            </div>
        </div>

        <ul class="app-menu">
            <?php if (!empty($_SESSION['permisos'][1]['r'])) { ?>
                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/dashboard">
                        <i class="app-menu__icon fa fa-dashboard"></i>
                        <span class="app-menu__label">Inicio</span>
                    </a>
                </li>
            <?php } ?>

            <?php if (!empty($_SESSION['permisos'][2]['r'])) { ?>
                <li class="treeview">
                    <a class="app-menu__item" href="#" data-toggle="treeview">
                        <i class="app-menu__icon fa fa-users" aria-hidden="true"></i>
                        <span class="app-menu__label">Usuarios</span>
                        <i class="treeview-indicator fa fa-angle-right"></i>
                    </a>
                    <ul class="treeview-menu">
                        <li><a class="treeview-item" href="<?= base_url(); ?>/usuarios"><i class="icon fa fa-circle-o"></i> Usuarios</a></li>
                        <li><a class="treeview-item" href="<?= base_url(); ?>/roles"><i class="icon fa fa-circle-o"></i> Roles</a></li>
                    </ul>
                </li>
            <?php } ?>
            <!-- <pre><?php print_r($_SESSION['permisos']); ?></pre> -->

            <?php
            if (
                !empty($_SESSION['permisos'][3]['r']) ||  !empty($_SESSION['permisos'][4]['r']) ||
                !empty($_SESSION['permisos'][5]['r']) ||  !empty($_SESSION['permisos'][6]['r']) ||
                !empty($_SESSION['permisos'][7]['r'])  ||  !empty($_SESSION['permisos'][32]['r'])
            ) {
            ?>
                <li class="treeview">
                    <a class="app-menu__item" href="#" data-toggle="treeview">
                        <i class="app-menu__icon fas fa-upload" aria-hidden="true"></i>
                        <span class="app-menu__label">Página Use</span>
                        <i class="treeview-indicator fa fa-angle-right"></i>
                    </a>
                    <ul class="treeview-menu">
                        <?php if (!empty($_SESSION['permisos'][3]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/portadas"><i class="icon fa fa-circle-o"></i> Banners</a></li>
                        <?php } ?>
                        <?php if (!empty($_SESSION['permisos'][4]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/manualesyguias"><i class="icon fa fa-circle-o"></i> Manuales y guias</a></li>
                        <?php } ?>
                        <?php if (!empty($_SESSION['permisos'][5]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/legalnacional"><i class="icon fa fa-circle-o"></i>Normativa Nacional</a></li>
                        <?php } ?>
                        <?php if (!empty($_SESSION['permisos'][6]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/Legalinstitucional"><i class="icon fa fa-circle-o"></i>Normativa Institucional</a></li>
                        <?php } ?>
                        <!-- <?php if (!empty($_SESSION['permisos'][17]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/cursosmoocintranet"><i class="icon fa fa-circle-o"></i> cursosmoocintranet</a></li>
                        <?php } ?> -->

                        <?php if (!empty($_SESSION['permisos'][23]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/especialidades"><i class="icon fa fa-circle-o"></i>Transparencia</a></li>
                        <?php } ?>

                        <?php if (!empty($_SESSION['permisos'][32]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/repositorio"><i class="icon fa fa-circle-o"></i> Repositorio</a></li>
                        <?php } ?>

                    </ul>
                </li>
            <?php } ?>

            <!-- se actualizao desde este punto -->
            <!-- NIVEL 1: FERIAS LABORALES -->
            <li class="treeview">
                <a class="app-menu__item" href="#" data-toggle="treeview">
                    <i class="app-menu__icon fas fa-upload" aria-hidden="true"></i>
                    <span class="app-menu__label">Ferias laborales</span>
                    <i class="treeview-indicator fa fa-angle-right"></i>
                </a>

                <ul class="treeview-menu">

                    <?php
                    if (
                        !empty($_SESSION['permisos'][21]['r']) ||
                        !empty($_SESSION['permisos'][22]['r'])
                    ) {
                    ?>
                        <li class="treeview">
                            <a class="treeview-item" href="#" data-toggle="treeview">
                                <span class="app-menu__label">XlV Expoferia</span>
                                <i class="treeview-indicator fa fa-angle-right"></i>
                            </a>
                            <ul class="treeview-menu">

                                <?php if (!empty($_SESSION['permisos'][21]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/Bannervida2022"><i class="icon fa fa-circle-o"></i> Banner Vida2022</a></li>
                                <?php } ?>
                                <?php if (!empty($_SESSION['permisos'][22]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/galeriavida2022"><i class="icon fa fa-circle-o"></i> Galeria vida2022</a></li>
                                <?php } ?>

                            </ul>
                        </li>
                    <?php } ?>
                    <?php
                    if (

                        !empty($_SESSION['permisos'][29]['r']) ||
                        !empty($_SESSION['permisos'][30]['r']) ||
                        !empty($_SESSION['permisos'][31]['r'])

                    ) {
                    ?>
                        <li class="treeview">
                            <a class="treeview-item" href="#" data-toggle="treeview">
                                <span class="app-menu__label">XV Expoferia</span>
                                <i class="treeview-indicator fa fa-angle-right"></i>
                            </a>
                            <ul class="treeview-menu">

                                <?php if (!empty($_SESSION['permisos'][29]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/expoferialaboralxvadmin/galeria"><i class="icon fa fa-circle-o"></i>Galería</a></li>
                                <?php } ?>

                                <?php if (!empty($_SESSION['permisos'][30]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/expoferialaboralxvadmin/ponencias"><i class="icon fa fa-circle-o"></i>Ponencias</a></li>
                                <?php } ?>

                                <?php if (!empty($_SESSION['permisos'][31]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/expoferialaboralxvadmin/empresas"><i class="icon fa fa-circle-o"></i>Empresas</a></li>
                                <?php } ?>

                            </ul>
                        </li>
                    <?php } ?>
                    <?php
                    if (

                        !empty($_SESSION['permisos'][29]['r']) ||
                        !empty($_SESSION['permisos'][30]['r']) ||
                        !empty($_SESSION['permisos'][31]['r'])

                    ) {
                    ?>
                        <li class="treeview">
                            <a class="treeview-item" href="#" data-toggle="treeview">
                                <span class="app-menu__label">XVll Expoferia</span>
                                <i class="treeview-indicator fa fa-angle-right"></i>
                            </a>
                            <ul class="treeview-menu">

                                <?php if (!empty($_SESSION['permisos'][29]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/expoferialaboralxvlladmin/galeria"><i class="icon fa fa-circle-o"></i>Galería</a></li>
                                <?php } ?>

                                <?php if (!empty($_SESSION['permisos'][30]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/expoferialaboralxvlladmin/ponencias"><i class="icon fa fa-circle-o"></i>Ponencias</a></li>
                                <?php } ?>

                                <?php if (!empty($_SESSION['permisos'][31]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/expoferialaboralxvlladmin/empresas"><i class="icon fa fa-circle-o"></i>Empresas</a></li>
                                <?php } ?>

                            </ul>
                        </li>
                    <?php } ?>
                    <?php
                    if (
                        !empty($_SESSION['permisos'][29]['r']) ||
                        !empty($_SESSION['permisos'][30]['r']) ||
                        !empty($_SESSION['permisos'][31]['r'])
                    ) {
                    ?>
                        <li class="treeview">
                            <a class="treeview-item" href="#" data-toggle="treeview">
                                <span class="app-menu__label">CHAMBITA-BUSCA <br>2023</span>
                                <i class="treeview-indicator fa fa-angle-right"></i>
                            </a>
                            <ul class="treeview-menu">

                                <?php if (!empty($_SESSION['permisos'][29]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/expoferialaboralxvllladmin/galeria"><i class="icon fa fa-circle-o"></i>Galería</a></li>
                                <?php } ?>

                                <?php if (!empty($_SESSION['permisos'][30]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/expoferialaboralxvllladmin/ponencias"><i class="icon fa fa-circle-o"></i>Ponencias</a></li>
                                <?php } ?>

                                <?php if (!empty($_SESSION['permisos'][31]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/expoferialaboralxvllladmin/empresas"><i class="icon fa fa-circle-o"></i>Empresas</a></li>
                                <?php } ?>

                            </ul>
                        </li>
                    <?php } ?>

                    <?php
                    if (
                        !empty($_SESSION['permisos'][21]['r']) ||
                        !empty($_SESSION['permisos'][22]['r'])
                    ) {
                    ?>
                        <li class="treeview">
                            <a class="treeview-item" href="#" data-toggle="treeview">
                                <span class="app-menu__label">CHAMBITA-BUSCA<br> 2024</span>
                                <i class="treeview-indicator fa fa-angle-right"></i>
                            </a>
                            <ul class="treeview-menu">

                                <?php if (!empty($_SESSION['permisos'][29]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/ferialaboralchambitaadmin/galeria"><i class="icon fa fa-circle-o"></i>Galería</a></li>
                                <?php } ?>

                                <?php if (!empty($_SESSION['permisos'][30]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/ferialaboralchambitaadmin/ponencias"><i class="icon fa fa-circle-o"></i>Ponencias</a></li>
                                <?php } ?>

                                <?php if (!empty($_SESSION['permisos'][31]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/ferialaboralchambitaadmin/empresas"><i class="icon fa fa-circle-o"></i>Empresas</a></li>
                                <?php } ?>

                            </ul>
                        </li>
                    <?php } ?>

                    <?php
                    if (
                        !empty($_SESSION['permisos'][41]['r']) ||
                        !empty($_SESSION['permisos'][42]['r']) ||
                        !empty($_SESSION['permisos'][43]['r'])
                    ) {
                    ?>
                        <li class="treeview">
                            <a class="treeview-item" href="#" data-toggle="treeview">
                                <span class="app-menu__label">AQUI HAY CHAMBA<br> 2025</span>
                                <i class="treeview-indicator fa fa-angle-right"></i>
                            </a>
                            <ul class="treeview-menu">
                                <?php if (!empty($_SESSION['permisos'][41]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/ferialaboralaquihaychambaadmin/galeria"><i class="icon fa fa-circle-o"></i> Galería</a></li>
                                <?php } ?>
                                <?php if (!empty($_SESSION['permisos'][42]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/ferialaboralaquihaychambaadmin/ponencias"><i class="icon fa fa-circle-o"></i> Ponencias</a></li>
                                <?php } ?>
                                <?php if (!empty($_SESSION['permisos'][43]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/ferialaboralaquihaychambaadmin/empresas"><i class="icon fa fa-circle-o"></i> Empresas</a></li>
                                <?php } ?>
                            </ul>
                        </li>
                    <?php } ?>
                    <!---------------------- Feria Gobierno Regional 2025------------------->

                    <?php
                    if (
                        !empty($_SESSION['permisos'][44]['r']) ||
                        !empty($_SESSION['permisos'][45]['r']) ||
                        !empty($_SESSION['permisos'][46]['r'])
                    ) {
                    ?>
                        <li class="treeview">
                            <a class="treeview-item" href="#" data-toggle="treeview">
                                <span class="app-menu__label">FERIA GOBIERNO <br>REGIONAL 2025</span>
                                <i class="treeview-indicator fa fa-angle-right"></i>
                            </a>
                            <ul class="treeview-menu">
                                <?php if (!empty($_SESSION['permisos'][44]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/ferialaboralgobregadmin/galeria"><i class="icon fa fa-circle-o"></i> Galería</a></li>
                                <?php } ?>
                                <?php if (!empty($_SESSION['permisos'][45]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/ferialaboralgobregadmin/ponencias"><i class="icon fa fa-circle-o"></i> Ponencias</a></li>
                                <?php } ?>
                                <!-- <?php if (!empty($_SESSION['permisos'][46]['r'])) { ?>
                                <li><a class="treeview-item" href="<?= base_url(); ?>/ferialaboralaquihaychambadmin/empresas"><i class="icon fa fa-circle-o"></i> Empresas</a></li>
                            <?php } ?> -->
                            </ul>
                        </li>
                    <?php } ?>
                    <!---------------------- Feria laboral empleafest 2025------------------->

                    <?php
                    if (
                        !empty($_SESSION['permisos'][47]['r'])
                    ) {
                    ?>
                        <li class="treeview">
                            <a class="treeview-item" href="#" data-toggle="treeview">
                                <span class="app-menu__label">FERIA LABORAL <br>EMPLEAFEST 2025</span>
                                <i class="treeview-indicator fa fa-angle-right"></i>
                            </a>
                            <ul class="treeview-menu">
                                <?php if (!empty($_SESSION['permisos'][47]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/ferialaboralempleafestadmin/galeria"><i class="icon fa fa-circle-o"></i> Galería</a></li>
                                <?php } ?>
                            </ul>
                        </li>
                    <?php } ?>

                    <?php
                    if (

                        !empty($_SESSION['permisos'][34]['r'])
                    ) {
                    ?>
                        <li class="treeview">
                            <a class="treeview-item" href="#" data-toggle="treeview">
                                <span class="app-menu__label">XVIII Feria laboral</span>
                                <i class="treeview-indicator fa fa-angle-right"></i>
                            </a>
                            <ul class="treeview-menu">

                                <?php if (!empty($_SESSION['permisos'][29]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/ferialaboralxvllladmin/galeria"><i class="icon fa fa-circle-o"></i>Galería</a></li>
                                <?php } ?>

                                <?php if (!empty($_SESSION['permisos'][29]['r'])) { ?>
                                    <li><a class="treeview-item" href="<?= base_url(); ?>/ferialaboralxvllladmin/ponencias"><i class="icon fa fa-circle-o"></i>ponencias</a></li>
                                <?php } ?>
                            </ul>
                        </li>
                    <?php } ?>

                </ul>
            </li>
            <!-- HASTA ACAAAAAAAAAAAAAAAAAAAAAAAA -->



            <?php
            if (

                !empty($_SESSION['permisos'][36]['r'])

            ) {
            ?>
                <li class="treeview">
                    <a class="app-menu__item" href="#" data-toggle="treeview">
                        <i class="app-menu__icon fas fa-upload" aria-hidden="true"></i>
                        <span class="app-menu__label">Cursos</span>
                        <i class="treeview-indicator fa fa-angle-right"></i>
                    </a>
                    <ul class="treeview-menu">

                        <?php if (!empty($_SESSION['permisos'][36]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/difusion"><i class="icon fa fa-circle-o"></i>Difusion</a></li>
                        <?php } ?>

                    </ul>
                    <ul class="treeview-menu">
                        <?php if (!empty($_SESSION['permisos'][36]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/difusion_cursos"><i class="icon fa fa-circle-o"></i>Difusion cursos</a></li>
                        <?php } ?>
                    </ul>
                </li>

            <?php } ?>







            <!------------------------- modulo de administador   ----------------------->
            <?php if (
                !empty($_SESSION['permisos'][8]['r']) || !empty($_SESSION['permisos'][9]['r'])
                || !empty($_SESSION['permisos'][12]['r'])
                ||  !empty($_SESSION['permisos'][25]['r']) ||  !empty($_SESSION['permisos'][26]['r'])
                ||  !empty($_SESSION['permisos'][27]['r'])

            ) { ?>
                <li class="treeview">
                    <a class="app-menu__item" href="#" data-toggle="treeview">
                        <i class="app-menu__icon fas fa-briefcase" aria-hidden="true"></i>
                        <span class="app-menu__label">Tablero de control</span>
                        <i class="treeview-indicator fa fa-angle-right"></i>
                    </a>
                    <ul class="treeview-menu">
                        <?php if (!empty($_SESSION['permisos'][8]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/registroegresado"><i class="icon fa fa-circle-o"></i>Egresados</a></li>
                        <?php } ?>
                        <?php if (!empty($_SESSION['permisos'][9]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/empresasadmin"><i class="icon fa fa-circle-o"></i>Empresas</a></li>
                        <?php } ?>

                        <?php if (!empty($_SESSION['permisos'][25]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/empresaapobarempleoadmin/validarruc"><i class="icon fa fa-circle-o"></i>Validar Ruc</a></li>
                        <?php } ?>

                        <?php if (!empty($_SESSION['permisos'][12]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/empresaapobarempleoadmin"><i class="icon fa fa-circle-o"></i>Aprobacion Empleos</a></li>
                        <?php } ?>

                        <?php if (!empty($_SESSION['permisos'][26]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/empresaapobarempleoadmin/difusionempleos"><i class="icon fa fa-circle-o"></i>Difusión Empleos</a></li>
                        <?php } ?>

                        <?php if (!empty($_SESSION['permisos'][27]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/empresaapobarempleoadmin/seguimientoempleo"><i class="icon fa fa-circle-o"></i>Seguimiento Empleos</a></li>
                        <?php } ?>

                        <?php if (!empty($_SESSION['permisos'][12]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/sendcorreo"><i class="icon fa fa-circle-o"></i>Correo</a></li>
                        <?php } ?>

                    </ul>
                </li>
            <?php } ?>







            <!------------------------- modulo de empresa  ----------------------->
            <!-- <?php if (!empty($_SESSION['permisos'][14]['r']) || !empty($_SESSION['permisos'][15]['r'])) { ?>
                <li class="treeview">
                    <a class="app-menu__item" href="#" data-toggle="treeview">
                        <i class="app-menu__icon fa fa-users" aria-hidden="true"></i>
                        <span class="app-menu__label">Expoferia Egresados</span>
                        <i class="treeview-indicator fa fa-angle-right"></i>
                    </a>
                    <ul class="treeview-menu">
                        <?php if (!empty($_SESSION['permisos'][14]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/Registroempleo"><i class="icon fa fa-circle-o"></i>EMPLEOS Y PRACTICAS</a></li>
                        <?php } ?>
                        <?php if (!empty($_SESSION['permisos'][15]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/conferenciaempresa"><i class="icon fa fa-circle-o"></i>CONFERENCIAS</a></li>
                        <?php } ?>

                    </ul>
                </li>
            <?php } ?> -->

            <!------------------------- modulo de ALUMNO  ----------------------->
            <!-- <?php if (!empty($_SESSION['permisos'][18]['r'])) { ?>
                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/empleos">
                        <i class="app-menu__icon fa fa-sign-out" aria-hidden="true"></i>
                        <span class="app-menu__label">Empleos</span>
                    </a>
                </li>
            <?php } ?> -->

            <!-- <?php if (!empty($_SESSION['permisos'][19]['r'])) { ?>
                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/conferencias">
                        <i class="app-menu__icon fa fa-sign-out" aria-hidden="true"></i>
                        <span class="app-menu__label">Conferencias</span>
                    </a>
                </li>
            <?php } ?>
            <?php if (!empty($_SESSION['permisos'][24]['r'])) { ?>
                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/postulaciones">
                        <i class="app-menu__icon fa fa-sign-out" aria-hidden="true"></i>
                        <span class="app-menu__label">Mis Postulaciones</span>
                    </a>
                </li>
            <?php } ?> -->

            <!-- <?php if (!empty($_SESSION['permisos'][28]['r'])) { ?>
                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/usuarios/perfilUsuario">
                        <i class="app-menu__icon fa fa-sign-out" aria-hidden="true"></i>
                        <span class="app-menu__label">CONFIGURACIÓN</span>
                    </a>
                </li>
            <?php } ?>
             -->

            <!-- <?php if (!empty($_SESSION['permisos'][3]['r'])) { ?>
                <li><a class="treeview-item" href="<?= base_url(); ?>/objetivos_educacionales"><i class="icon fa fa-circle-o"></i>objetivos_educacionales</a></li>
            <?php } ?> -->


            <!-- <?php if (!empty($_SESSION['permisos'][28]['r'])) { ?>
                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/configuracion/configuracionegresado">
                        <i class="app-menu__icon fa fa-sign-out" aria-hidden="true"></i>
                        <span class="app-menu__label">Configuración Egresado</span>
                    </a>
                </li>
            <?php } ?> -->

            <!------------------------- modulo de buscar link universia   ----------------------->

            <?php if (!empty($_SESSION['permisos'][37]['r'])) { ?>
                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/buscar/buscar">
                        <i class="app-menu__icon fa fa-sign-out" aria-hidden="true"></i>
                        <span class="app-menu__label">API_universia</span>
                    </a>
                </li>
            <?php } ?>

            <!------------------------- modulo de buscar API EGRESADOS   ----------------------->

            <?php if (!empty($_SESSION['permisos'][37]['r'])) { ?>
                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/buscar/buscar">
                        <i class="app-menu__icon fa fa-sign-out" aria-hidden="true"></i>
                        <span class="app-menu__label">API_egresados</span>
                    </a>
                </li>
            <?php } ?>

            <!------------------------- modulo de documentos USE   ----------------------->

            <?php if (!empty($_SESSION['permisos'][38]['r'])) { ?>
                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/dashboard">
                        <i class="app-menu__icon fa fa-briefcase" aria-hidden="true"></i>
                        <span class="app-menu__label">Documentos USE</span>
                    </a>
                </li>
            <?php } ?>

            <!-- --------------------------- modulo de Trazabilidad RESPONSABLES SEUNT ------------------------------- -->

            <?php if (!empty($_SESSION['permisos'][2]['r'])) { ?>
                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/responsableseunt">
                        <i class="app-menu__icon fa fa-file-archive-o" aria-hidden="true"></i>
                        <span class="app-menu__label">Responsable SEUNT</span>
                    </a>
                </li>
            <?php } ?>


            <!------------------------- modulo de Organizador Documentario   ----------------------->

            <?php if (!empty($_SESSION['permisos'][39]['r'])) { ?>
                <li>
                    <a class="app-menu__item" href="<?= base_url(); ?>/dashboard">
                        <i class="app-menu__icon fa fa-briefcase" aria-hidden="true"></i>
                        <span class="app-menu__label">Organizador Documentario</span>
                    </a>
                </li>
            <?php } ?>
            <!------------------------- modulo de administador   ----------------------->

            <!-- <?php if (!empty($_SESSION['permisos'][50]['r']) || !empty($_SESSION['permisos'][50]['r']) || !empty($_SESSION['permisos'][50]['r'])) { ?>
                <li class="treeview">
                    <a class="app-menu__item" href="#" data-toggle="treeview">
                        <i class="app-menu__icon fas fa-briefcase" aria-hidden="true"></i>
                        <span class="app-menu__label">objetivoseducacionales</span>
                        <i class="treeview-indicator fa fa-angle-right"></i>
                    </a>
                    <ul class="treeview-menu">
                        <?php if (!empty($_SESSION['permisos'][50]['r'])) { ?>
                            <li><a class="treeview-item" href="<?= base_url(); ?>/objetivoseducacionales"><i class="icon fa fa-circle-o"></i>objetivoseducacionales</a></li>
                        <?php } ?>

                    </ul>
                </li>
            <?php } ?> -->


            <li>
                <a class="app-menu__item" href="<?= base_url(); ?>/logout">
                    <i class="app-menu__icon fa fa-sign-out" aria-hidden="true"></i>
                    <span class="app-menu__label">Cerrar Sessión</span>
                </a>
            </li>
        </ul>
    </aside>