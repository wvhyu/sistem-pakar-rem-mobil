<?php
declare(strict_types=1);
class KonsultasiUI
{
    public function __construct(private KonsultasiController $controller) {}

    public function aksesFormKonsultasi(): void
    {
        $pesan = ''; $hasil = null;
        $terpilih = array_map('intval', (array)($_POST['gejala'] ?? []));
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $hasil = $this->controller->prosesKonsultasi($terpilih, 1);
            if (!$hasil['sukses']) $pesan = $hasil['pesan'];
        }
        $this->tampilkan($this->controller->getDaftarGejala(), $terpilih, $pesan, $hasil);
    }

    private function tampilkan(array $daftar, array $terpilih, string $pesan, ?array $hasil): void
    {
        ?>
        <!doctype html><html lang="id"><head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Konsultasi Diagnosis</title><link rel="stylesheet" href="assets/style.css"></head><body>
        <header class="top"><b>Sistem Pakar Diagnosis Rem Mobil</b><span>Pengguna Umum</span></header>
        <main class="container"><h1>Konsultasi Diagnosis</h1><p>Pilih gejala yang dialami pada sistem rem mobil, kemudian lakukan proses diagnosis.</p>
        <?php if ($pesan !== ''): ?><div class="alert error"><?= e($pesan) ?></div><?php endif; ?>
        <?php if ($hasil !== null && $hasil['sukses']): ?>
            <section class="panel"><h2>Hasil Diagnosis</h2>
            <?php foreach ($hasil['hasil'] as $item): ?>
                <article class="result"><h3><?= e($item['kerusakan']['nama_kerusakan']) ?></h3>
                <p><?= e($item['kerusakan']['deskripsi']) ?></p><b>Rekomendasi penanganan</b>
                <p><?= e($item['kerusakan']['rekomendasi']) ?></p><small>Aturan terpenuhi: <?= e($item['kode_aturan']) ?></small></article>
            <?php endforeach; ?>
            <h3>Gejala yang dipilih</h3><ul><?php foreach ($hasil['gejala'] as $g): ?><li><?= e($g['kode_gejala'] . ' — ' . $g['nama_gejala']) ?></li><?php endforeach; ?></ul>
            <a class="button secondary" href="konsultasi.php">Konsultasi Baru</a></section>
        <?php else: ?>
            <form method="post" class="layout"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <section class="panel"><h2>Daftar Gejala</h2><input type="search" id="cari" placeholder="Cari kode atau nama gejala...">
            <?php foreach ($daftar as $g): ?>
                <label class="symptom"><input type="checkbox" name="gejala[]" value="<?= (int)$g['id_gejala'] ?>" <?= in_array((int)$g['id_gejala'], $terpilih, true) ? 'checked' : '' ?>><span><?= e($g['kode_gejala'] . ' — ' . $g['nama_gejala']) ?></span></label>
            <?php endforeach; ?></section>
            <aside class="panel"><h2>Gejala yang Dipilih (<span id="jumlah">0</span>)</h2><ul id="ringkasan"></ul><p>Sistem akan menganalisis fakta menggunakan metode Forward Chaining.</p><button type="submit">Proses Diagnosis →</button></aside></form>
        <?php endif; ?>
        </main><script src="assets/app.js"></script></body></html>
        <?php
    }
}
