<?php
// Página individual de cada servicio: /servicios/<slug> (reescrito por .htaccess a servicio.php?slug=<slug>)
ini_set('display_errors', '0');
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/servicios-data.php';

$slug = (string) ($_GET['slug'] ?? '');
$servicio = SERVICIOS[$slug] ?? null;
if (!$servicio) {
    http_response_code(404);
    header('Location: ' . site_base() . 'services.html');
    exit;
}

$modalidades = [
    'ninos' => 'Presencial en San Juan de Lurigancho. Online según la edad y el caso.',
    'adultos' => 'Presencial en San Juan de Lurigancho u online por videollamada.',
    'talleres' => 'Presencial en San Juan de Lurigancho.',
];
$titulo = $servicio['titulo'];
$waTexto = rawurlencode("Hola, quisiera información sobre: {$titulo}.");
$url = "https://centropsicologicomagusa.com/servicios/{$slug}";

$pageTitle = "{$titulo} en San Juan de Lurigancho | Magusa Arcoiris de Esperanza";
$pageDescription = mb_substr(trim(strip_tags(explode('</p>', $servicio['contenido'])[0])), 0, 150) . ' Presencial en SJL u online.';
$pageCanonical = $url;
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $titulo,
    'serviceType' => 'Atención psicológica',
    'url' => $url,
    'areaServed' => 'San Juan de Lurigancho, Lima',
    'provider' => [
        '@type' => 'MedicalBusiness',
        'name' => 'Centro Psicológico Magusa Arcoiris de Esperanza',
        'telephone' => '+51946484908',
        'url' => 'https://centropsicologicomagusa.com/',
    ],
];
$pageExtraHead = '    <script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";

$relacionados = array_filter(SERVICIOS, fn($s, $k) => $s['categoria'] === $servicio['categoria'] && $k !== $slug, ARRAY_FILTER_USE_BOTH);
$base = site_base();
layout_header();
?>
    <main id="contenido">
      <section class="hero-wrap hero-wrap-2 hero-bg5">
        <div class="overlay"></div>
        <div class="container">
          <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 mb-5 text-center">
              <p class="breadcrumbs mb-0"><span class="mr-2"><a href="<?= $base ?>index.html">Inicio <i class="fa fa-chevron-right" aria-hidden="true"></i></a></span> <span class="mr-2"><a href="<?= $base ?>services.html">Servicios <i class="fa fa-chevron-right" aria-hidden="true"></i></a></span> <span><?= h($titulo) ?></span></p>
              <h1 class="mb-0 bread"><?= h($titulo) ?></h1>
            </div>
          </div>
        </div>
      </section>

      <section class="ftco-section servicio-detalle">
        <div class="container">
          <div class="row">
            <article class="col-lg-8">
              <img class="servicio-detalle__img" src="<?= $base . h($servicio['imagen']) ?>" alt="<?= h($titulo) ?> en el Centro Psicológico Magusa Arcoiris de Esperanza" width="800" height="450" loading="eager">
              <p class="servicio-detalle__cat"><?= h(SERVICIO_CATEGORIAS[$servicio['categoria']]) ?></p>
              <h2><?= h($titulo) ?> en San Juan de Lurigancho</h2>
              <div class="servicio-detalle__texto">
                <?= $servicio['contenido'] ?>
              </div>
              <p class="servicio-detalle__modalidad"><span class="fa fa-map-marker mr-2" aria-hidden="true"></span><strong>Modalidad:</strong> <?= h($modalidades[$servicio['categoria']]) ?></p>
              <p><strong>Medios de pago:</strong> Yape, Plin, transferencia bancaria o efectivo.</p>
              <div class="value-inline">
                <p class="value-inline__title">Invierte en ti: tú eres tu mayor valor.</p>
                <p>Escríbenos y te enviamos la tarifa, los horarios disponibles y las facilidades de pago.</p>
                <a href="https://wa.me/51946484908?text=<?= $waTexto ?>" class="btn btn-primary py-3 px-4" target="_blank" rel="noopener"><span class="fa fa-whatsapp mr-2" aria-hidden="true"></span>Consultar tarifa y horarios</a>
                <a href="<?= $base ?>contact.html" class="btn btn-white py-3 px-4">Enviar un mensaje</a>
              </div>
            </article>
            <aside class="col-lg-4 servicio-detalle__aside" aria-label="Servicios relacionados">
              <h2 class="h5">Otros servicios de <?= h(mb_strtolower(SERVICIO_CATEGORIAS[$servicio['categoria']])) ?></h2>
              <ul class="list-unstyled">
                <?php foreach ($relacionados as $k => $s): ?>
                  <li><a href="<?= $base ?>servicios/<?= h($k) ?>"><span class="fa fa-chevron-right mr-2" aria-hidden="true"></span><?= h($s['titulo']) ?></a></li>
                <?php endforeach; ?>
              </ul>
              <p class="mt-4"><a href="<?= $base ?>index.html#preguntas-frecuentes">Preguntas frecuentes</a></p>
            </aside>
          </div>
        </div>
      </section>
<?php layout_footer();
