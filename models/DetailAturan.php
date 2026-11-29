<?php
declare(strict_types=1);
class DetailAturan { public function __construct(private PDO $db) {} public function tampilkanDetail(int $idAturan): array { $q=$this->db->prepare('SELECT id_gejala FROM detail_aturan WHERE id_aturan=:id'); $q->execute([':id'=>$idAturan]); return array_map('intval',$q->fetchAll(PDO::FETCH_COLUMN)); } }
