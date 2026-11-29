<?php
declare(strict_types=1);
class Kerusakan { public function __construct(private PDO $db) {} public function getDetailKerusakan(int $id): ?array { $q=$this->db->prepare("SELECT * FROM kerusakan WHERE id_kerusakan=:id AND status='aktif'"); $q->execute([':id'=>$id]); return $q->fetch()?:null; } }
