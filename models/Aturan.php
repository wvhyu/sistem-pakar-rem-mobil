<?php
declare(strict_types=1);
class Aturan {
    public function __construct(private PDO $db) {}
    public function getAturan(): array {
        $sql = "SELECT a.id_aturan,a.kode_aturan,a.id_kerusakan,a.status,k.kode_kerusakan,k.nama_kerusakan, GROUP_CONCAT(g.kode_gejala ORDER BY g.kode_gejala SEPARATOR ', ') AS daftar_gejala FROM aturan a JOIN kerusakan k ON k.id_kerusakan=a.id_kerusakan LEFT JOIN detail_aturan d ON d.id_aturan=a.id_aturan LEFT JOIN gejala g ON g.id_gejala=d.id_gejala GROUP BY a.id_aturan ORDER BY a.id_aturan";
        return $this->db->query($sql)->fetchAll();
    }
    public function cocokkanFakta(array $kondisi,array $fakta): bool { return count($kondisi)>0 && count(array_diff($kondisi,$fakta))===0; }
    public function tambah(string $kode,int $idKerusakan,array $ids): void {
        $this->db->beginTransaction();
        try { $q=$this->db->prepare("INSERT INTO aturan(kode_aturan,id_kerusakan,status) VALUES(:k,:r,'aktif')"); $q->execute([':k'=>$kode,':r'=>$idKerusakan]); $id=(int)$this->db->lastInsertId(); $d=$this->db->prepare('INSERT INTO detail_aturan(id_aturan,id_gejala) VALUES(:a,:g)'); foreach(array_unique($ids) as $gid)$d->execute([':a'=>$id,':g'=>$gid]); $this->db->commit(); }
        catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    public function hapus(int $id): void { $q=$this->db->prepare("UPDATE aturan SET status='nonaktif' WHERE id_aturan=:id"); $q->execute([':id'=>$id]); }
    public function getPilihanKerusakan(): array { return $this->db->query("SELECT id_kerusakan,kode_kerusakan,nama_kerusakan FROM kerusakan WHERE status='aktif' ORDER BY kode_kerusakan")->fetchAll(); }
    public function getPilihanGejala(): array { return $this->db->query("SELECT id_gejala,kode_gejala,nama_gejala FROM gejala WHERE status='aktif' ORDER BY kode_gejala")->fetchAll(); }
}
