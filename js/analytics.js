/*
 * Analítica (Google Analytics 4) con consentimiento previo — Ley N.° 29733.
 * DESACTIVADA mientras GA_ID esté vacío: no carga nada ni muestra ningún aviso.
 * Para activarla, crea una propiedad en analytics.google.com y pega aquí el ID (G-XXXXXXXXXX).
 * Mide como eventos: clics en WhatsApp, en el teléfono y envíos de formularios.
 */
(function () {
  'use strict';
  var GA_ID = ''; // <- pega aquí tu ID de medición, por ejemplo 'G-ABC123XYZ'
  if (!GA_ID) return;

  var CLAVE = 'magusa-cookies';
  var leer = function () { try { return localStorage.getItem(CLAVE); } catch (e) { return null; } };
  var guardar = function (v) { try { localStorage.setItem(CLAVE, v); } catch (e) {} };

  var cargarGA = function () {
    var s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + GA_ID;
    document.head.appendChild(s);
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', GA_ID, { anonymize_ip: true });

    document.addEventListener('click', function (e) {
      var a = e.target.closest && e.target.closest('a[href]');
      if (!a) return;
      var href = a.getAttribute('href');
      if (href.indexOf('wa.me/') !== -1) window.gtag('event', 'click_whatsapp', { link_text: a.textContent.trim().slice(0, 80) });
      else if (href.indexOf('tel:') === 0) window.gtag('event', 'click_telefono', { numero: href.slice(4) });
    });
    document.addEventListener('submit', function (e) {
      window.gtag('event', 'envio_formulario', { formulario: e.target.id || e.target.className || 'formulario' });
    });
  };

  var estado = leer();
  if (estado === 'si') { cargarGA(); return; }
  if (estado === 'no') return;

  var aviso = document.createElement('div');
  aviso.className = 'cookie-banner';
  aviso.setAttribute('role', 'dialog');
  aviso.setAttribute('aria-label', 'Uso de cookies');
  aviso.innerHTML = '<p>Usamos cookies de analítica para saber cómo se usa el sitio y mejorarlo. No las usamos para publicidad. ' +
    '<a href="privacidad.html">Más información</a></p>' +
    '<div class="cookie-banner__btns"><button type="button" class="btn btn-primary" data-v="si">Aceptar</button>' +
    '<button type="button" class="btn btn-white" data-v="no">Rechazar</button></div>';
  aviso.addEventListener('click', function (e) {
    var v = e.target.getAttribute('data-v');
    if (!v) return;
    guardar(v);
    aviso.remove();
    if (v === 'si') cargarGA();
  });
  document.body.appendChild(aviso);
})();
