        <footer class="section-pure-black-bg">
            <section class="footer-widget-area footer-widget-area-bg">
                <div class="container">
                    <div class="row">

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="footer-widget">
                                <div class="footer-logo-box"><img src="images/lombana/logo.png" alt="Lombana Services SL"></div>
                                <div class="footer-about-text margin-top-16">
                                    Soluciones integrales en comercio internacional, logística y asesoramiento empresarial y jurídico, con sede en Guinea Ecuatorial.
                                </div>
                                <p class="footer-eslogan"><strong><?= e($empresa['eslogan']) ?></strong></p>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="footer-widget">
                                <div class="footer-widget-header clearfix"><h3>Servicios</h3></div>
                                <ul class="footer-useful-links full-width-list clearfix">
                                    <?php foreach ($servicios as $slug => $s): ?>
                                        <li><a href="servicio.php?s=<?= e($slug) ?>"><i class="fa fa-caret-right fa-footer"></i> <?= e($s['titulo']) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 col-xs-12">
                            <div class="footer-widget">
                                <div class="footer-widget-header clearfix"><h3>Contacto</h3></div>
                                <div class="textwidget footer-contacto">
                                    <p><i class="fa fa-phone fa-contact"></i>
                                        <?php foreach ($empresa['telefonos'] as $t): ?>
                                            <a href="<?= tel_link($t) ?>"><?= e($t) ?></a><br/>
                                        <?php endforeach; ?>
                                    </p>
                                    <p><i class="fa fa-envelope-o fa-contact"></i> <a href="mailto:<?= e($empresa['email']) ?>"><?= e($empresa['email']) ?></a></p>
                                    <p><i class="fa fa-map-marker fa-contact"></i> <?= e($empresa['direccion']) ?></p>
                                    <?php if ($empresa['horario']): ?>
                                        <p><i class="fa fa-clock-o fa-contact"></i> <?= e($empresa['horario']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <section class="footer-contents">
                <div class="container">
                    <div class="row clearfix">
                        <div class="col-md-12 text-center">
                            <p class="copyright-text">© <?= date('Y') ?> Lombana Services SL · Desarrollado por Juan de Dios Efong Caeko</p>
                        </div>
                    </div>
                </div>
            </section>
        </footer>

        <a href="https://wa.me/<?= e($empresa['whatsapp']) ?>" class="whatsapp-flotante" target="_blank" rel="noopener" title="Escríbenos por WhatsApp"><i class="fa fa-whatsapp"></i></a>
        <a id="backTop">Volver arriba</a>

        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/wow.min.js"></script>
        <script src="js/jquery.backTop.min.js"></script>
        <script src="js/waypoints.min.js"></script>
        <script src="js/waypoints-sticky.min.js"></script>
        <script src="js/owl.carousel.min.js"></script>
        <script src="js/jquery.stellar.min.js"></script>
        <script src="js/jquery.counterup.min.js"></script>
        <script src="js/venobox.min.js"></script>
        <script src="js/custom-scripts.js"></script>
    </body>
</html>
