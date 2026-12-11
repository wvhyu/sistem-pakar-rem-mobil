<?php
session_start();
require_once __DIR__ . '/../config/autoload.php';
require_once __DIR__ . '/../config/Auth.php';
Auth::requireRole(['pakar', 'administrator']);

$db = Database::getKoneksi();
$stats = [
    'gejala' => (int)$db->query("SELECT COUNT(*) FROM gejala WHERE status='aktif'")->fetchColumn(),
    'kerusakan' => (int)$db->query("SELECT COUNT(*) FROM kerusakan WHERE status='aktif'")->fetchColumn(),
    'aturan' => (int)$db->query("SELECT COUNT(*) FROM aturan WHERE status='aktif'")->fetchColumn(),
    'konsultasi' => (int)$db->query("SELECT COUNT(*) FROM konsultasi")->fetchColumn(),
];
$recent = $db->query(
    "SELECT k.id_konsultasi, k.tanggal_konsultasi, k.status, p.nama
     FROM konsultasi k JOIN pengguna p ON p.id_pengguna=k.id_pengguna
     ORDER BY k.tanggal_konsultasi DESC LIMIT 5"
)->fetchAll();
$user = Auth::user();
function dashboardCount(int $value): string { return number_format($value, 0, ',', '.'); }
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard | Sistem Pakar Rem Mobil</title><link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="top">
  <b>Sistem Pakar Diagnosis Rem Mobil</b>
  <nav>
    <a href="dashboard.php">Dashboard</a> ·
    <a href="data_gejala.php">Data Gejala</a> ·
    <a href="basis_aturan.php">Basis Aturan</a> ·
    <?php if (($user['role'] ?? '') === 'administrator'): ?><a href="akun_pakar.php">Manajemen Akun</a> ·<?php endif; ?>
    <span><?= e($user['nama'] ?? 'Staf') ?> (<?= e(ucfirst($user['role'] ?? '')) ?>)</span>
    <form class="inline" method="post" action="logout.php">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <button class="secondary small" type="submit">Logout</button>
    </form>
  </nav>
</header>
<main class="container">
  <h1>Dashboard</h1>
  <p>Ringkasan Sistem Pakar Diagnosis Kerusakan Rem Mobil.</p>
  <section class="dashboard-grid">
    <article class="panel stat"><span>Gejala Aktif</span><strong><?= dashboardCount($stats['gejala']) ?></strong><a href="data_gejala.php">Kelola gejala →</a></article>
    <article class="panel stat"><span>Jenis Kerusakan Aktif</span><strong><?= dashboardCount($stats['kerusakan']) ?></strong><a href="data_kerusakan.php">Kelola kerusakan →</a></article>
    <article class="panel stat"><span>Aturan Aktif</span><strong><?= dashboardCount($stats['aturan']) ?></strong><a href="basis_aturan.php">Kelola aturan →</a></article>
    <article class="panel stat"><span>Total Konsultasi</span><strong><?= dashboardCount($stats['konsultasi']) ?></strong><a href="riwayat.php">Lihat riwayat →</a></article>
  </section>
  <section class="panel">
    <h2>Konsultasi Terbaru</h2>
    <div class="table-wrap"><table><thead><tr><th>ID</th><th>Pengguna</th><th>Tanggal</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($recent as $row): ?>
      <tr><td>#<?= (int)$row['id_konsultasi'] ?></td><td><?= e($row['nama']) ?></td><td><?= e($row['tanggal_konsultasi']) ?></td><td><?= e(ucfirst($row['status'])) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$recent): ?><tr><td colspan="4">Belum ada konsultasi.</td></tr><?php endif; ?>
    </tbody></table></div>
  </section>
</main>
</body>
</html>
