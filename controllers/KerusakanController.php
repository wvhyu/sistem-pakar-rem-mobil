<?php
declare(strict_types=1);
class KerusakanController
{
    public function __construct(private Kerusakan $model) {}
    public function daftar(string $q=''): array { return $this->model->getAll($q); }
    public function detail(int $id): ?array { return $this->model->getById($id); }
    public function simpan(array $input, ?int $id=null): array
    {
        $d=[
            'kode_kerusakan'=>strtoupper(trim((string)($input['kode_kerusakan']??''))),
            'nama_kerusakan'=>trim((string)($input['nama_kerusakan']??'')),
            'deskripsi'=>trim((string)($input['deskripsi']??'')),
            'rekomendasi'=>trim((string)($input['rekomendasi']??'')),
            'status'=>(string)($input['status']??'aktif')
        ];
        if(!preg_match('/^K\d{3}$/',$d['kode_kerusakan'])) return ['sukses'=>false,'pesan'=>'Kode harus berformat K001.'];
        if($d['nama_kerusakan']===''||mb_strlen($d['nama_kerusakan'])>150) return ['sukses'=>false,'pesan'=>'Nama kerusakan wajib diisi maksimal 150 karakter.'];
        if(!in_array($d['status'],['aktif','nonaktif'],true)) return ['sukses'=>false,'pesan'=>'Status tidak valid.'];
        try {
            if($id===null) $this->model->insert($d); else $this->model->update($id,$d);
            return ['sukses'=>true,'pesan'=>$id===null?'Data kerusakan berhasil ditambahkan.':'Data kerusakan berhasil diperbarui.'];
        } catch(PDOException $e) {
            if($e->getCode()==='23000') return ['sukses'=>false,'pesan'=>'Kode kerusakan sudah digunakan.'];
            throw $e;
        }
    }
    public function nonaktifkan(int $id): array
    {
        if(!$this->model->getById($id)) return ['sukses'=>false,'pesan'=>'Data kerusakan tidak ditemukan.'];
        $this->model->deactivate($id);
        return ['sukses'=>true,'pesan'=>'Data kerusakan dinonaktifkan. Riwayat dan relasi tetap terjaga.'];
    }
}
