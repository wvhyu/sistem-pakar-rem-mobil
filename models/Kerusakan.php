<?php
declare(strict_types=1);

class Kerusakan
{
    public function __construct(private PDO $db) {}
    public function getAll(string $keyword = ''): array
    {
        $stmt = $this->db->prepare("SELECT * FROM kerusakan WHERE kode_kerusakan LIKE :q OR nama_kerusakan LIKE :q ORDER BY id_kerusakan DESC");
        $stmt->execute([':q' => '%' . trim($keyword) . '%']);
        return $stmt->fetchAll();
    }
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM kerusakan WHERE id_kerusakan=:id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }
    public function insert(array $d): void
    {
        $stmt=$this->db->prepare("INSERT INTO kerusakan(kode_kerusakan,nama_kerusakan,deskripsi,rekomendasi,status) VALUES(:kode,:nama,:deskripsi,:rekomendasi,:status)");
        $stmt->execute([':kode'=>$d['kode_kerusakan'],':nama'=>$d['nama_kerusakan'],':deskripsi'=>$d['deskripsi'],':rekomendasi'=>$d['rekomendasi'],':status'=>$d['status']]);
    }
    public function update(int $id,array $d): void
    {
        $stmt=$this->db->prepare("UPDATE kerusakan SET kode_kerusakan=:kode,nama_kerusakan=:nama,deskripsi=:deskripsi,rekomendasi=:rekomendasi,status=:status WHERE id_kerusakan=:id");
        $stmt->execute([':kode'=>$d['kode_kerusakan'],':nama'=>$d['nama_kerusakan'],':deskripsi'=>$d['deskripsi'],':rekomendasi'=>$d['rekomendasi'],':status'=>$d['status'],':id'=>$id]);
    }
    public function deactivate(int $id): void
    {
        $stmt=$this->db->prepare("UPDATE kerusakan SET status='nonaktif' WHERE id_kerusakan=:id");
        $stmt->execute([':id'=>$id]);
    }
}
