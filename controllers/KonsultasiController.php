<?php
declare(strict_types=1);
class KonsultasiController {
    private Gejala $gejala; private Konsultasi $konsultasi; private DetailKonsultasi $detailKonsultasi; private Aturan $aturan; private DetailAturan $detailAturan; private Kerusakan $kerusakan; private HasilDiagnosis $hasilDiagnosis;
    public function __construct(private PDO $db){$this->gejala=new Gejala($db);$this->konsultasi=new Konsultasi($db);$this->detailKonsultasi=new DetailKonsultasi($db);$this->aturan=new Aturan($db);$this->detailAturan=new DetailAturan($db);$this->kerusakan=new Kerusakan($db);$this->hasilDiagnosis=new HasilDiagnosis($db);}
    public function getDaftarGejala(): array{return $this->gejala->tampilkanGejala('',true);}
    public function prosesKonsultasi(array $input,int $idPengguna): array {
        $ids=array_values(array_unique(array_filter(array_map(static fn($v)=>filter_var($v,FILTER_VALIDATE_INT)!==false?(int)$v:0,$input),static fn($v)=>$v>0)));
        if(!$ids)return ['sukses'=>false,'pesan'=>'Pilih minimal satu gejala.'];
        if(!$this->gejala->validasiIdAktif($ids))return ['sukses'=>false,'pesan'=>'Pilihan gejala tidak valid atau sudah tidak aktif. Muat ulang halaman.'];
        try {
            $this->db->beginTransaction();
            $idKonsultasi=$this->konsultasi->mulaiKonsultasi($idPengguna);
            foreach($ids as $id)$this->detailKonsultasi->tambahGejala($idKonsultasi,$id);
            $hasil=$this->forwardChaining($ids);
            if(!$hasil){$this->konsultasi->ubahStatus($idKonsultasi,'tidak ditemukan');$this->db->commit();return ['sukses'=>false,'pesan'=>'Tidak ada aturan yang terpenuhi. Kerusakan tidak teridentifikasi.'];}
            foreach($hasil as $item){$this->hasilDiagnosis->prosesDiagnosis($idKonsultasi,(int)$item['kerusakan']['id_kerusakan'],$item['kerusakan']['deskripsi'],$item['kerusakan']['rekomendasi']);}
            $this->konsultasi->ubahStatus($idKonsultasi,'selesai');
            $this->db->commit();
            return ['sukses'=>true,'id_konsultasi'=>$idKonsultasi,'hasil'=>$hasil,'gejala'=>$this->gejala->getByIds($ids)];
        } catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    private function forwardChaining(array $fakta): array {
        $cocok=[];
        foreach($this->aturan->getAturan() as $aturan){if(($aturan['status']??'')!=='aktif')continue;$kondisi=$this->detailAturan->tampilkanDetail((int)$aturan['id_aturan']);if($this->aturan->cocokkanFakta($kondisi,$fakta)){$kerusakan=$this->kerusakan->getDetailKerusakan((int)$aturan['id_kerusakan']);if($kerusakan!==null)$cocok[$kerusakan['id_kerusakan']]=['kode_aturan'=>$aturan['kode_aturan'],'kondisi'=>$kondisi,'kerusakan'=>$kerusakan];}}
        return array_values($cocok);
    }
}
