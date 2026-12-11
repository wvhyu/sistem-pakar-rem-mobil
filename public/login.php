<?php
session_start();
require_once __DIR__ . '/../config/autoload.php';
require_once __DIR__ . '/../config/Auth.php';

if (Auth::check()) {
    header('Location: data_gejala.php');
    exit;
}

$controller = new AuthController(Database::getKoneksi());
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = (string)($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    if ($controller->login($username, $password)) {
        header('Location: data_gejala.php');
        exit;
    }
    $pesan = 'Username atau password salah, atau akun tidak aktif.';
}
$setupTersedia = !$controller->administratorExists();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login Administrator & Pakar</title><link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
<main class="login-card">
    <h1>Selamat Datang</h1>
    <p>Masuk ke Sistem Pakar Diagnosis Rem Mobil.</p>
    <?php if ($pesan !== ''): ?><div class="alert error"><?= e($pesan) ?></div><?php endif; ?>
    <form method="post" autocomplete="on">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <label for="username">Username</label>
        <input id="username" name="username" autocomplete="username" required maxlength="50">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required>
        <button type="submit">Login</button>
    </form>
    <?php if ($setupTersedia): ?>
        <p><a href="setup_admin.php">Buat akun administrator pertama</a></p>
    <?php endif; ?>
    <p><a href="konsultasi.php">Kembali ke konsultasi pengguna</a></p>
    <small>Akses pengelolaan hanya tersedia untuk akun dengan hak akses yang sesuai.</small>
</main>
</body>
</html>
