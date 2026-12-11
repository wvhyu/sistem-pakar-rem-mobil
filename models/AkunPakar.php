<?php
declare(strict_types=1);

class AkunPakar
{
    public function __construct(private PDO $db) {}

    public function semua(string $q = ''): array
    {
        $stmt = $this->db->prepare(
            "SELECT id_pengguna,nama,username,status FROM pengguna
             WHERE role='pakar' AND (nama LIKE :nama_q OR username LIKE :user_q)
             ORDER BY nama"
        );
        $term='%' . trim($q) . '%';
        $stmt->execute([':nama_q'=>$term, ':user_q'=>$term]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cari(int $id): ?array
    {
        $stmt=$this->db->prepare("SELECT id_pengguna,nama,username,status FROM pengguna WHERE id_pengguna=:id AND role='pakar'");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function tambah(string $nama,string $username,string $password): void
    {
        $stmt=$this->db->prepare(
            "INSERT INTO pengguna(nama,username,password,role,status)
             VALUES(:nama,:username,:password,'pakar','aktif')"
        );
        $stmt->execute([
            ':nama'=>$nama, ':username'=>$username,
            ':password'=>password_hash($password,PASSWORD_DEFAULT)
        ]);
    }

    public function ubah(int $id,string $nama,string $username,?string $password): void
    {
        if ($password !== null && $password !== '') {
            $stmt=$this->db->prepare(
                "UPDATE pengguna SET nama=:nama,username=:username,password=:password
                 WHERE id_pengguna=:id AND role='pakar'"
            );
            $stmt->execute([':nama'=>$nama,':username'=>$username,':password'=>password_hash($password,PASSWORD_DEFAULT),':id'=>$id]);
            return;
        }
        $stmt=$this->db->prepare(
            "UPDATE pengguna SET nama=:nama,username=:username
             WHERE id_pengguna=:id AND role='pakar'"
        );
        $stmt->execute([':nama'=>$nama,':username'=>$username,':id'=>$id]);
    }

    public function nonaktifkan(int $id): bool
    {
        $stmt=$this->db->prepare("UPDATE pengguna SET status='nonaktif' WHERE id_pengguna=:id AND role='pakar'");
        $stmt->execute([':id'=>$id]);
        return $stmt->rowCount() > 0;
    }

    public function aktifkan(int $id): bool
    {
        $stmt=$this->db->prepare("UPDATE pengguna SET status='aktif' WHERE id_pengguna=:id AND role='pakar'");
        $stmt->execute([':id'=>$id]);
        return $stmt->rowCount() > 0;
    }
}
