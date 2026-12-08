<?php
// Asistente de redacción con IA (Claude) para el formulario del blog.
// Modos:
//   corregir -> ortografía, gramática y puntuación, con la lista de cambios
//   impacto  -> títulos, gancho, texto mejorado, ideas para imágenes/video, llamado a la acción y hashtags
// Recibe JSON del navegador y devuelve JSON. Solo para administradores con sesión iniciada.

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../inc/rate-limit.php';
require_once __DIR__ . '/../recursos/anthropic/vendor/autoload.php';

use Anthropic\Client;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\Core\Exceptions\AuthenticationException;
use Anthropic\Core\Exceptions\OverloadedException;
use Anthropic\Core\Exceptions\PermissionDeniedException;
use Anthropic\Core\Exceptions\RateLimitException;

ini_set('display_errors', '0');
set_time_limit(180);
header('Content-Type: application/json; charset=utf-8');

const IA_MODELO = 'claude-opus-5-5';
const IA_MAX_IMAGENES = 4;
const IA_MAX_BYTES_IMAGEN = 1_500_000; // tras el redimensionado en el navegador (~1024 px)

function responder(int $status, array $data): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if (!is_logged_in()) {
    responder(401, ['error' => 'Tu sesión expiró. Vuelve a iniciar sesión.']);
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    responder(405, ['error' => 'Método no permitido.']);
}

$entrada = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($entrada) || !csrf_check($entrada['csrf_token'] ?? null)) {
    responder(400, ['error' => 'La sesión del formulario expiró. Recarga la página.']);
}

$apiKey = trim((string) (admin_config()['anthropic_api_key'] ?? ''));
if ($apiKey === '') {
    responder(503, ['error' => 'El asistente de IA no está configurado: falta la clave "anthropic_api_key" en admin/admin-config.php.']);
}

if (rate_limit_exceeded('ia', 40, 3600)) {
    responder(429, ['error' => 'Usaste el asistente muchas veces en la última hora. Intenta en unos minutos.']);
}

$modo = ($entrada['modo'] ?? '') === 'impacto' ? 'impacto' : 'corregir';
$titulo = mb_substr(trim((string) ($entrada['titulo'] ?? '')), 0, 300);
$contenido = mb_substr(trim((string) ($entrada['contenido'] ?? '')), 0, 20000);
$videoUrl = trim((string) ($entrada['video_url'] ?? ''));

if ($modo === 'corregir' && $titulo === '' && $contenido === '') {
    responder(422, ['error' => 'Escribe un título o un texto para poder corregirlo.']);
}
if ($modo === 'impacto' && $titulo === '' && $contenido === '' && empty($entrada['imagenes']) && empty($entrada['imagenes_actuales']) && $videoUrl === '') {
    responder(422, ['error' => 'Agrega al menos un texto, una imagen o un video para generar sugerencias.']);
}

// ---------- Contenido que verá la IA ----------
$bloques = [];
$descripcionMedios = [];

// Imágenes nuevas: llegan como data URL JPEG ya reducidas en el navegador
foreach (array_slice((array) ($entrada['imagenes'] ?? []), 0, IA_MAX_IMAGENES) as $dataUrl) {
    if (!is_string($dataUrl) || !preg_match('~^data:(image/(?:jpeg|png|webp|gif));base64,([A-Za-z0-9+/=]+)$~', $dataUrl, $m)) {
        continue;
    }
    if (strlen($m[2]) * 3 / 4 > IA_MAX_BYTES_IMAGEN) {
        continue;
    }
    $bloques[] = ['type' => 'image', 'source' => ['type' => 'base64', 'mediaType' => $m[1], 'data' => $m[2]]];
}

// Imágenes ya guardadas (al editar): solo se aceptan rutas dentro de uploads/blog
$uploadsReal = realpath(BLOG_UPLOADS_DIR);
foreach (array_slice((array) ($entrada['imagenes_actuales'] ?? []), 0, IA_MAX_IMAGENES) as $ruta) {
    if (count($bloques) >= IA_MAX_IMAGENES || !is_string($ruta)) {
        break;
    }
    $real = realpath(__DIR__ . '/../' . ltrim($ruta, '/'));
    if (!$real || !$uploadsReal || !str_starts_with($real, $uploadsReal) || !is_file($real) || filesize($real) > 5 * 1024 * 1024) {
        continue;
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($real);
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) {
        continue;
    }
    $bloques[] = ['type' => 'image', 'source' => ['type' => 'base64', 'mediaType' => $mime, 'data' => base64_encode((string) file_get_contents($real))]];
}
if ($bloques) {
    $descripcionMedios[] = count($bloques) . ' imagen(es) adjunta(s) arriba.';
}

// Video: de YouTube obtenemos título, canal y miniatura (oEmbed público); de Instagram solo el enlace
if ($videoUrl !== '') {
    $video = extract_video_embed($videoUrl);
    if ($video && $video['type'] === 'youtube') {
        $oembed = @file_get_contents(
            'https://www.youtube.com/oembed?format=json&url=' . rawurlencode($videoUrl),
            false,
            stream_context_create(['http' => ['timeout' => 6]])
        );
        $info = $oembed ? json_decode($oembed, true) : null;
        if (is_array($info)) {
            $descripcionMedios[] = 'Video de YouTube: "' . ($info['title'] ?? '') . '" del canal ' . ($info['author_name'] ?? '') . '. Su miniatura es la última imagen adjunta.';
            if (!empty($info['thumbnail_url']) && str_starts_with($info['thumbnail_url'], 'https://')) {
                $bloques[] = ['type' => 'image', 'source' => ['type' => 'url', 'url' => $info['thumbnail_url']]];
            }
        } else {
            $descripcionMedios[] = 'Hay un video de YouTube enlazado, pero no se pudo leer su título.';
        }
    } elseif ($video && $video['type'] === 'instagram') {
        $descripcionMedios[] = 'Hay un Reel/publicación de Instagram enlazado. No puedes ver su contenido: sugiere cómo presentarlo de forma general.';
    }
}

$textoUsuario = "TÍTULO ACTUAL:\n" . ($titulo !== '' ? $titulo : '(vacío)') . "\n\nCONTENIDO ACTUAL:\n" . ($contenido !== '' ? $contenido : '(vacío)');
if ($descripcionMedios) {
    $textoUsuario .= "\n\nMATERIAL MULTIMEDIA:\n- " . implode("\n- ", $descripcionMedios);
}
$textoUsuario .= $modo === 'corregir'
    ? "\n\nTAREA: corrige la ortografía, gramática, puntuación, tildes y mayúsculas del título y del contenido. No cambies el estilo, el orden ni las ideas de la autora; no agregues ni quites información. Si algo ya está bien, déjalo igual. Lista cada cambio que hiciste."
    : "\n\nTAREA: ayúdame a presentar esta publicación con impacto para que la lean más familias y se animen a consultar. Usa el texto y lo que veas en las imágenes o el video. Si el contenido está vacío, redacta una propuesta a partir del material multimedia.";
$bloques[] = ['type' => 'text', 'text' => $textoUsuario];

// ---------- Instrucciones y formato de respuesta ----------
$system = <<<TXT
Eres el editor de contenidos del blog del Centro Psicológico Magusa Arcoiris de Esperanza, en San Juan de Lurigancho (Lima, Perú). Atiende a niños, adolescentes, adultos, parejas y familias, de forma presencial en SJL y online. Contacto: WhatsApp 946 484 908.

Lectores: padres de familia, adolescentes y adultos de SJL, muchos leyendo desde el celular. Escribe en español de Perú, tuteando, con un tono cálido, cercano y profesional, y frases cortas.

Reglas que siempre aplican:
- El blog muestra texto plano: no uses Markdown (nada de **, #, ni enlaces con corchetes). Separa los párrafos con una línea en blanco; para listas usa "•" o números.
- No inventes datos que no estén en el material: precios, estadísticas, nombres, testimonios, credenciales ni años de experiencia.
- No prometas curas ni resultados garantizados, no hagas diagnósticos y no reemplaces la consulta profesional.
- Ética profesional (Código de Ética del Colegio de Psicólogos del Perú): si una imagen muestra rostros identificables de pacientes o de menores, o datos personales, dilo en las advertencias.
- Si el tema toca suicidio, autolesiones o violencia, el texto debe incluir la Línea 113, opción 5 (MINSA, 24 horas) o la Línea 100 según corresponda.
TXT;

$schemas = [
    'corregir' => [
        'type' => 'object',
        'properties' => [
            'titulo_corregido' => ['type' => 'string', 'description' => 'Título con las correcciones aplicadas'],
            'contenido_corregido' => ['type' => 'string', 'description' => 'Contenido completo con las correcciones aplicadas'],
            'cambios' => [
                'type' => 'array',
                'items' => [
                    'type' => 'object',
                    'properties' => [
                        'antes' => ['type' => 'string'],
                        'despues' => ['type' => 'string'],
                        'motivo' => ['type' => 'string', 'description' => 'Explicación breve y sencilla'],
                    ],
                    'required' => ['antes', 'despues', 'motivo'],
                    'additionalProperties' => false,
                ],
            ],
            'comentario' => ['type' => 'string', 'description' => 'Una o dos frases con una observación general (o vacío)'],
        ],
        'required' => ['titulo_corregido', 'contenido_corregido', 'cambios', 'comentario'],
        'additionalProperties' => false,
    ],
    'impacto' => [
        'type' => 'object',
        'properties' => [
            'titulos' => ['type' => 'array', 'items' => ['type' => 'string'], 'description' => '3 opciones de título atractivas, de menos de 70 caracteres'],
            'gancho' => ['type' => 'string', 'description' => 'Primera frase que atrape al lector'],
            'contenido_mejorado' => ['type' => 'string', 'description' => 'El texto completo mejorado, listo para publicar'],
            'ideas_imagenes' => ['type' => 'array', 'items' => ['type' => 'string'], 'description' => 'Cómo usar o mejorar las imágenes/video (orden, pie de foto, portada)'],
            'llamado_accion' => ['type' => 'string', 'description' => 'Cierre que invite a escribir por WhatsApp o agendar'],
            'hashtags' => ['type' => 'array', 'items' => ['type' => 'string'], 'description' => '5 a 8 hashtags para compartir en redes'],
            'advertencias' => ['type' => 'array', 'items' => ['type' => 'string'], 'description' => 'Riesgos éticos o de privacidad detectados (vacío si no hay)'],
        ],
        'required' => ['titulos', 'gancho', 'contenido_mejorado', 'ideas_imagenes', 'llamado_accion', 'hashtags', 'advertencias'],
        'additionalProperties' => false,
    ],
];

// ---------- Llamada a Claude ----------
try {
    $client = new Client(apiKey: $apiKey, requestOptions: ['timeout' => 150, 'maxRetries' => 2]);
    $message = $client->beta->messages->create(
        model: IA_MODELO,
        maxTokens: 16000,
        system: $system,
        messages: [['role' => 'user', 'content' => $bloques]],
        outputConfig: [
            'effort' => 'medium',
            'format' => ['type' => 'json_schema', 'schema' => $schemas[$modo]],
        ],
        // Si el modelo declina por un falso positivo de seguridad, la API reintenta con otro modelo
        betas: ['server-side-fallback-2026-07-01'],
        fallbacks: 'default',
    );
} catch (AuthenticationException | PermissionDeniedException $e) {
    error_log('ai-assist auth: ' . $e->getMessage());
    responder(502, ['error' => 'La clave de la API de Anthropic no es válida o no tiene permisos. Revísala en admin/admin-config.php.']);
} catch (RateLimitException | OverloadedException $e) {
    responder(503, ['error' => 'El servicio de IA está ocupado en este momento. Intenta en un minuto.']);
} catch (APIStatusException $e) {
    error_log('ai-assist API ' . $e->getMessage());
    responder(502, ['error' => 'El servicio de IA devolvió un error. Intenta nuevamente.']);
} catch (APIConnectionException $e) {
    error_log('ai-assist conexión: ' . $e->getMessage());
    responder(504, ['error' => 'No se pudo conectar con el servicio de IA. Revisa la conexión a internet del servidor.']);
}

rate_limit_hit('ia', 3600);

if ($message->stopReason === 'refusal') {
    responder(422, ['error' => 'La IA no pudo procesar este contenido. Revisa el texto o las imágenes e intenta de nuevo.']);
}
if ($message->stopReason === 'max_tokens') {
    responder(422, ['error' => 'El texto es demasiado largo para procesarlo de una vez. Intenta con una parte.']);
}

$datos = null;
foreach ($message->content as $block) {
    if ($block->type === 'text') {
        $datos = json_decode($block->text, true);
        break;
    }
}
if (!is_array($datos)) {
    responder(502, ['error' => 'La respuesta de la IA llegó incompleta. Intenta nuevamente.']);
}

responder(200, ['modo' => $modo, 'resultado' => $datos]);
