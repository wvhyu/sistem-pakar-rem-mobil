<?php
session_start();
require_once __DIR__ . '/../config/autoload.php';
require_once __DIR__ . '/../config/Auth.php';
Auth::requireRole(['administrator']);

$controller=new AkunPakarController(new AkunPakar(Database::getKoneksi()));
$pesan='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $aksi=(string)($_POST['aksi']??'');
    if($aksi==='aktifkan'||$aksi==='nonaktifkan'){
        $hasil=$controller->ubahStatus((int)($_POST['id_pengguna']??0),$aksi);
    }else{
        $id=$aksi==='ubah'?(int)($_POST['id_pengguna']??0):null;
        $hasil=$controller->simpan($_POST,$id);
    }
    $pesan=$hasil['pesan'];
}

$mode=(string)($_GET['form']??'');
if(in_array($mode,['tambah','ubah','lihat'],true)){
    $id=(int)($_GET['id']??0);
    $data=$mode==='tambah'?null:$controller->detail($id);
    if($mode!=='tambah'&&$data===null){http_response_code(404);$pesan='Akun pakar tidak ditemukan.';}
    else{
        $readonly=$mode==='lihat';
        $title=['tambah'=>'Tambah Akun Pakar','ubah'=>'Edit Akun Pakar','lihat'=>'Detail Akun Pakar'][$mode];
        ?>
        <!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?></title><link rel="stylesheet" href="assets/style.css"></head><body>
        <header class="top"><b>Sistem Pakar Diagnosis Rem Mobil</b><nav><a href="dashboard.php">Dashboard</a> · <a href="akun_pakar.php">Akun Pakar</a></nav></header>
        <main class="container narrow"><section class="panel"><h1><?=e($title)?></h1>
        <form method="post" action="akun_pakar.php"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="aksi" value="<?=$mode==='tambah'?'tambah':'ubah'?>"><input type="hidden" name="id_pengguna" value="<?=(int)($data['id_pengguna']??0)?>">
        <label>Nama lengkap</label><input name="nama" maxlength="100" value="<?=e($data['nama']??'')?>" <?=$readonly?'readonly':'required'?>>
        <label>Username</label><input name="username" minlength="4" maxlength="50" pattern="[a-zA-Z0-9._-]+" value="<?=e($data['username']??'')?>" <?=$readonly?'readonly':'required'?>>
        <?php if(!$readonly):?><label><?=$mode==='tambah'?'Password (minimal 10 karakter)':'Password baru (kosongkan jika tidak diubah)'?></label><input type="password" name="password" minlength="10" autocomplete="new-password" <?=$mode==='tambah'?'required':''?>>
        <?php else:?><label>Status</label><input value="<?=e(ucfirst($data['status']))?>" readonly><?php endif;?>
        <?php if(!$readonly):?><button type="submit">Simpan Akun</button><?php endif;?> <a class="button secondary" href="akun_pakar.php">Kembali</a></form></section></main></body></html>
        <?php
        exit;
    }
}

$rows=$controller->daftar((string)($_GET['q']??''));
$user=Auth::user();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Manajemen Akun Pakar</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="top"><b>Sistem Pakar Diagnosis Rem Mobil</b><nav><a href="dashboard.php">Dashboard</a> · <a href="data_gejala.php">Data Gejala</a> · <a href="data_kerusakan.php">Data Kerusakan</a> · <a href="basis_aturan.php">Basis Aturan</a> · <span><?=e($user['nama']??'Administrator')?></span></nav></header>
<main class="container"><h1>Manajemen Akun Pakar</h1><p>Administrator dapat membuat dan mengelola akun dengan hak akses pakar.</p>
<?php if($pesan!==''):?><div class="alert"><?=e($pesan)?></div><?php endif;?>
<section class="panel"><form class="search" method="get"><input name="q" value="<?=e((string)($_GET['q']??''))?>" placeholder="Cari nama atau username pakar"><button class="small">Cari</button><a class="button" href="akun_pakar.php?form=tambah">+ Tambah Akun Pakar</a></form>
<div class="table-wrap"><table><thead><tr><th>Nama</th><th>Username</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=e($r['nama'])?></td><td><?=e($r['username'])?></td><td><?=e(ucfirst($r['status']))?></td><td><a href="?form=lihat&id=<?=(int)$r['id_pengguna']?>">Lihat</a> · <a href="?form=ubah&id=<?=(int)$r['id_pengguna']?>">Edit</a> · <form class="inline" method="post"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="id_pengguna" value="<?=(int)$r['id_pengguna']?>"><?php if($r['status']==='aktif'):?><input type="hidden" name="aksi" value="nonaktifkan"><button class="link danger" onclick="return confirm('Nonaktifkan akun pakar ini?')">Nonaktifkan</button><?php else:?><input type="hidden" name="aksi" value="aktifkan"><button class="link" onclick="return confirm('Aktifkan akun pakar ini?')">Aktifkan</button><?php endif;?></form></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="4">Belum ada akun pakar. Gunakan tombol Tambah Akun Pakar untuk membuat akun pertama.</td></tr><?php endif;?>
</tbody></table></div></section></main></body></html>
