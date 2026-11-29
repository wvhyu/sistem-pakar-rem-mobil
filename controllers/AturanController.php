<?php
declare(strict_types=1);
class AturanController {
    public function __construct(private Aturan $aturan) {}
    public function data(): array { return $this->aturan->getAturan(); }
    public function pilihanKerusakan(): array { return $this->aturan->getPilihanKerusakan(); }
    public function pilihanGejala(): array { return $this->aturan->getPilihanGejala(); }
    public function tambah(array $data): string {
        $kode=strtoupper(trim((string)($data['kode_aturan']??''))); $id=(int)($data['id_kerusakan']??0); $ids=array_values(array_unique(array_filter(array_map('intval',(array)($data['gejala']??[])),fn($v)=>$v>0)));
        if(!preg_match('/^AT\d{3}$/',$kode)||$id<1||!$ids)return 'Kode aturan, kerusakan, dan minimal satu gejala wajib diisi.';
        try{$this->aturan->tambah($kode,$id,$ids);return 'Aturan berhasil ditambahkan.';}catch(PDOException $e){return 'Gagal menyimpan. Pastikan kode aturan belum digunakan dan pilihan valid.';}
    }
    public function hapus(int $id): void { $this->aturan->hapus($id); }
}
