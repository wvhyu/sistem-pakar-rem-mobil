<?php
declare(strict_types=1);

final class Auth
{
    public static function user(): ?array
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function requireRole(array $roles): void
    {
        $user = self::user();
        if ($user === null) {
            header('Location: login.php');
            exit;
        }
        if (!in_array($user['role'] ?? '', $roles, true)) {
            http_response_code(403);
            exit('Akses ditolak. Akun Anda tidak memiliki izin untuk halaman ini.');
        }
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id_pengguna' => (int)$user['id_pengguna'],
            'nama' => (string)$user['nama'],
            'username' => (string)$user['username'],
            'role' => (string)$user['role'],
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
