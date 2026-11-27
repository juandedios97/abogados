        <header class="main-header-2 clearfix" data-sticky_header="true">
            <section class="header-wrapper navgiation-wrapper">

                <div class="main-top-header hidden-sm hidden-xs clearfix">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-8 text-left">
                                <div class="top-bar-link">
                                    <strong>Llámanos:</strong>
                                    <?php foreach (array_slice($empresa['telefonos'], 0, 2) as $i => $t): ?>
                                        <?= $i ? ' · ' : '' ?><a href="<?= tel_link($t) ?>"><?= e($t) ?></a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="col-md-4 text-right">
                                <div class="top-bar-social">
                                    <a href="https://wa.me/<?= e($empresa['whatsapp']) ?>" target="_blank" rel="noopener" title="WhatsApp"><i class="fa fa-whatsapp"></i></a>
                                    <a href="mailto:<?= e($empresa['email']) ?>" title="Email"><i class="fa fa-envelope-o"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="header-top">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-4 col-sm-12 col-xs-12 header-col-logo">
                                <div class="header-logo logo">
                                    <a href="index.php"><img src="images/lombana/logo.png" alt="Lombana Services SL" class="logo-lombana"></a>
                                </div>
                            </div>
                            <div class="col-md-8 col-sm-12 hidden-xs">
                                <div class="row">
                                    <div class="col-md-3 col-sm-4">
                                        <div class="header-icon-box">
                                            <div class="icon-container"><i class="fa fa-phone"></i></div>
                                            <div class="text">
                                                <span class="head-heading">Teléfono</span>
                                                <span class="head-content"><?= e($empresa['telefonos'][0]) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5 col-sm-4">
                                        <div class="header-icon-box">
                                            <div class="icon-container"><i class="fa fa-envelope-o"></i></div>
                                            <div class="text">
                                                <span class="head-heading">Email</span>
                                                <span class="head-content head-email"><?= e($empresa['email']) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4">
                                        <div class="header-icon-box">
                                            <div class="icon-container"><i class="fa fa-map-marker"></i></div>
                                            <div class="text">
                                                <span class="head-heading">Presencia</span>
                                                <span class="head-content"><?= e($empresa['ciudades']) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="navbar navbar-default">
                    <div class="container clearfix">
                        <div class="navbar-collapse collapse pull-left">
                            <ul class="nav navbar-nav">
                                <li><a href="index.php" class="<?= $pagina == 'index' ? 'link-active' : '' ?>">Inicio</a></li>
                                <li><a href="nosotros.php" class="<?= $pagina == 'nosotros' ? 'link-active' : '' ?>">Nosotros</a></li>
                                <li><a href="servicios.php" class="<?= in_array($pagina, ['servicios', 'servicio']) ? 'link-active' : '' ?>">Servicios</a></li>
                                <li><a href="contacto.php" class="<?= $pagina == 'contacto' ? 'link-active' : '' ?>">Contacto</a></li>
                            </ul>
                        </div>
                        <div class="navbar-header pull-right">
                            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                                <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
                            </button>
                            <div class="navbar-contact">
                                <a class="btn btn-theme btn-theme-invert no-border btn-square btn-header-cta" href="contacto.php">Pide información</a>
                            </div>
                        </div>
                    </div>
                </div>

            </section>
        </header>
