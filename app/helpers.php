<?php
/**
 * Helper functions untuk routing, formatting, escaping, dan rendering view.
 */

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function format_rupiah(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    if ($clean === '') {
        return BASE_PATH === '' ? '/' : BASE_PATH . '/';
    }
    return BASE_PATH . '/' . $clean;
}

function asset(string $path): string
{
    return BASE_PATH . '/' . ltrim($path, '/');
}

function current_route(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (BASE_PATH !== '' && str_starts_with($uri, BASE_PATH)) {
        $uri = substr($uri, strlen(BASE_PATH));
    }
    $uri = '/' . trim($uri, '/');
    return $uri === '//' ? '/' : $uri;
}

function render_view(string $viewName, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $viewFile = __DIR__ . '/views/' . $viewName . '.php';
    if (!is_file($viewFile)) {
        http_response_code(500);
        echo 'View tidak ditemukan: ' . e($viewName);
        return;
    }

    require __DIR__ . '/views/partials/header.php';
    require $viewFile;
    require __DIR__ . '/views/partials/footer.php';
}

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
