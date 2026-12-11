<?php
session_start();
require_once __DIR__ . '/../config/autoload.php';
require_once __DIR__ . '/../config/Auth.php';
Auth::requireRole(['pakar', 'administrator']);

$model = new RiwayatKonsultasi(Database::getKoneksi());
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$user = Auth::user();

function labelStatus(string $status): string {
    return match ($status) {
        'selesai' => 'Selesai',
        'tidak ditemukan' => 'Tidak ditemukan',
        default => 'Proses'
    };
}
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Riwayat Konsultasi</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<header class="top"><b>Sistem Pakar Diagnosis Rem Mobil</b><nav><a href="dashboard.php">Dashboard</a> · <a href="data_gejala.php">Data Gejala</a> · <a href="data_kerusakan.php">Data Kerusakan</a> · <a href="basis_aturan.php">Basis Aturan</a> · <span><?=e($user['nama']??'Staf')?></span> <form class="inline" method="post" action="logout.php"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><button class="secondary small" type="submit">Logout</button></form></nav></header>
<main class="container">
<?php if ($id !== false && $id !== null): ?>
<?php $data = $model->detail((int)$id); ?>
<?php if (!$data): http_response_code(404); ?>
<section class="panel"><h1>Riwayat tidak ditemukan</h1><p>Data konsultasi dengan ID tersebut tidak tersedia.</p><a class="button secondary" href="riwayat.php">Kembali</a></section>
<?php else: $k=$data['konsultasi']; ?>
<h1>Detail Konsultasi #<?= (int)$k['id_konsultasi'] ?></h1><p>Rincian gejala yang dipilih dan hasil diagnosis sistem.</p>
<section class="panel"><h2>Informasi Konsultasi</h2><div class="detail-grid"><p><b>Pengguna</b><br><?=e($k['nama'])?></p><p><b>Tanggal</b><br><?=e($k['tanggal_konsultasi'])?></p><p><b>Status</b><br><?=e(labelStatus($k['status']))?></p></div></section>
<section class="panel"><h2>Gejala yang Dipilih</h2><?php if(!$data['gejala']):?><p>Tidak ada gejala tercatat.</p><?php else:?><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Gejala</th><th>Deskripsi</th></tr></thead><tbody><?php foreach($data['gejala'] as $g):?><tr><td><?=e($g['kode_gejala'])?></td><td><?=e($g['nama_gejala'])?></td><td><?=e($g['deskripsi'])?></td></tr><?php endforeach;?></tbody></table></div><?php endif;?></section>
<section class="panel"><h2>Hasil Diagnosis</h2><?php if(!$data['hasil']):?><p>Tidak ada aturan diagnosis yang terpenuhi pada konsultasi ini.</p><?php else:?><?php foreach($data['hasil'] as $h):?><article class="result"><h3><?=e($h['kode_kerusakan'].' — '.$h['nama_kerusakan'])?></h3><p><b>Penjelasan:</b> <?=e($h['penjelasan'])?></p><p><b>Rekomendasi:</b> <?=e($h['rekomendasi'])?></p><?php if($h['nilai_kepercayaan']!==null):?><p><b>Nilai kepercayaan:</b> <?=e((string)$h['nilai_kepercayaan'])?></p><?php endif;?><small>Tanggal diagnosis: <?=e($h['tanggal_diagnosis'])?></small></article><?php endforeach;?><?php endif;?></section>
<a class="button secondary" href="riwayat.php">← Kembali ke Riwayat</a>
<?php endif;?>
<?php else: ?>
<h1>Riwayat Konsultasi</h1><p>Telusuri konsultasi, gejala yang dipilih, dan hasil diagnosis.</p>
<?php $rows=$model->daftar((string)($_GET['q']??''),(string)($_GET['status']??'')); ?>
<section class="panel"><form class="search" method="get"><input name="q" value="<?=e((string)($_GET['q']??''))?>" placeholder="Cari nama pengguna atau ID konsultasi"><select name="status"><option value="">Semua status</option><?php foreach(['proses'=>'Proses','selesai'=>'Selesai','tidak ditemukan'=>'Tidak ditemukan'] as $v=>$label):?><option value="<?=e($v)?>" <?=($_GET['status']??'')===$v?'selected':''?>><?=e($label)?></option><?php endforeach;?></select><button class="small">Filter</button></form>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Pengguna</th><th>Tanggal</th><th>Gejala</th><th>Hasil</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td>#<?=(int)$r['id_konsultasi']?></td><td><?=e($r['nama'])?></td><td><?=e($r['tanggal_konsultasi'])?></td><td><?=(int)$r['jumlah_gejala']?></td><td><?=(int)$r['jumlah_diagnosis']?></td><td><?=e(labelStatus($r['status']))?></td><td><a href="riwayat.php?id=<?=(int)$r['id_konsultasi']?>">Detail</a></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="7">Belum ada data konsultasi yang sesuai.</td></tr><?php endif;?>
</tbody></table></div></section>
<?php endif;?>
</main></body></html>
