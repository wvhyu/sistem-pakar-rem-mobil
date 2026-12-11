<?php
declare(strict_types=1);

class RiwayatKonsultasi
{
    public function __construct(private PDO $db) {}

    public function daftar(string $keyword = '', string $status = ''): array
    {
        $sql = "SELECT k.id_konsultasi, k.tanggal_konsultasi, k.status, k.catatan, p.nama,
                       COUNT(DISTINCT dk.id_gejala) AS jumlah_gejala,
                       COUNT(DISTINCT h.id_hasil) AS jumlah_diagnosis
                FROM konsultasi k
                JOIN pengguna p ON p.id_pengguna = k.id_pengguna
                LEFT JOIN detail_konsultasi dk ON dk.id_konsultasi = k.id_konsultasi
                LEFT JOIN hasil_diagnosis h ON h.id_konsultasi = k.id_konsultasi
                WHERE (p.nama LIKE :nama_q OR CAST(k.id_konsultasi AS CHAR) LIKE :id_q)";
        $params = [':nama_q' => '%' . trim($keyword) . '%', ':id_q' => '%' . trim($keyword) . '%'];
        if (in_array($status, ['proses', 'selesai', 'tidak ditemukan'], true)) {
            $sql .= " AND k.status = :status";
            $params[':status'] = $status;
        }
        $sql .= " GROUP BY k.id_konsultasi, k.tanggal_konsultasi, k.status, k.catatan, p.nama ORDER BY k.tanggal_konsultasi DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function detail(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT k.id_konsultasi, k.tanggal_konsultasi, k.status, k.catatan, p.nama
             FROM konsultasi k JOIN pengguna p ON p.id_pengguna = k.id_pengguna
             WHERE k.id_konsultasi = :id"
        );
        $stmt->execute([':id' => $id]);
        $konsultasi = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$konsultasi) return null;

        $gejala = $this->db->prepare(
            "SELECT g.kode_gejala, g.nama_gejala, g.deskripsi
             FROM detail_konsultasi d JOIN gejala g ON g.id_gejala = d.id_gejala
             WHERE d.id_konsultasi = :id ORDER BY g.kode_gejala"
        );
        $gejala->execute([':id' => $id]);
        $hasil = $this->db->prepare(
            "SELECT h.tanggal_diagnosis, h.penjelasan, h.rekomendasi, h.nilai_kepercayaan,
                    r.kode_kerusakan, r.nama_kerusakan
             FROM hasil_diagnosis h JOIN kerusakan r ON r.id_kerusakan = h.id_kerusakan
             WHERE h.id_konsultasi = :id ORDER BY h.id_hasil"
        );
        $hasil->execute([':id' => $id]);
        return ['konsultasi' => $konsultasi, 'gejala' => $gejala->fetchAll(PDO::FETCH_ASSOC), 'hasil' => $hasil->fetchAll(PDO::FETCH_ASSOC)];
    }
}
