<?php
// Cabecera HTML común. Antes de incluirlo, define $titulo y $descripcion.
require_once __DIR__ . '/datos.php';
$titulo = isset($titulo) ? $titulo . ' | ' . $empresa['nombre'] : $empresa['nombre'] . ' - Guinea Ecuatorial';
$descripcion = isset($descripcion) ? $descripcion : 'Lombana Services SL: asesoramiento jurídico, tránsito de aduana, exportación e importación de betún, logística y mantenimiento de espacios verdes en Guinea Ecuatorial.';
$pagina = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <title><?= e($titulo) ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="<?= e($descripcion) ?>">
        <meta property="og:title" content="<?= e($titulo) ?>">
        <meta property="og:description" content="<?= e($descripcion) ?>">
        <meta property="og:image" content="images/lombana/equipo.jpg">
        <link rel="icon" type="image/png" href="images/lombana/favicon.png" />

        <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" />
        <link href="css/owl.carousel.css" rel="stylesheet" type="text/css" />
        <link href="css/owl.theme.css" rel="stylesheet" type="text/css" />
        <link href="css/animate.css" rel="stylesheet" type="text/css" />
        <link href="css/venobox.css" rel="stylesheet" type="text/css" />
        <link href="css/styles.css" rel="stylesheet" type="text/css" />
        <link href="css/lombana.css" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <div id="preloader">
            <span class="cargador"></span>
        </div>
