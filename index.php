<?php include "include/head.php"; ?>
<?php include "include/header.php"; ?>

        <!-- PORTADA -->
        <section class="hero-lombana" style="background-image:url('images/lombana/portada.jpg');">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-sm-10 hero-texto wow fadeInLeft">
                        <span class="hero-etiqueta">Lombana Services SL · Guinea Ecuatorial</span>
                        <h1>Comercio internacional, logística y asesoramiento jurídico</h1>
                        <p>Soluciones integrales para empresas de todos los tamaños: facilitamos el tránsito y la gestión aduanera, optimizamos sus exportaciones e importaciones y le defendemos ante la ley.</p>
                        <a href="servicios.php" class="btn btn-theme btn-square">Nuestros servicios</a>
                        <a href="https://wa.me/<?= e($empresa['whatsapp']) ?>?text=Hola,%20quisiera%20informaci%C3%B3n%20sobre%20sus%20servicios." target="_blank" rel="noopener" class="btn btn-theme btn-theme-white btn-invert"><i class="fa fa-whatsapp"></i> Escríbenos</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- QUIÉNES SOMOS -->
        <section class="section-content-block section-pure-white-bg">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <h4 class="heading-alt-style text-dark-color">Quiénes somos</h4>
                        <h2 class="block-heading-title margin-top-12 text-dark-color">Una empresa especializada en soluciones integrales</h2>
                        <p><strong>Lombana Services SL</strong> es una empresa especializada en ofrecer soluciones integrales en el ámbito del comercio internacional, la logística y el asesoramiento empresarial. Con sede en Guinea Ecuatorial, trabajamos para facilitar el tránsito y la gestión aduanera, así como optimizar los procesos de exportación e importación para empresas de todos los tamaños.</p>
                        <p>Con una sólida trayectoria en la resolución de más de un centenar de expedientes en los principales órganos jurisdiccionales del país, incluyendo Malabo, Bata y Ebibeyin, nos hemos posicionado como un referente en el ámbito legal.</p>
                        <a href="nosotros.php" class="btn btn-theme btn-square margin-top-24">Conócenos</a>
                    </div>
                    <div class="col-md-6 col-sm-12">
                        <figure class="foto-marco wow fadeInRight">
                            <img src="images/lombana/nosotros.jpg" alt="Equipo de Lombana Services SL" class="img-responsive">
                        </figure>
                    </div>
                </div>
            </div>
        </section>

        <!-- CIFRAS -->
        <section class="section-content-block section-content-block-minimal cifras-lombana">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <div class="counter-block-2 light-counter-layout counter-border">
                            <i class="icon fa fa-gavel"></i>
                            <div class="count-info">
                                <span class="counter">100</span><span class="counter-postfix">+</span>
                                <p>Expedientes resueltos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <div class="counter-block-2 light-counter-layout counter-border">
                            <i class="icon fa fa-map-marker"></i>
                            <div class="count-info">
                                <span class="counter">3</span>
                                <p>Sedes judiciales: Malabo, Bata y Ebibeyin</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <div class="counter-block-2 light-counter-layout counter-border">
                            <i class="icon fa fa-briefcase"></i>
                            <div class="count-info">
                                <span class="counter"><?= count($servicios) ?></span>
                                <p>Áreas de servicio</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICIOS -->
        <section class="section-content-block section-secondary-bg">
            <div class="container">
                <div class="row section-heading-wrapper">
                    <div class="col-md-12 text-center">
                        <h4 class="heading-alt-style text-dark-color">Servicios</h4>
                        <span class="heading-separator heading-separator-horizontal"></span>
                        <h2 class="subheading-alt-style">Todo lo que su empresa necesita, en un solo lugar</h2>
                    </div>
                </div>
                <div class="row servicios-grid">
                    <?php foreach ($servicios as $slug => $s): ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <a href="servicio.php?s=<?= e($slug) ?>" class="tarjeta-servicio wow fadeInUp">
                                <span class="tarjeta-icono"><i class="fa <?= e($s['icono']) ?>"></i></span>
                                <h3><?= e($s['titulo']) ?></h3>
                                <p><?= e($s['resumen']) ?></p>
                                <span class="tarjeta-mas">Ver más <i class="fa fa-long-arrow-right"></i></span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <a href="contacto.php" class="tarjeta-servicio tarjeta-cta">
                            <span class="tarjeta-icono"><i class="fa fa-comments-o"></i></span>
                            <h3>¿Necesita otro servicio?</h3>
                            <p>Cuéntenos su caso y le proponemos la mejor solución para su empresa.</p>
                            <span class="tarjeta-mas">Contactar <i class="fa fa-long-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

<?php include "include/equipo.php"; ?>

        <!-- POR QUÉ ELEGIRNOS -->
        <section class="section-content-block section-secondary-bg">
            <div class="container">
                <div class="row section-heading-wrapper">
                    <div class="col-md-12 text-center">
                        <h4 class="heading-alt-style text-dark-color">¿Por qué elegirnos?</h4>
                        <span class="heading-separator heading-separator-horizontal"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 col-sm-4">
                        <div class="motivo">
                            <i class="fa fa-globe"></i>
                            <h4>Visión integral</h4>
                            <p>Unimos comercio internacional, logística, aduanas y derecho para resolver cada operación de principio a fin.</p>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4">
                        <div class="motivo">
                            <i class="fa fa-balance-scale"></i>
                            <h4>Experiencia comprobada</h4>
                            <p>Más de un centenar de expedientes resueltos en los principales órganos jurisdiccionales del país.</p>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4">
                        <div class="motivo">
                            <i class="fa fa-handshake-o"></i>
                            <h4>Para empresas de todos los tamaños</h4>
                            <p>Adaptamos cada servicio a las necesidades reales de nuestros clientes, con cercanía y compromiso.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- LLAMADA A LA ACCIÓN -->
        <section class="cta-lombana">
            <div class="container text-center">
                <h2><?= e($empresa['eslogan']) ?></h2>
                <p><?= e($empresa['lema']) ?></p>
                <a href="contacto.php" class="btn btn-theme btn-theme-white btn-invert btn-square">Contáctanos</a>
            </div>
        </section>

<?php include "include/footer.php"; ?>
