<?php
declare(strict_types=1);
class DetailKonsultasi { public function __construct(private PDO $db) {} public function tambahGejala(int $idKonsultasi,int $idGejala): void { $q=$this->db->prepare('INSERT INTO detail_konsultasi(id_konsultasi,id_gejala) VALUES(:k,:g)'); $q->execute([':k'=>$idKonsultasi,':g'=>$idGejala]); } }
