        <section class="page-header page-header-lombana">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 text-center">
                        <h3><?= e($encabezado) ?></h3>
                        <p class="page-breadcrumb">
                            <a href="index.php">Inicio</a>
                            <?php if (!empty($miga_padre)): ?> / <a href="<?= e($miga_padre[1]) ?>"><?= e($miga_padre[0]) ?></a><?php endif; ?>
                            / <?= e($encabezado) ?>
                        </p>
                    </div>
                </div>
            </div>
        </section>
