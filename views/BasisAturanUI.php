<?php
declare(strict_types=1);
class BasisAturanUI {
 public function __construct(private AturanController $controller) {}
 public function tampil(): void {
  $pesan=''; if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf(); if(isset($_POST['hapus'])){$this->controller->hapus((int)$_POST['hapus']);$pesan='Aturan dinonaktifkan.';}else{$pesan=$this->controller->tambah($_POST);}}
  $data=$this->controller->data();$kerusakan=$this->controller->pilihanKerusakan();$gejala=$this->controller->pilihanGejala();
  ?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Basis Aturan</title><link rel="stylesheet" href="assets/style.css"></head><body><main class="container"><h1>Basis Aturan</h1><p>Pengelolaan aturan diagnosis Forward Chaining.</p><?php if($pesan):?><div class="alert"><?=e($pesan)?></div><?php endif;?>
  <section class="panel"><h2>Tambah Aturan</h2><form method="post"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><label>Kode Aturan <input name="kode_aturan" placeholder="AT001" required></label><label>Hasil Kerusakan <select name="id_kerusakan" required><option value="">Pilih kerusakan</option><?php foreach($kerusakan as $k):?><option value="<?=$k['id_kerusakan']?>"><?=e($k['kode_kerusakan'].' - '.$k['nama_kerusakan'])?></option><?php endforeach;?></select></label><h3>Kondisi Gejala</h3><?php foreach($gejala as $g):?><label class="symptom"><input type="checkbox" name="gejala[]" value="<?=$g['id_gejala']?>"> <?=e($g['kode_gejala'].' - '.$g['nama_gejala'])?></label><?php endforeach;?><button type="submit">Simpan Aturan</button></form></section>
  <section class="panel"><h2>Daftar Aturan</h2><table><thead><tr><th>Kode</th><th>Kerusakan</th><th>Kondisi Gejala</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($data as $r):?><tr><td><?=e($r['kode_aturan'])?></td><td><?=e($r['kode_kerusakan'].' - '.$r['nama_kerusakan'])?></td><td><?=e($r['daftar_gejala']??'-')?></td><td><?=e($r['status'])?></td><td><?php if($r['status']==='aktif'):?><form method="post"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><button name="hapus" value="<?=$r['id_aturan']?>" class="secondary">Nonaktifkan</button></form><?php endif;?></td></tr><?php endforeach;?></tbody></table></section></main></body></html><?php
 }
}
