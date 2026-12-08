<?php
// Encabezado y pie comunes de las páginas PHP del sitio.
// Generado a partir de privacidad.html: si cambias el menú o el pie allí, actualízalos también aquí.
// Uso: $pageTitle, $pageDescription, ($pageCanonical, $pageExtraHead) y luego layout_header(); ... layout_footer();

if (!function_exists('h')) {
    function h(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

// Ruta base del sitio (funciona en la raíz del dominio o en una subcarpeta)
function site_base(): string
{
    $root = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
    $rel = ($docRoot !== '' && str_starts_with($root, $docRoot)) ? substr($root, strlen($docRoot)) : '';
    return rtrim($rel, '/') . '/';
}

function layout_header(): void
{
    global $pageTitle, $pageDescription, $pageCanonical, $pageExtraHead;
    $base = site_base();
?><!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?></title>
    <meta name="description" content="<?= h($pageDescription) ?>">
<?php if (!empty($pageCanonical)): ?>    <link rel="canonical" href="<?= h($pageCanonical) ?>">
<?php endif; ?>
    <meta name="theme-color" content="#1f7a66">

    <link rel="icon" href="<?= $base ?>favicon.ico" sizes="any">
    <link rel="icon" href="<?= $base ?>images/favicon-32.png" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="<?= $base ?>apple-touch-icon.png">

    <link rel="preload" as="image" href="<?= $base ?>images/bg_5-900.webp" media="(max-width: 767.98px)" fetchpriority="high">
    <link rel="preload" as="image" href="<?= $base ?>images/bg_5.webp" media="(min-width: 768px)" fetchpriority="high">
    <link rel="preload" href="<?= $base ?>fonts/lato/lato-400.woff2" as="font" type="font/woff2" crossorigin>

    <link rel="stylesheet" href="<?= $base ?>css/style.min.css?v=20261201">
    <link rel="stylesheet" href="<?= $base ?>css/enhancements.css?v=20261201">
    <!-- Sin JavaScript las animaciones de entrada nunca se disparan: mostramos el contenido -->
    <noscript><style>.ftco-animate{opacity:1;visibility:visible}</style></noscript>
<?= $pageExtraHead ?? '' ?>
  </head>
  <body>
    <a href="#contenido" class="sr-only sr-only-focusable skip-link">Saltar al contenido</a>

    <div class="wrap">
      <div class="container">
        <div class="row">
          <div class="col-md-6 d-flex align-items-center">
            <p class="mb-0 phone pl-md-2">
              <a href="tel:+51946484908" class="mr-2"><span class="fa fa-phone mr-1" aria-hidden="true"></span>946 484 908</a>
              <a href="<?= $base ?>index.html#SectionInformacion" class="d-none d-md-inline"><span class="fa fa-clock-o mr-1" aria-hidden="true"></span>L-V: 8:00 a.m. – 10:00 p.m. | S: 9:00 a.m. – 6:00 p.m. | D: previa coordinación</a>
            </p>
          </div>
          <div class="col-md-6 d-flex justify-content-md-end">
            <div class="social-media">
              <p class="mb-0 d-flex">
                <a href="https://www.facebook.com/profile.php?id=61574303079409" class="d-flex align-items-center justify-content-center" target="_blank" rel="noopener" aria-label="Facebook"><span class="fa fa-facebook" aria-hidden="true"></span></a>
                <a href="https://wa.me/51946484908" class="d-flex align-items-center justify-content-center" target="_blank" rel="noopener" aria-label="WhatsApp"><span class="fa fa-whatsapp" aria-hidden="true"></span></a>
                <a href="https://www.instagram.com/magusaarcoiris/" class="d-flex align-items-center justify-content-center" target="_blank" rel="noopener" aria-label="Instagram"><span class="fa fa-instagram" aria-hidden="true"></span></a>
                <a href="https://www.youtube.com/@centropsicologicomaguesperanza" class="d-flex align-items-center justify-content-center" target="_blank" rel="noopener" aria-label="YouTube"><span class="fa fa-youtube" aria-hidden="true"></span></a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar" aria-label="Menú principal">
      <div class="container">
        <a class="navbar-brand" href="<?= $base ?>index.html">
          <div class="cont-logo">
            <img src="<?= $base ?>images/magusa3-nav.webp" alt="Centro Psicológico Magusa Arcoiris de Esperanza" width="223" height="60">
          </div>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Abrir menú">
          <span class="fa fa-bars" aria-hidden="true"></span> Menú
        </button>

        <div class="collapse navbar-collapse" id="ftco-nav">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a href="<?= $base ?>index.html" class="nav-link">Inicio</a></li>
            <li class="nav-item"><a href="<?= $base ?>about.html" class="nav-link">Nosotros</a></li>
            <li class="nav-item"><a href="<?= $base ?>services.html" class="nav-link">Servicios</a></li>
            <li class="nav-item"><a href="<?= $base ?>blog.php" class="nav-link">Blog</a></li>
            <li class="nav-item"><a href="<?= $base ?>contact.html" class="nav-link">Contacto</a></li>
          </ul>
        </div>
      </div>
    </nav>

<?php
}

function layout_footer(): void
{
    $base = site_base();
?>
    </main>

    <footer class="ftco-footer">
      <div class="container">
        <div class="row mb-5">
          <div class="col-sm-12 col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2 logo"><a href="<?= $base ?>index.html">Centro Psicológico Magusa Arcoiris de Esperanza</a></h2>
              <p>Comprometidos 100 % con tu bienestar.</p>
              <ul class="ftco-footer-social list-unstyled mt-2">
                <li class="ftco-animate"><a href="https://www.facebook.com/profile.php?id=61574303079409" class="social-fb" target="_blank" rel="noopener" aria-label="Facebook"><span class="fa fa-facebook" aria-hidden="true"></span></a></li>
                <li class="ftco-animate"><a href="https://wa.me/51946484908" class="social-wsp" target="_blank" rel="noopener" aria-label="WhatsApp"><span class="fa fa-whatsapp" aria-hidden="true"></span></a></li>
                <li class="ftco-animate"><a href="https://www.instagram.com/magusaarcoiris/" class="social-inst" target="_blank" rel="noopener" aria-label="Instagram"><span class="fa fa-instagram" aria-hidden="true"></span></a></li>
                <li class="ftco-animate"><a href="https://www.youtube.com/@centropsicologicomaguesperanza" class="social-yt" target="_blank" rel="noopener" aria-label="YouTube"><span class="fa fa-youtube" aria-hidden="true"></span></a></li>
              </ul>
            </div>
          </div>
          <div class="col-sm-12 col-md">
            <div class="ftco-footer-widget mb-4 ml-md-4">
              <h2 class="ftco-heading-2">Explorar</h2>
              <ul class="list-unstyled">
                <li><a href="<?= $base ?>index.html"><span class="fa fa-chevron-right mr-2" aria-hidden="true"></span>Inicio</a></li>
                <li><a href="<?= $base ?>about.html"><span class="fa fa-chevron-right mr-2" aria-hidden="true"></span>Nosotros</a></li>
                <li><a href="<?= $base ?>services.html"><span class="fa fa-chevron-right mr-2" aria-hidden="true"></span>Servicios</a></li>
                <li><a href="<?= $base ?>test-orientacion-infantil.php"><span class="fa fa-chevron-right mr-2" aria-hidden="true"></span>Test para padres</a></li>
              </ul>
            </div>
          </div>
          <div class="col-sm-12 col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Compañía</h2>
              <ul class="list-unstyled">
                <li><a href="<?= $base ?>blog.php"><span class="fa fa-chevron-right mr-2" aria-hidden="true"></span>Blog</a></li>
                <li><a href="<?= $base ?>contact.html"><span class="fa fa-chevron-right mr-2" aria-hidden="true"></span>Contacto</a></li>
                <li><a href="<?= $base ?>privacidad.html"><span class="fa fa-chevron-right mr-2" aria-hidden="true"></span>Política de privacidad</a></li>
                <li><a href="<?= $base ?>libro-reclamaciones.php"><span class="fa fa-chevron-right mr-2" aria-hidden="true"></span>Libro de Reclamaciones</a></li>
              </ul>
            </div>
          </div>
          <div class="col-sm-12 col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">¿Tienes alguna pregunta?</h2>
              <div class="block-23 mb-3">
                <ul>
                  <li><a href="https://www.google.com/maps/search/?api=1&amp;query=Jr.+Nevado+Huandoy+259,+Las+Flores,+San+Juan+de+Lurigancho,+Lima,+Peru" target="_blank" rel="noopener"><span class="icon fa fa-map-marker" aria-hidden="true"></span><span class="text">Jr. Nevado Huandoy 259, Las Flores, San Juan de Lurigancho, Lima</span></a></li>
                  <li><a href="tel:+51946484908"><span class="icon fa fa-phone" aria-hidden="true"></span><span class="text">946 484 908</span></a></li>
                  <li><a href="mailto:centropsicologicomaguesperanza@gmail.com"><span class="icon fa fa-paper-plane pr-4" aria-hidden="true"></span><span class="text">centropsicologicomaguesperanza@gmail.com</span></a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="crisis-note" role="note">
        <div class="container">
          <p><span class="fa fa-life-ring mr-2" aria-hidden="true"></span><strong>¿Es una emergencia?</strong> No atendemos crisis. Si tú o alguien cercano está en riesgo, llama a la <a href="tel:113">Línea 113, opción 5</a> (MINSA, gratuita, 24 horas) o al <a href="tel:106">SAMU 106</a>.</p>
        </div>
      </div>
      <div class="container-fluid px-0 py-5 bg-black">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <p class="mb-0 copyright">Copyright &copy; <span class="js-year">2026</span> Todos los derechos reservados | Centro Psicológico Magusa Arcoiris de Esperanza S.A.C. · RUC 20615757030 · Plantilla por <a href="https://colorlib.com" target="_blank" rel="noopener">Colorlib</a></p>
            </div>
          </div>
        </div>
      </div>
    </footer>

    <a href="https://wa.me/51946484908?text=Hola%2C%20quisiera%20informaci%C3%B3n%20sobre%20sus%20servicios." class="wa-float" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp"><span class="fa fa-whatsapp" aria-hidden="true"></span></a>

    <script src="<?= $base ?>js/jquery-3.7.1.min.js"></script>
    <script src="<?= $base ?>js/bootstrap.min.js"></script>
    <script src="<?= $base ?>js/jquery.waypoints.min.js"></script>
    <script src="<?= $base ?>js/main.js?v=20261201"></script>
    <script src="<?= $base ?>js/analytics.js?v=20261201" defer></script>
  </body>
</html>
<?php
}
