<?php
$titulo = 'Nosotros';
$descripcion = 'Conoce Lombana Services SL: soluciones integrales en comercio internacional, logística y asesoramiento empresarial y jurídico en Guinea Ecuatorial.';
include "include/head.php";
include "include/header.php";
$encabezado = 'Nosotros';
include "include/cabecera-pagina.php";
?>

        <section class="section-content-block">
            <div class="container">
                <div class="row">
                    <div class="col-md-7 col-sm-12">
                        <h2 class="block-heading-title text-dark-color">Quiénes somos</h2>
                        <p><strong>Lombana Services SL</strong> es una empresa especializada en ofrecer soluciones integrales en el ámbito del comercio internacional, la logística y el asesoramiento empresarial.</p>
                        <p>Con sede en Guinea Ecuatorial, trabajamos para facilitar el tránsito y la gestión aduanera, así como optimizar los procesos de exportación e importación para empresas de todos los tamaños.</p>
                        <p>Con una sólida trayectoria en la resolución de más de un centenar de expedientes en los principales órganos jurisdiccionales del país, incluyendo Malabo, Bata y Ebibeyin, hemos logrado posicionarnos como un referente en el ámbito legal. Nuestra especialización abarca una amplia gama de disciplinas del Derecho Público y Privado, garantizando a nuestros clientes una defensa y un asesoramiento eficaz en cada uno de los procesos.</p>

                        <blockquote class="cita-lombana">
                            <strong><?= e($empresa['eslogan']) ?></strong><br>
                            <?= e($empresa['lema']) ?>
                        </blockquote>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <figure class="foto-marco">
                            <img src="images/lombana/equipo.jpg" alt="Equipo de Lombana Services SL" class="img-responsive">
                        </figure>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-content-block section-secondary-bg">
            <div class="container">
                <div class="row section-heading-wrapper">
                    <div class="col-md-12 text-center">
                        <h4 class="heading-alt-style text-dark-color">Nuestras áreas de trabajo</h4>
                        <span class="heading-separator heading-separator-horizontal"></span>
                    </div>
                </div>
                <div class="row areas-grid">
                    <?php foreach ($servicios as $slug => $s): ?>
                        <div class="col-md-6 col-sm-6">
                            <div class="area-item">
                                <span class="area-icono"><i class="fa <?= e($s['icono']) ?>"></i></span>
                                <div>
                                    <h4><a href="servicio.php?s=<?= e($slug) ?>"><?= e($s['titulo']) ?></a></h4>
                                    <p><?= e($s['resumen']) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

<?php include "include/equipo.php"; ?>

        <section class="cta-lombana">
            <div class="container text-center">
                <h2>¿Hablamos de su proyecto?</h2>
                <p>Estamos a su disposición para estudiar su caso sin compromiso.</p>
                <a href="contacto.php" class="btn btn-theme btn-theme-white btn-invert btn-square">Contáctanos</a>
            </div>
        </section>

<?php include "include/footer.php"; ?>
