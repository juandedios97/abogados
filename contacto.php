<?php
require_once "include/datos.php";

// ---- Envío del formulario ----
$enviado = null;
$errores = [];
$v = ['nombre' => '', 'email' => '', 'telefono' => '', 'servicio' => isset($_GET['servicio']) ? $_GET['servicio'] : '', 'mensaje' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) {
        $v[$k] = trim(isset($_POST[$k]) ? $_POST[$k] : '');
    }
    if (!empty($_POST['web'])) {             // campo trampa anti-spam
        $enviado = true;
    } else {
        if ($v['nombre'] === '')  $errores[] = 'Indique su nombre.';
        if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $errores[] = 'Indique un email válido.';
        if ($v['mensaje'] === '') $errores[] = 'Escriba su mensaje.';

        if (!$errores) {
            $servicio = isset($servicios[$v['servicio']]) ? $servicios[$v['servicio']]['titulo'] : 'General';
            $asunto = '=?UTF-8?B?' . base64_encode('Consulta web: ' . $servicio) . '?=';
            $cuerpo = "Nombre: {$v['nombre']}\nEmail: {$v['email']}\nTeléfono: {$v['telefono']}\nServicio: $servicio\n\n{$v['mensaje']}\n";
            $cabeceras = "From: web@lombanaservices.com\r\nReply-To: {$v['email']}\r\nContent-Type: text/plain; charset=UTF-8";
            $enviado = @mail($empresa['email'], $asunto, $cuerpo, $cabeceras);
        }
    }
}

$titulo = 'Contacto';
$descripcion = 'Contacta con Lombana Services SL por teléfono, email o WhatsApp.';
include "include/head.php";
include "include/header.php";
$encabezado = 'Contacto';
include "include/cabecera-pagina.php";
?>

        <section class="section-content-block">
            <div class="container">
                <div class="row">

                    <div class="col-md-5 col-sm-12">
                        <h2 class="block-heading-title text-dark-color">Hablemos</h2>
                        <p>Cuéntenos qué necesita y le responderemos lo antes posible. También puede llamarnos o escribirnos por WhatsApp.</p>

                        <div class="dato-contacto">
                            <i class="fa fa-phone"></i>
                            <div>
                                <h5>Teléfonos</h5>
                                <?php foreach ($empresa['telefonos'] as $t): ?>
                                    <a href="<?= tel_link($t) ?>"><?= e($t) ?></a><br>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="dato-contacto">
                            <i class="fa fa-envelope-o"></i>
                            <div>
                                <h5>Email</h5>
                                <a href="mailto:<?= e($empresa['email']) ?>"><?= e($empresa['email']) ?></a><br>
                                <a href="mailto:<?= e($empresa['email2']) ?>"><?= e($empresa['email2']) ?></a>
                            </div>
                        </div>
                        <div class="dato-contacto">
                            <i class="fa fa-map-marker"></i>
                            <div>
                                <h5>Dónde estamos</h5>
                                <?= e($empresa['direccion']) ?><br>
                                <small><?= e($empresa['ciudades']) ?></small>
                            </div>
                        </div>
                        <?php if ($empresa['horario']): ?>
                            <div class="dato-contacto">
                                <i class="fa fa-clock-o"></i>
                                <div><h5>Horario</h5><?= e($empresa['horario']) ?></div>
                            </div>
                        <?php endif; ?>

                        <a href="https://wa.me/<?= e($empresa['whatsapp']) ?>" target="_blank" rel="noopener" class="btn btn-theme btn-square margin-top-24"><i class="fa fa-whatsapp"></i> Escríbenos por WhatsApp</a>
                    </div>

                    <div class="col-md-7 col-sm-12">
                        <div class="caja-formulario">
                            <?php if ($enviado === true): ?>
                                <div class="alert alert-success"><i class="fa fa-check"></i> ¡Gracias! Hemos recibido su mensaje y le responderemos pronto.</div>
                            <?php elseif ($enviado === false): ?>
                                <div class="alert alert-warning">No se pudo enviar el mensaje en este momento. Por favor, escríbanos a <a href="mailto:<?= e($empresa['email']) ?>"><?= e($empresa['email']) ?></a> o por WhatsApp.</div>
                            <?php endif; ?>
                            <?php if ($errores): ?>
                                <div class="alert alert-danger"><?= implode('<br>', array_map('e', $errores)) ?></div>
                            <?php endif; ?>

                            <?php if ($enviado !== true): ?>
                            <form method="post" action="contacto.php" novalidate>
                                <div class="row">
                                    <div class="col-sm-6 form-group">
                                        <label for="nombre">Nombre *</label>
                                        <input type="text" id="nombre" name="nombre" class="form-control" value="<?= e($v['nombre']) ?>" required>
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <label for="email">Email *</label>
                                        <input type="email" id="email" name="email" class="form-control" value="<?= e($v['email']) ?>" required>
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <label for="telefono">Teléfono</label>
                                        <input type="tel" id="telefono" name="telefono" class="form-control" value="<?= e($v['telefono']) ?>">
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <label for="servicio">Servicio</label>
                                        <select id="servicio" name="servicio" class="form-control">
                                            <option value="">Consulta general</option>
                                            <?php foreach ($servicios as $slug => $s): ?>
                                                <option value="<?= e($slug) ?>" <?= $v['servicio'] == $slug ? 'selected' : '' ?>><?= e($s['titulo']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-12 form-group">
                                        <label for="mensaje">Mensaje *</label>
                                        <textarea id="mensaje" name="mensaje" rows="6" class="form-control" required><?= e($v['mensaje']) ?></textarea>
                                    </div>
                                    <div class="campo-oculto" aria-hidden="true">
                                        <input type="text" name="web" tabindex="-1" autocomplete="off">
                                    </div>
                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-theme btn-square">Enviar mensaje</button>
                                    </div>
                                </div>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>
        </section>

<?php include "include/footer.php"; ?>
