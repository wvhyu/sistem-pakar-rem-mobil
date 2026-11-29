<?php
declare(strict_types=1);
class DataGejalaUI
{
    public function __construct(private GejalaController $controller) {}
    public function aksesFormGejala(): void
    {
        $pesan = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf(); $aksi = (string)($_POST['aksi'] ?? ''); $id = (int)($_POST['id_gejala'] ?? 0);
            $r = match ($aksi) {
                'tambah' => $this->controller->tambahGejala($_POST),
                'ubah' => $this->controller->updateGejala($id, $_POST),
                'hapus' => $this->controller->deleteGejala($id),
                default => ['sukses'=>false,'pesan'=>'Aksi tidak dikenal.']
            };
            $pesan = $r['pesan'];
        }
        $form = (string)($_GET['form'] ?? '');
        if (in_array($form, ['tambah','ubah','lihat'], true)) {
            $id = (int)($_GET['id'] ?? 0); $data = $form === 'tambah' ? null : $this->controller->getDetailGejala($id);
            if ($form !== 'tambah' && $data === null) { http_response_code(404); $pesan = 'Data tidak ditemukan.'; }
            else { $this->form($form, $data); return; }
        }
        $this->tabel((string)($_GET['q'] ?? ''), $pesan);
    }
    private function tabel(string $q, string $pesan): void
    {
        $rows = $this->controller->getDataGejala($q);
        ?>
        <!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Data Gejala</title><link rel="stylesheet" href="assets/style.css"></head><body>
        <header class="top"><b>Sistem Pakar Diagnosis Rem Mobil</b><span>Modul Pakar</span></header>
        <main class="container"><h1>Data Gejala</h1><p>Kelola data gejala sebagai basis pengetahuan sistem.</p>
        <?php if ($pesan !== ''): ?><div class="alert"><?= e($pesan) ?></div><?php endif; ?>
        <section class="panel"><form class="search" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Cari kode atau nama gejala"><button class="small">Cari</button><a class="button" href="data_gejala.php?form=tambah">+ Tambah Gejala</a></form>
        <div class="table-wrap"><table><thead><tr><th>Kode</th><th>Nama Gejala</th><th>Deskripsi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        <?php foreach ($rows as $g): ?><tr><td><?= e($g['kode_gejala']) ?></td><td><?= e($g['nama_gejala']) ?></td><td><?= e($g['deskripsi']) ?></td><td><?= e(ucfirst($g['status'])) ?></td><td>
        <a href="?form=lihat&id=<?= (int)$g['id_gejala'] ?>">Lihat</a> · <a href="?form=ubah&id=<?= (int)$g['id_gejala'] ?>">Edit</a> ·
        <form class="inline" method="post" onsubmit="return confirm('Nonaktifkan gejala ini?')"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id_gejala" value="<?= (int)$g['id_gejala'] ?>"><button class="link danger">Hapus</button></form>
        </td></tr><?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="5">Data tidak ditemukan.</td></tr><?php endif; ?>
        </tbody></table></div></section></main></body></html>
        <?php
    }
    private function form(string $mode, ?array $g): void
    {
        $read = $mode === 'lihat'; $title = ['tambah'=>'Tambah Gejala','ubah'=>'Edit Gejala','lihat'=>'Detail Gejala'][$mode];
        ?>
        <!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($title) ?></title><link rel="stylesheet" href="assets/style.css"></head><body>
        <main class="container narrow"><section class="panel"><h1><?= e($title) ?></h1><form method="post" action="data_gejala.php"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="aksi" value="<?= $mode === 'tambah' ? 'tambah' : 'ubah' ?>"><input type="hidden" name="id_gejala" value="<?= (int)($g['id_gejala'] ?? 0) ?>">
        <label>Kode Gejala</label><input name="kode_gejala" value="<?= e($g['kode_gejala'] ?? '') ?>" placeholder="G001" <?= $read ? 'readonly' : 'required' ?>>
        <label>Nama Gejala</label><input name="nama_gejala" value="<?= e($g['nama_gejala'] ?? '') ?>" <?= $read ? 'readonly' : 'required' ?>>
        <label>Deskripsi</label><textarea name="deskripsi" <?= $read ? 'readonly' : '' ?>><?= e($g['deskripsi'] ?? '') ?></textarea>
        <label>Status</label><select name="status" <?= $read ? 'disabled' : '' ?>><option value="aktif" <?= ($g['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option><option value="nonaktif" <?= ($g['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option></select>
        <?php if (!$read): ?><button type="submit">Simpan Data</button><?php endif; ?> <a class="button secondary" href="data_gejala.php">Kembali</a></form></section></main></body></html>
        <?php
    }
}
