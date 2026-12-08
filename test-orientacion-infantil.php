<?php
// Test orientativo para padres: "¿Tu hijo necesita una evaluación psicológica?"
// Se calcula en el navegador: no se envía ni guarda ninguna respuesta.
require __DIR__ . '/inc/layout.php';

$preguntas = [
    'Tiene cambios bruscos de humor o rabietas más intensas que otros niños de su edad.',
    'Le cuesta concentrarse, terminar tareas o seguir instrucciones.',
    'Sus notas bajaron o la profesora comenta dificultades en clase.',
    'Muestra miedos o preocupaciones que le impiden dormir, salir o separarse de ti.',
    'Se aísla, juega poco con otros niños o le cuesta hacer amigos.',
    'Se muestra triste, llora con facilidad o dice cosas negativas de sí mismo.',
    'Reacciona con agresividad (pega, muerde, insulta) cuando se frustra.',
    'Tiene problemas de sueño o de alimentación que antes no tenía.',
    'Volvió a conductas que ya había superado (mojar la cama, hablar como bebé).',
    'Vivió un cambio importante recientemente (separación, mudanza, duelo, nuevo hermano).',
];

$pageTitle = 'Test para padres: ¿mi hijo necesita una evaluación psicológica? | Magusa Arcoiris de Esperanza';
$pageDescription = 'Test gratuito de 10 preguntas para padres. Descubre si tu hijo podría beneficiarse de una consulta o evaluación psicológica. Resultado inmediato y confidencial.';
$pageCanonical = 'https://centropsicologicomagusa.com/test-orientacion-infantil.php';
layout_header();
?>
    <main id="contenido">
      <section class="hero-wrap hero-wrap-2 hero-bg5">
        <div class="overlay"></div>
        <div class="container">
          <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 mb-5 text-center">
              <p class="breadcrumbs mb-0"><span class="mr-2"><a href="index.html">Inicio <i class="fa fa-chevron-right" aria-hidden="true"></i></a></span> <span>Test para padres <i class="fa fa-chevron-right" aria-hidden="true"></i></span></p>
              <h1 class="mb-0 bread">¿Tu hijo necesita una evaluación?</h1>
            </div>
          </div>
        </div>
      </section>

      <section class="ftco-section">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-8">
              <p class="lead">Responde pensando en las <strong>últimas 4 semanas</strong>. Toma 2 minutos, es gratis y tus respuestas no se envían ni se guardan.</p>

              <form id="testPadres" class="test-form">
                <?php foreach ($preguntas as $i => $p): $n = $i + 1; ?>
                  <fieldset class="test-q">
                    <legend><span class="test-q__num"><?= $n ?>.</span> <?= h($p) ?></legend>
                    <div class="test-q__opts">
                      <label><input type="radio" name="q<?= $n ?>" value="0" required> Nunca</label>
                      <label><input type="radio" name="q<?= $n ?>" value="1"> A veces</label>
                      <label><input type="radio" name="q<?= $n ?>" value="2"> Con frecuencia</label>
                    </div>
                  </fieldset>
                <?php endforeach; ?>
                <button type="submit" class="btn btn-primary py-3 px-4">Ver mi resultado</button>
              </form>

              <div id="testResultado" class="test-result" tabindex="-1" aria-live="polite" hidden></div>

              <p class="small text-muted mt-4">Este test es solo orientativo y no reemplaza una evaluación profesional ni constituye un diagnóstico. Si tu hijo está en riesgo, llama a la Línea 113, opción 5 (MINSA, 24 horas).</p>
            </div>
          </div>
        </div>
      </section>
    </main>

    <script>
    (function () {
      var form = document.getElementById('testPadres');
      var out = document.getElementById('testResultado');
      var wa = function (txt) { return 'https://wa.me/51946484908?text=' + encodeURIComponent(txt); };
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var total = 0, frecuentes = 0;
        for (var i = 1; i <= <?= count($preguntas) ?>; i++) {
          var r = form.querySelector('input[name="q' + i + '"]:checked');
          var v = r ? parseInt(r.value, 10) : 0;
          total += v;
          if (v === 2) frecuentes++;
        }
        var nivel, titulo, texto, cta;
        if (total >= 9 || frecuentes >= 3) {
          nivel = 'alto';
          titulo = 'Te recomendamos una consulta psicológica pronto';
          texto = 'Varias de las situaciones que marcaste se repiten con frecuencia. Una consulta con un psicólogo infantil te ayudará a entender qué está pasando y a decidir si conviene una evaluación.';
          cta = 'Hola, hice el test para padres y me recomendó una consulta para mi hijo/a.';
        } else if (total >= 4) {
          nivel = 'medio';
          titulo = 'Vale la pena conversarlo con un especialista';
          texto = 'Hay algunas señales que conviene observar. Una consulta de orientación puede darte pautas claras para casa y despejar tus dudas.';
          cta = 'Hola, hice el test para padres y quisiera una consulta de orientación.';
        } else {
          nivel = 'bajo';
          titulo = 'Por ahora no se observan señales de alerta importantes';
          texto = 'Sigue acompañando a tu hijo con cariño y atención. Si algo cambia o tienes dudas, estamos para orientarte.';
          cta = 'Hola, hice el test para padres y tengo una consulta.';
        }
        out.className = 'test-result test-result--' + nivel;
        out.innerHTML = '<p class="test-result__score">Puntaje: ' + total + ' de <?= count($preguntas) * 2 ?></p>' +
          '<h2>' + titulo + '</h2><p>' + texto + '</p>' +
          '<a class="btn btn-primary py-3 px-4" target="_blank" rel="noopener" href="' + wa(cta) + '"><span class="fa fa-whatsapp mr-2" aria-hidden="true"></span>Agenda tu consulta por WhatsApp</a>' +
          ' <a class="btn btn-white py-3 px-4" href="blog.php">Leer artículos para padres</a>';
        out.hidden = false;
        out.focus();
        out.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    })();
    </script>
<?php
// El pie del layout empieza en </main>: ya lo cerramos arriba, así que imprimimos solo lo que sigue
ob_start();
layout_footer();
echo preg_replace('~^\s*</main>~', '', ob_get_clean(), 1);
