<?php
declare(strict_types=1);
class Konsultasi {
    public function __construct(private PDO $db) {}
    public function mulaiKonsultasi(int $idPengguna): int { $q=$this->db->prepare("INSERT INTO konsultasi(id_pengguna,tanggal_konsultasi,status) VALUES(:p,NOW(),'proses')"); $q->execute([':p'=>$idPengguna]); return (int)$this->db->lastInsertId(); }
    public function ubahStatus(int $id,string $status): void { $q=$this->db->prepare('UPDATE konsultasi SET status=:s WHERE id_konsultasi=:id'); $q->execute([':s'=>$status,':id'=>$id]); }
}
