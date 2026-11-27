<?php
$titulo = 'Servicios';
$descripcion = 'Servicios de Lombana Services SL: asesoramiento jurídico, tránsito de aduana, exportación e importación de betún, mantenimiento de espacios verdes y logística.';
include "include/head.php";
include "include/header.php";
$encabezado = 'Servicios';
include "include/cabecera-pagina.php";
?>

        <section class="section-content-block section-secondary-bg">
            <div class="container">
                <div class="row section-heading-wrapper">
                    <div class="col-md-8 col-md-offset-2 text-center">
                        <h2 class="subheading-alt-style">Soluciones integrales para su empresa</h2>
                        <p>Comercio internacional, logística, aduanas y derecho: un único interlocutor para que sus operaciones avancen con seguridad.</p>
                    </div>
                </div>
                <div class="row servicios-grid">
                    <?php foreach ($servicios as $slug => $s): ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <a href="servicio.php?s=<?= e($slug) ?>" class="tarjeta-servicio">
                                <span class="tarjeta-icono"><i class="fa <?= e($s['icono']) ?>"></i></span>
                                <h3><?= e($s['titulo']) ?></h3>
                                <p><?= e($s['resumen']) ?></p>
                                <span class="tarjeta-mas">Ver más <i class="fa fa-long-arrow-right"></i></span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

<?php include "include/footer.php"; ?>
