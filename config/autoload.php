<?php
declare(strict_types=1);
spl_autoload_register(function (string $class): void {
    foreach (['models', 'controllers', 'views', 'config'] as $folder) {
        $file = __DIR__ . '/../' . $folder . '/' . $class . '.php';
        if (is_file($file)) { require_once $file; return; }
    }
});
function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman.');
    }
}
