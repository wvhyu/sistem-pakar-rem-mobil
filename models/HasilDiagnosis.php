<?php
declare(strict_types=1);

class HasilDiagnosis {
    public function __construct(private PDO $db) {}

    public function prosesDiagnosis(
        int $idKonsultasi,
        int $idKerusakan,
        string $penjelasan,
        string $rekomendasi
    ): void {
        $sql = "INSERT INTO hasil_diagnosis
                (id_konsultasi, id_kerusakan, tanggal_diagnosis, penjelasan, rekomendasi)
                VALUES
                (:konsultasi, :kerusakan, NOW(), :penjelasan, :rekomendasi)";

        $q = $this->db->prepare($sql);
        $q->execute([
            ':konsultasi' => $idKonsultasi,
            ':kerusakan' => $idKerusakan,
            ':penjelasan' => $penjelasan,
            ':rekomendasi' => $rekomendasi
        ]);
    }

    public function getByKonsultasi(int $idKonsultasi): array {
        $sql = "SELECT
                    h.id_hasil,
                    h.id_konsultasi,
                    h.tanggal_diagnosis,
                    h.penjelasan,
                    h.rekomendasi,
                    k.kode_kerusakan,
                    k.nama_kerusakan
                FROM hasil_diagnosis h
                JOIN kerusakan k
                    ON k.id_kerusakan = h.id_kerusakan
                WHERE h.id_konsultasi = :id
                ORDER BY h.id_hasil";

        $q = $this->db->prepare($sql);
        $q->execute([':id' => $idKonsultasi]);

        return $q->fetchAll(PDO::FETCH_ASSOC);
    }
}