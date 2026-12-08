<?php
// Libro de Reclamaciones virtual (Código de Protección y Defensa del Consumidor, Ley N.° 29571,
// y su reglamento D.S. N.° 011-2011-PCM y modificatorias).
// Cada hoja se guarda en blog-data/reclamos/ (carpeta bloqueada al público) y se envía por correo
// al centro y una copia al consumidor.

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

ini_set('display_errors', '0');
session_start();

require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/rate-limit.php';

const RECLAMOS_DIR = __DIR__ . '/blog-data/reclamos';
const PROVEEDOR = [
    'razon_social' => 'Centro Psicológico Magusa Arcoiris de Esperanza S.A.C.',
    'ruc' => '20615757030',
    'domicilio' => 'Jr. Nevado Huandoy 259, Las Flores, San Juan de Lurigancho, Lima',
];

if (empty($_SESSION['reclamo_csrf'])) {
    $_SESSION['reclamo_csrf'] = bin2hex(random_bytes(32));
}

function campo_r(string $key): string
{
    return trim((string) ($_POST[$key] ?? ''));
}

function siguiente_correlativo(): string
{
    if (!is_dir(RECLAMOS_DIR)) {
        mkdir(RECLAMOS_DIR, 0755, true);
    }
    $fp = fopen(RECLAMOS_DIR . '/contador.txt', 'c+');
    flock($fp, LOCK_EX);
    $n = (int) stream_get_contents($fp) + 1;
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, (string) $n);
    flock($fp, LOCK_UN);
    fclose($fp);
    return str_pad((string) $n, 6, '0', STR_PAD_LEFT) . '-' . date('Y');
}

$errores = [];
$enviado = null;
$old = $_POST;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!hash_equals($_SESSION['reclamo_csrf'], (string) ($_POST['csrf'] ?? ''))) {
        $errores[] = 'La sesión del formulario expiró. Recarga la página e intenta de nuevo.';
    } elseif (campo_r('website') !== '') {
        $errores[] = 'No se pudo registrar la hoja.';
    } elseif (rate_limit_exceeded('reclamos', 5, 3600)) {
        $errores[] = 'Has registrado varias hojas seguidas. Intenta nuevamente en un rato.';
    }

    $datos = [
        'nombre' => campo_r('nombre'),
        'tipo_doc' => campo_r('tipo_doc'),
        'num_doc' => campo_r('num_doc'),
        'domicilio' => campo_r('domicilio'),
        'telefono' => campo_r('telefono'),
        'email' => campo_r('email'),
        'apoderado' => campo_r('apoderado'),
        'bien_tipo' => campo_r('bien_tipo'),
        'monto' => campo_r('monto'),
        'descripcion' => campo_r('descripcion'),
        'tipo' => campo_r('tipo'),
        'detalle' => campo_r('detalle'),
        'pedido' => campo_r('pedido'),
    ];

    if (!$errores) {
        foreach (['nombre' => 'Nombre completo', 'num_doc' => 'N.° de documento', 'domicilio' => 'Domicilio', 'email' => 'Correo electrónico', 'descripcion' => 'Descripción del servicio', 'detalle' => 'Detalle', 'pedido' => 'Pedido'] as $k => $label) {
            if ($datos[$k] === '') {
                $errores[] = "Completa el campo «{$label}».";
            }
        }
        if ($datos['email'] !== '' && !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo electrónico no es válido.';
        }
        if (!in_array($datos['tipo_doc'], ['DNI', 'CE', 'Pasaporte'], true)) {
            $errores[] = 'Selecciona el tipo de documento.';
        }
        if (!in_array($datos['bien_tipo'], ['Servicio', 'Producto'], true)) {
            $errores[] = 'Indica si se trata de un servicio o un producto.';
        }
        if (!in_array($datos['tipo'], ['Reclamo', 'Queja'], true)) {
            $errores[] = 'Indica si es un reclamo o una queja.';
        }
        if (campo_r('acepto') !== 'si') {
            $errores[] = 'Debes aceptar el tratamiento de tus datos para registrar la hoja.';
        }
        foreach ($datos as $k => $v) {
            if (mb_strlen($v) > 3000) {
                $errores[] = 'Uno de los campos es demasiado largo.';
                break;
            }
        }
    }

    if (!$errores) {
        $numero = siguiente_correlativo();
        $registro = ['numero' => $numero, 'fecha' => date('Y-m-d H:i:s'), 'proveedor' => PROVEEDOR] + $datos;
        file_put_contents(RECLAMOS_DIR . "/{$numero}.json", json_encode($registro, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        rate_limit_hit('reclamos', 3600);

        // Correo al centro con copia al consumidor (si el correo no está configurado, la hoja queda guardada igual)
        $configFile = __DIR__ . '/mail-config.php';
        if (is_file($configFile)) {
            $config = require $configFile;
            require __DIR__ . '/recursos/mailer/Exception.php';
            require __DIR__ . '/recursos/mailer/PHPMailer.php';
            require __DIR__ . '/recursos/mailer/SMTP.php';
            $filas = '';
            $etiquetas = ['nombre' => 'Nombre', 'tipo_doc' => 'Tipo de documento', 'num_doc' => 'N.° de documento', 'domicilio' => 'Domicilio', 'telefono' => 'Teléfono', 'email' => 'Correo', 'apoderado' => 'Padre, madre o apoderado', 'bien_tipo' => 'Bien contratado', 'monto' => 'Monto reclamado (S/)', 'descripcion' => 'Descripción', 'tipo' => 'Tipo', 'detalle' => 'Detalle', 'pedido' => 'Pedido del consumidor'];
            foreach ($etiquetas as $k => $label) {
                $filas .= '<tr><th align="left" style="padding:4px 12px 4px 0">' . h($label) . '</th><td>' . nl2br(h($datos[$k])) . '</td></tr>';
            }
            $cuerpo = '<h2>Hoja de Reclamación N.° ' . h($numero) . '</h2>'
                . '<p><strong>' . h(PROVEEDOR['razon_social']) . '</strong> · RUC ' . PROVEEDOR['ruc'] . '<br>' . h(PROVEEDOR['domicilio']) . '</p>'
                . '<p>Fecha: ' . date('d/m/Y H:i') . '</p><table>' . $filas . '</table>'
                . '<p>El proveedor responderá en un plazo no mayor a quince (15) días hábiles.</p>';
            try {
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = $config['smtp_host'];
                $mail->SMTPAuth = true;
                $mail->Username = $config['smtp_user'];
                $mail->Password = $config['smtp_pass'];
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port = $config['smtp_port'];
                $mail->CharSet = 'UTF-8';
                $mail->setFrom($config['from_email'], $config['from_name']);
                $mail->addAddress($config['to_email'], $config['to_name']);
                $mail->addCC($datos['email'], $datos['nombre']);
                $mail->isHTML(true);
                $mail->Subject = 'Libro de Reclamaciones - Hoja N.° ' . $numero;
                $mail->Body = $cuerpo;
                $mail->send();
            } catch (Exception $e) {
                error_log('libro-reclamaciones mail error: ' . $e->getMessage());
            }
        }
        $enviado = $numero;
        $old = [];
        $_SESSION['reclamo_csrf'] = bin2hex(random_bytes(32));
    }
}

function old(string $k): string
{
    global $old;
    return h((string) ($old[$k] ?? ''));
}

function sel(string $k, string $v): string
{
    global $old;
    return (($old[$k] ?? '') === $v) ? ' selected' : '';
}

$pageTitle = 'Libro de Reclamaciones | Centro Psicológico Magusa Arcoiris de Esperanza';
$pageDescription = 'Libro de Reclamaciones virtual del Centro Psicológico Magusa Arcoiris de Esperanza S.A.C., RUC 20615757030.';
$pageCanonical = 'https://centropsicologicomagusa.com/libro-reclamaciones.php';
layout_header();
?>
    <main id="contenido">
      <section class="hero-wrap hero-wrap-2 hero-bg5">
        <div class="overlay"></div>
        <div class="container">
          <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 mb-5 text-center">
              <p class="breadcrumbs mb-0"><span class="mr-2"><a href="index.html">Inicio <i class="fa fa-chevron-right" aria-hidden="true"></i></a></span> <span>Libro de Reclamaciones <i class="fa fa-chevron-right" aria-hidden="true"></i></span></p>
              <h1 class="mb-0 bread">Libro de Reclamaciones</h1>
            </div>
          </div>
        </div>
      </section>

      <section class="ftco-section">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-9 legal-text">
              <?php if ($enviado): ?>
                <div class="alert-box alert-box--ok" role="status">
                  <h2>Hoja de Reclamación N.° <?= h($enviado) ?> registrada</h2>
                  <p>Hemos recibido tu <?= h($_POST['tipo'] ?? 'reclamo') ?>. Enviamos una copia a tu correo electrónico. Te responderemos en un plazo no mayor a <strong>15 días hábiles</strong>.</p>
                  <p><a href="index.html">Volver al inicio</a></p>
                </div>
              <?php else: ?>
                <div class="proveedor-box">
                  <p><strong><?= h(PROVEEDOR['razon_social']) ?></strong><br>
                    RUC <?= h(PROVEEDOR['ruc']) ?><br>
                    <?= h(PROVEEDOR['domicilio']) ?></p>
                  <p class="mb-0">Fecha: <?= date('d/m/Y') ?> · El número de hoja se asigna al registrarla.</p>
                </div>

                <?php if ($errores): ?>
                  <div class="alert-box alert-box--error" role="alert">
                    <p><strong>Revisa lo siguiente:</strong></p>
                    <ul><?php foreach ($errores as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul>
                  </div>
                <?php endif; ?>

                <form method="post" class="reclamo-form" novalidate>
                  <input type="hidden" name="csrf" value="<?= h($_SESSION['reclamo_csrf']) ?>">
                  <div class="hp-field" aria-hidden="true"><label for="website">No completar</label><input type="text" name="website" id="website" tabindex="-1" autocomplete="off"></div>

                  <fieldset>
                    <legend>1. Identificación del consumidor reclamante</legend>
                    <div class="form-row">
                      <div class="form-group col-md-12">
                        <label for="nombre">Nombre completo *</label>
                        <input class="form-control" id="nombre" name="nombre" autocomplete="name" required value="<?= old('nombre') ?>">
                      </div>
                      <div class="form-group col-md-4">
                        <label for="tipo_doc">Tipo de documento *</label>
                        <select class="form-control" id="tipo_doc" name="tipo_doc" required>
                          <option value="DNI"<?= sel('tipo_doc', 'DNI') ?>>DNI</option>
                          <option value="CE"<?= sel('tipo_doc', 'CE') ?>>Carné de extranjería</option>
                          <option value="Pasaporte"<?= sel('tipo_doc', 'Pasaporte') ?>>Pasaporte</option>
                        </select>
                      </div>
                      <div class="form-group col-md-8">
                        <label for="num_doc">N.° de documento *</label>
                        <input class="form-control" id="num_doc" name="num_doc" required maxlength="15" value="<?= old('num_doc') ?>">
                      </div>
                      <div class="form-group col-md-12">
                        <label for="domicilio">Domicilio *</label>
                        <input class="form-control" id="domicilio" name="domicilio" autocomplete="street-address" required value="<?= old('domicilio') ?>">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="telefono">Teléfono</label>
                        <input class="form-control" id="telefono" name="telefono" type="tel" autocomplete="tel" value="<?= old('telefono') ?>">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="email">Correo electrónico *</label>
                        <input class="form-control" id="email" name="email" type="email" autocomplete="email" required value="<?= old('email') ?>">
                      </div>
                      <div class="form-group col-md-12">
                        <label for="apoderado">Padre, madre o apoderado (solo si el consumidor es menor de edad)</label>
                        <input class="form-control" id="apoderado" name="apoderado" value="<?= old('apoderado') ?>">
                      </div>
                    </div>
                  </fieldset>

                  <fieldset>
                    <legend>2. Identificación del bien contratado</legend>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="bien_tipo">Tipo *</label>
                        <select class="form-control" id="bien_tipo" name="bien_tipo" required>
                          <option value="Servicio"<?= sel('bien_tipo', 'Servicio') ?>>Servicio</option>
                          <option value="Producto"<?= sel('bien_tipo', 'Producto') ?>>Producto</option>
                        </select>
                      </div>
                      <div class="form-group col-md-6">
                        <label for="monto">Monto reclamado (S/)</label>
                        <input class="form-control" id="monto" name="monto" inputmode="decimal" value="<?= old('monto') ?>">
                      </div>
                      <div class="form-group col-md-12">
                        <label for="descripcion">Descripción del servicio *</label>
                        <input class="form-control" id="descripcion" name="descripcion" required placeholder="Ej.: Evaluación psicológica infantil" value="<?= old('descripcion') ?>">
                      </div>
                    </div>
                  </fieldset>

                  <fieldset>
                    <legend>3. Detalle de la reclamación y pedido del consumidor</legend>
                    <div class="form-group">
                      <span class="d-block mb-2">Tipo *</span>
                      <label class="radio-inline"><input type="radio" name="tipo" value="Reclamo"<?= (($old['tipo'] ?? 'Reclamo') === 'Reclamo') ? ' checked' : '' ?>> <strong>Reclamo:</strong> disconformidad relacionada con el servicio contratado.</label><br>
                      <label class="radio-inline"><input type="radio" name="tipo" value="Queja"<?= (($old['tipo'] ?? '') === 'Queja') ? ' checked' : '' ?>> <strong>Queja:</strong> malestar o descontento con la atención al público, no relacionado con el servicio.</label>
                    </div>
                    <div class="form-group">
                      <label for="detalle">Detalle *</label>
                      <textarea class="form-control" id="detalle" name="detalle" rows="5" required><?= old('detalle') ?></textarea>
                    </div>
                    <div class="form-group">
                      <label for="pedido">Pedido *</label>
                      <textarea class="form-control" id="pedido" name="pedido" rows="3" required><?= old('pedido') ?></textarea>
                    </div>
                  </fieldset>

                  <div class="form-group form-consent">
                    <input type="checkbox" name="acepto" id="acepto" value="si" required>
                    <label for="acepto" class="mb-0">Autorizo el tratamiento de mis datos personales para atender esta hoja de reclamación, según la <a href="privacidad.html">política de privacidad</a> (Ley N.° 29733).</label>
                  </div>

                  <p class="small text-muted">La formulación del reclamo no impide acudir a otras vías de solución de controversias ni es requisito previo para interponer una denuncia ante el INDECOPI. El proveedor deberá dar respuesta al reclamo en un plazo no mayor a quince (15) días hábiles.</p>

                  <button type="submit" class="btn btn-primary py-3 px-4">Registrar hoja de reclamación</button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>
<?php layout_footer();
