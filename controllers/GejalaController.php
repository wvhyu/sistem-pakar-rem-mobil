<?php
declare(strict_types=1);
class GejalaController {
    private Gejala $gejala;
    public function __construct(PDO $db){$this->gejala=new Gejala($db);}
    public function getDataGejala(string $q=''):array{return $this->gejala->tampilkanGejala($q);}
    public function getDetailGejala(int $id):?array{return $this->gejala->getById($id);}
    public function tambahGejala(array $data):array{return $this->simpan($data,null);}
    public function updateGejala(int $id,array $data):array{if(!$this->gejala->getById($id))return ['sukses'=>false,'pesan'=>'Data gejala tidak ditemukan.'];return $this->simpan($data,$id);}
    private function simpan(array $data,?int $id):array{
        $data['kode_gejala']=strtoupper(trim((string)($data['kode_gejala']??'')));$data['nama_gejala']=trim((string)($data['nama_gejala']??''));$data['deskripsi']=trim((string)($data['deskripsi']??''));$data['status']=(string)($data['status']??'aktif');
        if(!preg_match('/^G\d{3}$/',$data['kode_gejala']))return ['sukses'=>false,'pesan'=>'Kode harus berformat G001.'];
        if($data['nama_gejala']===''||mb_strlen($data['nama_gejala'])>150)return ['sukses'=>false,'pesan'=>'Nama gejala wajib diisi maksimal 150 karakter.'];
        if(!in_array($data['status'],['aktif','nonaktif'],true))return ['sukses'=>false,'pesan'=>'Status tidak valid.'];
        try{$data['id_gejala']=$id;$this->gejala->isiData($data);$id===null?$this->gejala->tambahGejala():$this->gejala->ubahGejala();return ['sukses'=>true,'pesan'=>$id===null?'Data gejala ditambahkan.':'Data gejala diperbarui.'];}
        catch(PDOException $e){if($e->getCode()==='23000')return ['sukses'=>false,'pesan'=>'Kode gejala sudah digunakan atau masih memiliki relasi.'];throw $e;}
    }
    public function deleteGejala(int $id):array{if(!$this->gejala->getById($id))return ['sukses'=>false,'pesan'=>'Data gejala tidak ditemukan.'];$this->gejala->hapusGejala($id);return ['sukses'=>true,'pesan'=>'Gejala dinonaktifkan. Riwayat dan relasi tetap terjaga.'];}
}
