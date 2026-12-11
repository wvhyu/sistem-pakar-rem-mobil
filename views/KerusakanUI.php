<?php
declare(strict_types=1);
class KerusakanUI
{
    public function __construct(private KerusakanController $controller) {}
    public function tampil(): void
    {
        $pesan='';
        if($_SERVER['REQUEST_METHOD']==='POST'){
            verify_csrf();
            $aksi=(string)($_POST['aksi']??'');
            $hasil=$aksi==='nonaktifkan'
                ? $this->controller->nonaktifkan((int)($_POST['id_kerusakan']??0))
                : $this->controller->simpan($_POST,$aksi==='ubah'?(int)($_POST['id_kerusakan']??0):null);
            $pesan=$hasil['pesan'];
        }
        $mode=(string)($_GET['form']??'');
        if(in_array($mode,['tambah','ubah','lihat'],true)){
            $id=(int)($_GET['id']??0);$data=$mode==='tambah'?null:$this->controller->detail($id);
            if($mode!=='tambah'&&$data===null){http_response_code(404);$pesan='Data kerusakan tidak ditemukan.';}
            else{$this->form($mode,$data);return;}
        }
        $this->tabel((string)($_GET['q']??''),$pesan);
    }
    private function tabel(string $q,string $pesan): void
    {
        $rows=$this->controller->daftar($q);
        ?>
        <!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Data Kerusakan</title><link rel="stylesheet" href="assets/style.css"></head><body>
        <header class="top"><b>Sistem Pakar Diagnosis Rem Mobil</b><nav><a href="dashboard.php">Dashboard</a> · <a href="data_gejala.php">Data Gejala</a> · <a href="basis_aturan.php">Basis Aturan</a> · <span><?=e(Auth::user()['nama']??'Staf')?></span> <form class="inline" method="post" action="logout.php"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><button class="secondary small" type="submit">Logout</button></form></nav></header>
        <main class="container"><h1>Data Kerusakan</h1><p>Kelola jenis kerusakan dan rekomendasi penanganan.</p>
        <?php if($pesan!==''):?><div class="alert"><?=e($pesan)?></div><?php endif;?>
        <section class="panel"><form class="search" method="get"><input name="q" value="<?=e($q)?>" placeholder="Cari kode atau nama kerusakan"><button class="small">Cari</button><a class="button" href="data_kerusakan.php?form=tambah">+ Tambah Kerusakan</a></form>
        <div class="table-wrap"><table><thead><tr><th>Kode</th><th>Nama Kerusakan</th><th>Deskripsi</th><th>Rekomendasi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        <?php foreach($rows as $r):?><tr><td><?=e($r['kode_kerusakan'])?></td><td><?=e($r['nama_kerusakan'])?></td><td><?=e($r['deskripsi'])?></td><td><?=e($r['rekomendasi'])?></td><td><?=e(ucfirst($r['status']))?></td><td><a href="?form=lihat&id=<?=(int)$r['id_kerusakan']?>">Lihat</a> · <a href="?form=ubah&id=<?=(int)$r['id_kerusakan']?>">Edit</a> · <?php if($r['status']==='aktif'):?><form class="inline" method="post" onsubmit="return confirm('Nonaktifkan data ini?')"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="aksi" value="nonaktifkan"><input type="hidden" name="id_kerusakan" value="<?=(int)$r['id_kerusakan']?>"><button class="link danger">Nonaktifkan</button></form><?php else:?>-<?php endif;?></td></tr><?php endforeach;?>
        <?php if(!$rows):?><tr><td colspan="6">Data tidak ditemukan.</td></tr><?php endif;?>
        </tbody></table></div></section></main></body></html>
        <?php
    }
    private function form(string $mode,?array $r): void
    {
        $read=$mode==='lihat';$title=['tambah'=>'Tambah Kerusakan','ubah'=>'Edit Kerusakan','lihat'=>'Detail Kerusakan'][$mode];
        ?>
        <!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?></title><link rel="stylesheet" href="assets/style.css"></head><body>
        <header class="top"><b>Sistem Pakar Diagnosis Rem Mobil</b><a href="dashboard.php">Dashboard</a></header>
        <main class="container narrow"><section class="panel"><h1><?=e($title)?></h1><form method="post" action="data_kerusakan.php"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="aksi" value="<?=$mode==='tambah'?'tambah':'ubah'?>"><input type="hidden" name="id_kerusakan" value="<?=(int)($r['id_kerusakan']??0)?>">
        <label>Kode Kerusakan</label><input name="kode_kerusakan" value="<?=e($r['kode_kerusakan']??'')?>" placeholder="K001" <?=$read?'readonly':'required'?>>
        <label>Nama Kerusakan</label><input name="nama_kerusakan" value="<?=e($r['nama_kerusakan']??'')?>" <?=$read?'readonly':'required'?>>
        <label>Deskripsi</label><textarea name="deskripsi" <?=$read?'readonly':''?>><?=e($r['deskripsi']??'')?></textarea>
        <label>Rekomendasi Penanganan</label><textarea name="rekomendasi" <?=$read?'readonly':''?>><?=e($r['rekomendasi']??'')?></textarea>
        <label>Status</label><select name="status" <?=$read?'disabled':''?>><option value="aktif" <?=($r['status']??'aktif')==='aktif'?'selected':''?>>Aktif</option><option value="nonaktif" <?=($r['status']??'')==='nonaktif'?'selected':''?>>Nonaktif</option></select>
        <?php if(!$read):?><button type="submit">Simpan Data</button><?php endif;?> <a class="button secondary" href="data_kerusakan.php">Kembali</a></form></section></main></body></html>
        <?php
    }
}
