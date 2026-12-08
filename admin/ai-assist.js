/*
 * Asistente de redacción con IA para el formulario del blog.
 * Envía título, contenido, video e imágenes (reducidas a 1024 px en el navegador) a ai-assist.php
 * y muestra las sugerencias. Nada se aplica al formulario hasta que el usuario pulsa "Usar".
 * Todo el texto de la IA se inserta con textContent (nunca como HTML).
 */
(function () {
  'use strict';

  var panel = document.querySelector('.ai-panel');
  if (!panel) return;

  var campoTitulo = document.getElementById('title');
  var campoContenido = document.getElementById('body');
  var campoVideo = document.getElementById('video_url');
  var campoImagenes = document.getElementById('images');
  var estado = panel.querySelector('.ai-status');
  var resultado = panel.querySelector('.ai-result');
  var botones = panel.querySelectorAll('[data-modo]');
  var imagenesActuales = [];
  try { imagenesActuales = JSON.parse(panel.getAttribute('data-imagenes-actuales') || '[]'); } catch (e) {}

  var historial = []; // para "Deshacer"

  // ---------- utilidades ----------
  var el = function (tag, clase, texto) {
    var n = document.createElement(tag);
    if (clase) n.className = clase;
    if (texto !== undefined) n.textContent = texto;
    return n;
  };

  var boton = function (texto, alClic, secundario) {
    var b = el('button', 'btn ' + (secundario ? 'btn-secondary' : 'btn-primary') + ' btn-sm', texto);
    b.type = 'button';
    b.addEventListener('click', alClic);
    return b;
  };

  var avisar = function (msg, tipo) {
    estado.textContent = msg;
    estado.className = 'ai-status' + (tipo ? ' ai-status--' + tipo : '');
  };

  var aplicar = function (campo, valor, mensaje) {
    historial.push({ campo: campo, valor: campo.value });
    campo.value = valor;
    campo.dispatchEvent(new Event('input'));
    campo.classList.add('ai-flash');
    setTimeout(function () { campo.classList.remove('ai-flash'); }, 1200);
    avisar(mensaje + ' Puedes deshacerlo con "Deshacer último cambio".', 'ok');
    actualizarDeshacer();
  };

  var btnDeshacer = boton('Deshacer último cambio', function () {
    var ultimo = historial.pop();
    if (ultimo) {
      ultimo.campo.value = ultimo.valor;
      avisar('Cambio deshecho.', 'ok');
    }
    actualizarDeshacer();
  }, true);
  btnDeshacer.classList.add('ai-undo');
  var actualizarDeshacer = function () { btnDeshacer.hidden = historial.length === 0; };
  actualizarDeshacer();
  panel.querySelector('.ai-panel__actions').appendChild(btnDeshacer);

  // Reduce cada imagen a máx. 1024 px y la convierte a JPEG (menos datos, misma utilidad para la IA)
  var reducirImagen = function (archivo) {
    return new Promise(function (resolve) {
      if (!/^image\//.test(archivo.type)) return resolve(null);
      var url = URL.createObjectURL(archivo);
      var img = new Image();
      img.onload = function () {
        var escala = Math.min(1, 1024 / Math.max(img.width, img.height));
        var canvas = document.createElement('canvas');
        canvas.width = Math.round(img.width * escala);
        canvas.height = Math.round(img.height * escala);
        var ctx = canvas.getContext('2d');
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
        URL.revokeObjectURL(url);
        resolve(canvas.toDataURL('image/jpeg', 0.85));
      };
      img.onerror = function () { URL.revokeObjectURL(url); resolve(null); };
      img.src = url;
    });
  };

  var tarjeta = function (titulo) {
    var c = el('div', 'ai-card');
    c.appendChild(el('h3', 'ai-card__title', titulo));
    resultado.appendChild(c);
    return c;
  };

  var copiar = function (texto) {
    if (navigator.clipboard) {
      navigator.clipboard.writeText(texto).then(function () { avisar('Copiado al portapapeles.', 'ok'); });
    }
  };

  // ---------- render: corrección ----------
  var mostrarCorreccion = function (r) {
    var cambios = Array.isArray(r.cambios) ? r.cambios : [];
    var c = tarjeta(cambios.length ? 'Se encontraron ' + cambios.length + ' corrección(es)' : '¡Tu texto está bien escrito!');
    if (r.comentario) c.appendChild(el('p', 'ai-muted', r.comentario));

    if (cambios.length) {
      var lista = el('ul', 'ai-changes');
      cambios.forEach(function (ch) {
        var li = el('li');
        li.appendChild(el('del', '', ch.antes));
        li.appendChild(document.createTextNode(' → '));
        li.appendChild(el('ins', '', ch.despues));
        if (ch.motivo) li.appendChild(el('span', 'ai-reason', ch.motivo));
        lista.appendChild(li);
      });
      c.appendChild(lista);
      var acciones = el('div', 'ai-card__actions');
      acciones.appendChild(boton('Usar texto corregido', function () {
        if (r.titulo_corregido) aplicar(campoTitulo, r.titulo_corregido, 'Título corregido.');
        if (r.contenido_corregido) aplicar(campoContenido, r.contenido_corregido, 'Título y contenido corregidos.');
      }));
      c.appendChild(acciones);
    }
  };

  // ---------- render: presentación de impacto ----------
  var mostrarImpacto = function (r) {
    if (Array.isArray(r.advertencias) && r.advertencias.length) {
      var a = tarjeta('⚠️ Antes de publicar, revisa esto');
      a.classList.add('ai-card--warn');
      var ul = el('ul');
      r.advertencias.forEach(function (t) { ul.appendChild(el('li', '', t)); });
      a.appendChild(ul);
    }

    if (Array.isArray(r.titulos) && r.titulos.length) {
      var t = tarjeta('Títulos sugeridos');
      r.titulos.forEach(function (titulo) {
        var fila = el('div', 'ai-row');
        fila.appendChild(el('span', 'ai-row__text', titulo));
        fila.appendChild(boton('Usar', function () { aplicar(campoTitulo, titulo, 'Título actualizado.'); }));
        t.appendChild(fila);
      });
    }

    if (r.gancho) {
      var g = tarjeta('Frase de inicio (gancho)');
      g.appendChild(el('p', 'ai-quote', r.gancho));
      var ga = el('div', 'ai-card__actions');
      ga.appendChild(boton('Poner al inicio del texto', function () {
        aplicar(campoContenido, r.gancho + '\n\n' + campoContenido.value.replace(/^\s+/, ''), 'Gancho agregado al inicio.');
      }));
      g.appendChild(ga);
    }

    if (r.contenido_mejorado) {
      var m = tarjeta('Texto mejorado');
      m.appendChild(el('div', 'ai-preview', r.contenido_mejorado));
      var ma = el('div', 'ai-card__actions');
      ma.appendChild(boton('Usar este texto', function () { aplicar(campoContenido, r.contenido_mejorado, 'Contenido reemplazado por la versión mejorada.'); }));
      ma.appendChild(boton('Copiar', function () { copiar(r.contenido_mejorado); }, true));
      m.appendChild(ma);
    }

    if (r.llamado_accion) {
      var l = tarjeta('Cierre que invita a consultar');
      l.appendChild(el('p', 'ai-quote', r.llamado_accion));
      var la = el('div', 'ai-card__actions');
      la.appendChild(boton('Agregar al final del texto', function () {
        aplicar(campoContenido, campoContenido.value.replace(/\s+$/, '') + '\n\n' + r.llamado_accion, 'Llamado a la acción agregado al final.');
      }));
      l.appendChild(la);
    }

    if (Array.isArray(r.ideas_imagenes) && r.ideas_imagenes.length) {
      var i = tarjeta('Ideas para tus imágenes y video');
      var ui = el('ul');
      r.ideas_imagenes.forEach(function (t) { ui.appendChild(el('li', '', t)); });
      i.appendChild(ui);
    }

    if (Array.isArray(r.hashtags) && r.hashtags.length) {
      var h = tarjeta('Hashtags para compartir en redes');
      var texto = r.hashtags.map(function (x) { return x.charAt(0) === '#' ? x : '#' + x; }).join(' ');
      h.appendChild(el('p', 'ai-tags', texto));
      var ha = el('div', 'ai-card__actions');
      ha.appendChild(boton('Copiar hashtags', function () { copiar(texto); }, true));
      h.appendChild(ha);
    }
  };

  // ---------- petición ----------
  var pedir = function (modo) {
    var archivos = campoImagenes && campoImagenes.files ? Array.prototype.slice.call(campoImagenes.files, 0, 4) : [];
    botones.forEach(function (b) { b.disabled = true; });
    resultado.hidden = true;
    resultado.textContent = '';
    avisar(modo === 'corregir' ? 'Revisando tu texto… (puede tardar unos segundos)' : 'Analizando tu texto, imágenes y video… (puede tardar hasta un minuto)', 'loading');

    Promise.all(archivos.map(reducirImagen)).then(function (imagenes) {
      return fetch('ai-assist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({
          csrf_token: panel.getAttribute('data-csrf'),
          modo: modo,
          titulo: campoTitulo.value,
          contenido: campoContenido.value,
          video_url: campoVideo ? campoVideo.value : '',
          imagenes: imagenes.filter(Boolean),
          imagenes_actuales: modo === 'impacto' ? imagenesActuales : []
        })
      });
    }).then(function (resp) {
      return resp.json().catch(function () { return { error: 'Respuesta inesperada del servidor.' }; });
    }).then(function (data) {
      if (data.error) {
        avisar(data.error, 'error');
        return;
      }
      avisar('Listo. Revisa las sugerencias y pulsa "Usar" en las que te gusten.', 'ok');
      resultado.hidden = false;
      if (data.modo === 'corregir') mostrarCorreccion(data.resultado);
      else mostrarImpacto(data.resultado);
      resultado.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }).catch(function () {
      avisar('No se pudo conectar con el asistente. Revisa tu conexión e intenta de nuevo.', 'error');
    }).then(function () {
      botones.forEach(function (b) { b.disabled = false; });
    });
  };

  botones.forEach(function (b) {
    b.addEventListener('click', function () { pedir(b.getAttribute('data-modo')); });
  });
})();
