        <!-- EQUIPO -->
        <section class="section-content-block section-pure-white-bg">
            <div class="container">
                <div class="row section-heading-wrapper">
                    <div class="col-md-12 text-center">
                        <h4 class="heading-alt-style text-dark-color">Nuestro equipo</h4>
                        <span class="heading-separator heading-separator-horizontal"></span>
                        <h2 class="subheading-alt-style">Las personas detrás de Lombana Services</h2>
                    </div>
                </div>
                <div class="row equipo-grid">
                    <?php foreach ($equipo as $m): ?>
                        <div class="<?= count($equipo) >= 4 ? 'col-md-3' : 'col-md-4' ?> col-sm-6 col-xs-12">
                            <article class="miembro wow fadeInUp">
                                <figure><img src="<?= e($m['foto']) ?>" alt="<?= e($m['nombre']) ?>"></figure>
                                <div class="miembro-info">
                                    <h3><?= e($m['nombre']) ?></h3>
                                    <span><?= e($m['cargo']) ?></span>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
