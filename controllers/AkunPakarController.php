<?php
declare(strict_types=1);

class AkunPakarController
{
    public function __construct(private AkunPakar $model) {}

    public function daftar(string $q=''): array { return $this->model->semua($q); }
    public function detail(int $id): ?array { return $this->model->cari($id); }

    public function simpan(array $input,?int $id=null): array
    {
        $nama=trim((string)($input['nama']??''));
        $username=trim((string)($input['username']??''));
        $password=(string)($input['password']??'');

        if($nama===''||mb_strlen($nama)>100) return ['sukses'=>false,'pesan'=>'Nama wajib diisi maksimal 100 karakter.'];
        if(!preg_match('/^[a-zA-Z0-9._-]{4,50}$/',$username)) return ['sukses'=>false,'pesan'=>'Username harus 4–50 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau strip.'];
        if($id===null && strlen($password)<10) return ['sukses'=>false,'pesan'=>'Password akun baru minimal 10 karakter.'];
        if($id!==null && $password!=='' && strlen($password)<10) return ['sukses'=>false,'pesan'=>'Password baru minimal 10 karakter.'];

        try {
            if($id===null) $this->model->tambah($nama,$username,$password);
            else {
                if(!$this->model->cari($id)) return ['sukses'=>false,'pesan'=>'Akun pakar tidak ditemukan.'];
                $this->model->ubah($id,$nama,$username,$password===''?null:$password);
            }
            return ['sukses'=>true,'pesan'=>$id===null?'Akun pakar berhasil dibuat.':'Data akun pakar berhasil diperbarui.'];
        } catch(PDOException $e) {
            if($e->getCode()==='23000') return ['sukses'=>false,'pesan'=>'Username sudah digunakan akun lain.'];
            throw $e;
        }
    }

    public function ubahStatus(int $id,string $aksi): array
    {
        if(!$this->model->cari($id)) return ['sukses'=>false,'pesan'=>'Akun pakar tidak ditemukan.'];
        $ok = $aksi==='aktifkan' ? $this->model->aktifkan($id) : ($aksi==='nonaktifkan' ? $this->model->nonaktifkan($id) : false);
        if(!$ok) return ['sukses'=>false,'pesan'=>'Status akun tidak berubah.'];
        return ['sukses'=>true,'pesan'=>$aksi==='aktifkan'?'Akun pakar berhasil diaktifkan.':'Akun pakar berhasil dinonaktifkan.'];
    }
}
