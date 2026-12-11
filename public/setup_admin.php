<?php
session_start();
require_once __DIR__ . '/../config/autoload.php';
require_once __DIR__ . '/../config/Auth.php';

$controller = new AuthController(Database::getKoneksi());
if ($controller->administratorExists()) {
    http_response_code(404);
    exit('Pengaturan awal sudah ditutup karena akun administrator telah dibuat.');
}

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $result = $controller->createFirstAdministrator(
        (string)($_POST['nama'] ?? ''),
        (string)($_POST['username'] ?? ''),
        (string)($_POST['password'] ?? '')
    );
    $pesan = $result['pesan'];
    if ($result['sukses']) {
        header('Location: login.php?setup=success');
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pengaturan Administrator Pertama</title><link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
<main class="login-card">
    <h1>Buat Administrator</h1>
    <p>Halaman ini hanya tersedia sebelum administrator pertama dibuat.</p>
    <?php if ($pesan !== ''): ?><div class="alert error"><?= e($pesan) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <label for="nama">Nama lengkap</label>
        <input id="nama" name="nama" maxlength="100" required>
        <label for="username">Username</label>
        <input id="username" name="username" minlength="4" maxlength="50" pattern="[a-zA-Z0-9._-]+" required>
        <label for="password">Password (minimal 10 karakter)</label>
        <input id="password" type="password" name="password" minlength="10" autocomplete="new-password" required>
        <button type="submit">Buat Akun Administrator</button>
    </form>
    <p><a href="login.php">Kembali ke login</a></p>
</main>
</body>
</html>
