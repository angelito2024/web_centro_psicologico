<?php
// Limitador de intentos por IP, guardado en disco (no depende de la cookie del visitante).
// Los registros viven en blog-data/ratelimit/, carpeta bloqueada al público por .htaccess.

const RATE_LIMIT_DIR = __DIR__ . '/../blog-data/ratelimit';

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? 'desconocida';
}

function rate_limit_file(string $bucket): string
{
    // La IP se guarda como hash: no almacenamos datos personales en claro
    return RATE_LIMIT_DIR . '/' . preg_replace('/[^a-z0-9_-]/i', '', $bucket) . '-' . hash('sha256', client_ip()) . '.json';
}

/** @return int[] marcas de tiempo de los intentos dentro de la ventana */
function rate_limit_hits(string $bucket, int $windowSeconds): array
{
    $file = rate_limit_file($bucket);
    if (!is_file($file)) {
        return [];
    }
    $hits = json_decode((string) @file_get_contents($file), true);
    if (!is_array($hits)) {
        return [];
    }
    $limit = time() - $windowSeconds;
    return array_values(array_filter($hits, fn($t) => is_int($t) && $t > $limit));
}

function rate_limit_exceeded(string $bucket, int $maxHits, int $windowSeconds): bool
{
    return count(rate_limit_hits($bucket, $windowSeconds)) >= $maxHits;
}

function rate_limit_hit(string $bucket, int $windowSeconds): void
{
    if (!is_dir(RATE_LIMIT_DIR)) {
        @mkdir(RATE_LIMIT_DIR, 0755, true);
    }
    $hits = rate_limit_hits($bucket, $windowSeconds);
    $hits[] = time();
    @file_put_contents(rate_limit_file($bucket), json_encode($hits), LOCK_EX);
}

function rate_limit_reset(string $bucket): void
{
    $file = rate_limit_file($bucket);
    if (is_file($file)) {
        @unlink($file);
    }
}
