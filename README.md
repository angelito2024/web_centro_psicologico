# Centro Psicológico Magusa Arcoiris de Esperanza — sitio web

Sitio institucional en HTML/CSS/JS con backend PHP para el formulario de contacto y un blog administrable.

## Configuración necesaria en cada máquina/servidor nuevo

Dos archivos con credenciales **no se suben a git** (están en `.gitignore`) porque contienen contraseñas reales. Al clonar el repositorio en otra estación o servidor, hay que recrearlos a mano:

### 1. Correo del formulario de contacto (`mail-config.php`)

```bash
cp mail-config.sample.php mail-config.php
```

Edita `mail-config.php` y completa:
- `smtp_user` / `smtp_pass`: cuenta de Gmail y su **contraseña de aplicación** (no la contraseña normal de la cuenta — genera una en Gmail → Seguridad → Verificación en 2 pasos → Contraseñas de aplicaciones).
- `to_email`: buzón donde deben llegar los mensajes del formulario (actualmente `centropsicologicomaguesperanza@gmail.com`).

> La contraseña que originalmente estaba escrita en `contacto.php` quedó expuesta en el historial de git de este proyecto. Si aún no la cambiaste en la cuenta de Gmail, hazlo cuanto antes.

### 2. Panel del blog (`admin/admin-config.php`)

```bash
cp admin/admin-config.sample.php admin/admin-config.php
```

Genera el hash de tu contraseña de administrador:

```bash
php -r "echo password_hash('TU_CONTRASEÑA', PASSWORD_DEFAULT), PHP_EOL;"
```

y pégalo en `admin/admin-config.php`. Nunca escribas la contraseña en este README ni en ningún archivo que se suba a git.

### 3. Permisos de carpetas (en el servidor de producción)

El servidor necesita permiso de escritura en:
- `blog-data/` (donde se guarda `posts.json`)
- `uploads/blog/` (imágenes subidas desde el panel)

## Estructura del proyecto

```
index.html, about.html, services.html, contact.html, pricing.html, counselor.html   → páginas estáticas
blog.php, blog-single.php                                                            → blog público (dinámico)
admin/                                                                                → panel privado para publicar en el blog
inc/blog.php                                                                          → funciones compartidas del blog
blog-data/posts.json                                                                  → publicaciones del blog (no editar a mano)
uploads/blog/                                                                         → imágenes subidas desde el panel
contacto.php                                                                          → procesa el formulario de contacto (PHPMailer)
mail-config.php, admin/admin-config.php                                              → credenciales locales (gitignored)
images/                                                                               → todas en formato WebP
```

## Cómo publicar en el blog

1. Entra a `/admin/` en el navegador e inicia sesión con la contraseña configurada.
2. "+ Nueva publicación" → título, texto, imágenes (opcional) y un link de YouTube o Instagram (opcional) para videos cortos.
3. Publicar. Aparece de inmediato en `/blog.php`.
4. Para videos: pega el link tal cual del navegador (YouTube normal, YouTube Shorts, o Reel/publicación de Instagram) — el sistema reconoce el link y arma el video incrustado, no hace falta ningún código.

## Registro de cambios de esta sesión (2026-08-29)

- **Seguridad**: la contraseña SMTP de `contacto.php` se movió a `mail-config.php` (fuera de git); el formulario de contacto ahora valida y sanea los datos antes de enviarlos.
- **Formulario de contacto**: arreglado el bug real (el envío no prevenía el comportamiento nativo del botón, lo que a veces cancelaba el envío); ambos formularios (home y página de Contacto) ahora comparten la misma lógica corregida en `js/main.js`.
- **Datos de contacto actualizados en todo el sitio**: teléfono (946484908), Facebook, Instagram (@magusaarcoiris), YouTube y WhatsApp (generado desde el número oficial).
- **Imágenes**: las 49 JPG/JPEG + 3 PNG del proyecto se convirtieron a WebP (43% menos peso, ~1.3 MB ahorrados), corrigiendo de paso una imagen rota (`plastilina-2.jpg` inexistente).
- **Blog nuevo**: sección completa para publicar texto, imágenes y videos cortos en cualquier momento, sin tocar código (ver arriba). Reemplaza las páginas de plantilla `blog.html`/`blog-single.html` que tenían contenido de relleno.
- **Publicidad para Facebook**: se diseñó un anuncio cuadrado (1080×1080) con la identidad visual real del sitio, publicado como Artifact de Claude (pídele el link a Claude si lo necesitas de nuevo).

## Pendientes conocidos (no resueltos aún)

- Restringir por dominio la API key de Google Maps expuesta en el HTML (`AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s`), vía Google Cloud Console.
- Hay archivos `.DS_Store` y un `.bak` viejos ya versionados en git (el `.gitignore` actual evita que se agreguen nuevos, pero no quita los existentes).
- Falta favicon y `<meta name="description">` en las páginas para SEO.
- Contenido casi duplicado entre las descripciones de los 6 talleres en `index.html`/`services.html`.
- Sección "Horarios Disponibles" en `contact.html` está oculta (comentada) porque tenía datos de ejemplo — reactivar cuando haya profesionales y horarios reales.

## CSS: build de producción

Las páginas cargan `css/style.min.css`, que se genera a partir de `css/fonts.css`, `css/font-awesome.css`, `css/animate.css`, `css/flaticon.css` y `css/style.css` quitando las reglas que ninguna página usa (de ~300 KB a ~67 KB, ~13 KB con gzip).

```bash
npm install          # solo la primera vez
npm run build:css    # después de editar cualquiera de esos archivos o de usar clases nuevas del template
```

`css/enhancements.css` se carga aparte y **no necesita build**: los cambios de estilo del día a día van ahí.

Si una clase de Bootstrap o del template "desaparece" en una página nueva, vuelve a ejecutar `npm run build:css` (PurgeCSS analiza los `.html`, `.php` y `.js`). Las clases que se añaden por JavaScript se declaran en `purgecss.config.cjs`.

## Servidor

`.htaccess` activa compresión gzip, caché del navegador y bloquea el acceso web a archivos internos (`package.json`, `scripts/`, `node_modules/`, `mail-config.php`...). Requiere `mod_deflate`, `mod_expires` y `mod_headers` activos en Apache (en Laragon, `mod_deflate` y `mod_expires` vienen comentados en `httpd.conf`).

## Dónde se edita cada cosa (agregado en noviembre de 2026)

| Qué | Dónde |
|---|---|
| Texto de las páginas de cada servicio (`/servicios/<slug>`) | `inc/servicios-data.php` |
| Encabezado y pie de las páginas PHP nuevas (servicios, libro, test) | `inc/layout.php` — si cambias el menú o el pie en los `.html`, cámbialo también aquí |
| Hojas del Libro de Reclamaciones recibidas | `blog-data/reclamos/` (una por archivo `.json`, no se suben a git; consérvalas al menos 2 años) |
| Google Analytics 4 | pega tu ID `G-XXXXXXX` en `js/analytics.js` (`GA_ID`); hasta entonces no se carga nada |
| Límite de intentos (panel y formularios) | `inc/rate-limit.php`; si te bloqueas en el panel, borra `blog-data/ratelimit/login-*.json` |
| Test para padres | `test-orientacion-infantil.php` |

## Asistente de redacción con IA (panel del blog)

En "Nueva publicación" / "Editar publicación" hay dos botones:
- **Corregir ortografía y redacción**: corrige sin cambiar el estilo y lista cada cambio con su motivo.
- **Sugerir presentación de impacto**: usando el texto, las imágenes elegidas y el video (de YouTube lee título y miniatura), propone 3 títulos, gancho, texto mejorado, ideas para las imágenes, llamado a la acción, hashtags y advertencias éticas (rostros de menores, promesas de cura, etc.).

Nada se aplica hasta pulsar "Usar", y hay botón "Deshacer".

**Configuración:** crea una clave en https://console.anthropic.com (API Keys; requiere cargar saldo en Billing) y pégala en `admin/admin-config.php` → `'anthropic_api_key'`. Vacía = asistente desactivado.

Archivos: `admin/ai-assist.php` (servidor, modelo `claude-opus-5-5`), `admin/ai-assist.js` (interfaz), SDK oficial en `recursos/anthropic/` (instalado con Composer; al subir al hosting incluye la carpeta `vendor`). Límite: 40 usos por hora.
