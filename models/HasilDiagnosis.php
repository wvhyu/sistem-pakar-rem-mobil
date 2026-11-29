<?php
declare(strict_types=1);
class HasilDiagnosis { public function __construct(private PDO $db) {} public function prosesDiagnosis(int $idKonsultasi,int $idKerusakan,string $penjelasan,string $rekomendasi,?float $nilai=null): int { $q=$this->db->prepare('INSERT INTO hasil_diagnosis(id_konsultasi,id_kerusakan,tanggal_diagnosis,penjelasan,rekomendasi,nilai_kepercayaan) VALUES(:k,:r,NOW(),:p,:rek,:n)'); $q->execute([':k'=>$idKonsultasi,':r'=>$idKerusakan,':p'=>$penjelasan,':rek'=>$rekomendasi,':n'=>$nilai]); return (int)$this->db->lastInsertId(); } }
