<?php
declare(strict_types=1);
class Gejala {
    private ?int $idGejala=null; private string $kodeGejala=''; private string $namaGejala=''; private string $deskripsi=''; private string $status='aktif';
    public function __construct(private PDO $db) {}
    public function isiData(array $data): void {
        $this->idGejala=isset($data['id_gejala'])?(int)$data['id_gejala']:null;
        $this->kodeGejala=strtoupper(trim((string)($data['kode_gejala']??'')));
        $this->namaGejala=trim((string)($data['nama_gejala']??''));
        $this->deskripsi=trim((string)($data['deskripsi']??''));
        $this->status=(string)($data['status']??'aktif');
    }
    public function tampilkanGejala(string $kataKunci='', bool $hanyaAktif=false): array {
        $sql='SELECT id_gejala,kode_gejala,nama_gejala,deskripsi,status FROM gejala WHERE (kode_gejala LIKE :k1 OR nama_gejala LIKE :k2)';
        if($hanyaAktif) $sql.=" AND status='aktif'";
        $sql.=' ORDER BY kode_gejala'; $q=$this->db->prepare($sql); $like='%'.$kataKunci.'%'; $q->execute([':k1'=>$like,':k2'=>$like]); return $q->fetchAll();
    }
    public function getById(int $id): ?array { $q=$this->db->prepare('SELECT * FROM gejala WHERE id_gejala=:id'); $q->execute([':id'=>$id]); return $q->fetch()?:null; }
    public function getByIds(array $ids): array {
        if(!$ids)return []; $marks=implode(',',array_fill(0,count($ids),'?')); $q=$this->db->prepare("SELECT id_gejala,kode_gejala,nama_gejala FROM gejala WHERE status='aktif' AND id_gejala IN ($marks)"); $q->execute(array_values($ids)); return $q->fetchAll();
    }
    public function validasiIdAktif(array $ids): bool { return count($this->getByIds($ids))===count($ids); }
    public function tambahGejala(): void { $q=$this->db->prepare('INSERT INTO gejala(kode_gejala,nama_gejala,deskripsi,status) VALUES(:k,:n,:d,:s)'); $q->execute([':k'=>$this->kodeGejala,':n'=>$this->namaGejala,':d'=>$this->deskripsi,':s'=>$this->status]); }
    public function ubahGejala(): void { $q=$this->db->prepare('UPDATE gejala SET kode_gejala=:k,nama_gejala=:n,deskripsi=:d,status=:s WHERE id_gejala=:id'); $q->execute([':k'=>$this->kodeGejala,':n'=>$this->namaGejala,':d'=>$this->deskripsi,':s'=>$this->status,':id'=>$this->idGejala]); }
    // Soft delete menjaga referensi aturan dan riwayat konsultasi.
    public function hapusGejala(int $id): void { $q=$this->db->prepare("UPDATE gejala SET status='nonaktif' WHERE id_gejala=:id"); $q->execute([':id'=>$id]); }
}
