<?php
require_once "include/datos.php";
$slug = isset($_GET['s']) ? $_GET['s'] : '';
if (!isset($servicios[$slug])) {
    header('Location: servicios.php');
    exit;
}
$s = $servicios[$slug];
$titulo = $s['titulo'];
$descripcion = $s['resumen'];
include "include/head.php";
include "include/header.php";
$encabezado = $s['titulo'];
$miga_padre = ['Servicios', 'servicios.php'];
include "include/cabecera-pagina.php";
?>

        <section class="section-content-block">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-sm-12">
                        <?php if ($s['imagen']): ?>
                            <figure class="foto-marco margin-bottom-24">
                                <img src="<?= e($s['imagen']) ?>" alt="<?= e($s['titulo']) ?>" class="img-responsive">
                            </figure>
                        <?php else: ?>
                            <div class="servicio-banda"><i class="fa <?= e($s['icono']) ?>"></i></div>
                        <?php endif; ?>

                        <h2 class="block-heading-title text-dark-color"><?= e($s['titulo']) ?></h2>
                        <p class="lead"><?= e($s['resumen']) ?></p>
                        <?php foreach ($s['texto'] as $parrafo): ?>
                            <p><?= e($parrafo) ?></p>
                        <?php endforeach; ?>

                        <ul class="lista-check">
                            <?php foreach ($s['puntos'] as $p): ?>
                                <li><i class="fa fa-check"></i> <?= e($p) ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <a href="https://wa.me/<?= e($empresa['whatsapp']) ?>?text=<?= rawurlencode('Hola, quisiera información sobre: ' . $s['titulo']) ?>" target="_blank" rel="noopener" class="btn btn-theme btn-square margin-top-24"><i class="fa fa-whatsapp"></i> Consultar por WhatsApp</a>
                        <a href="contacto.php?servicio=<?= e($slug) ?>" class="btn btn-theme btn-theme-invert btn-square margin-top-24">Enviar consulta</a>
                    </div>

                    <aside class="col-md-4 col-sm-12">
                        <div class="caja-lateral">
                            <h4>Otros servicios</h4>
                            <ul>
                                <?php foreach ($servicios as $otro => $o): ?>
                                    <li class="<?= $otro == $slug ? 'activo' : '' ?>">
                                        <a href="servicio.php?s=<?= e($otro) ?>"><i class="fa <?= e($o['icono']) ?>"></i> <?= e($o['titulo']) ?></a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="caja-lateral caja-contacto">
                            <h4>¿Hablamos?</h4>
                            <?php foreach ($empresa['telefonos'] as $t): ?>
                                <p><i class="fa fa-phone"></i> <a href="<?= tel_link($t) ?>"><?= e($t) ?></a></p>
                            <?php endforeach; ?>
                            <p><i class="fa fa-envelope-o"></i> <a href="mailto:<?= e($empresa['email']) ?>"><?= e($empresa['email']) ?></a></p>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

<?php include "include/footer.php"; ?>
