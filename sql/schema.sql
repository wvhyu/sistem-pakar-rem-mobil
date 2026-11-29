CREATE DATABASE IF NOT EXISTS sistem_pakar_rem CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistem_pakar_rem;
CREATE TABLE IF NOT EXISTS pengguna (
 id_pengguna INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL,
 role ENUM('pengguna','pakar','administrator') NOT NULL,
 status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS gejala (
 id_gejala INT AUTO_INCREMENT PRIMARY KEY, kode_gejala VARCHAR(10) NOT NULL UNIQUE,
 nama_gejala VARCHAR(150) NOT NULL, deskripsi TEXT,
 status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS kerusakan (
 id_kerusakan INT AUTO_INCREMENT PRIMARY KEY, kode_kerusakan VARCHAR(10) NOT NULL UNIQUE,
 nama_kerusakan VARCHAR(150) NOT NULL, deskripsi TEXT, rekomendasi TEXT,
 status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS aturan (
 id_aturan INT AUTO_INCREMENT PRIMARY KEY, kode_aturan VARCHAR(10) NOT NULL UNIQUE,
 id_kerusakan INT NOT NULL, status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
 CONSTRAINT fk_aturan_kerusakan FOREIGN KEY(id_kerusakan) REFERENCES kerusakan(id_kerusakan)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS detail_aturan (
 id_detail_aturan INT AUTO_INCREMENT PRIMARY KEY, id_aturan INT NOT NULL, id_gejala INT NOT NULL,
 UNIQUE KEY uq_aturan_gejala(id_aturan,id_gejala),
 CONSTRAINT fk_detailaturan_aturan FOREIGN KEY(id_aturan) REFERENCES aturan(id_aturan) ON DELETE CASCADE,
 CONSTRAINT fk_detailaturan_gejala FOREIGN KEY(id_gejala) REFERENCES gejala(id_gejala)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS konsultasi (
 id_konsultasi INT AUTO_INCREMENT PRIMARY KEY, id_pengguna INT NOT NULL,
 tanggal_konsultasi DATETIME NOT NULL, status ENUM('proses','selesai','tidak ditemukan') NOT NULL DEFAULT 'proses', catatan TEXT NULL,
 CONSTRAINT fk_konsultasi_pengguna FOREIGN KEY(id_pengguna) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS detail_konsultasi (
 id_detail_konsultasi INT AUTO_INCREMENT PRIMARY KEY, id_konsultasi INT NOT NULL, id_gejala INT NOT NULL,
 CONSTRAINT fk_detailkonsultasi_konsultasi FOREIGN KEY(id_konsultasi) REFERENCES konsultasi(id_konsultasi) ON DELETE CASCADE,
 CONSTRAINT fk_detailkonsultasi_gejala FOREIGN KEY(id_gejala) REFERENCES gejala(id_gejala)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS hasil_diagnosis (
 id_hasil INT AUTO_INCREMENT PRIMARY KEY, id_konsultasi INT NOT NULL, id_kerusakan INT NOT NULL,
 tanggal_diagnosis DATETIME NOT NULL, penjelasan TEXT, rekomendasi TEXT, nilai_kepercayaan FLOAT NULL,
 CONSTRAINT fk_hasil_konsultasi FOREIGN KEY(id_konsultasi) REFERENCES konsultasi(id_konsultasi) ON DELETE CASCADE,
 CONSTRAINT fk_hasil_kerusakan FOREIGN KEY(id_kerusakan) REFERENCES kerusakan(id_kerusakan)
) ENGINE=InnoDB;
-- Data contoh untuk uji lokal. Ganti hash password sesuai kebutuhan.
INSERT IGNORE INTO gejala(kode_gejala,nama_gejala,deskripsi) VALUES
('G001','Pedal rem terasa lebih dalam','Pedal diinjak lebih jauh dari biasanya'),
('G002','Bunyi decit saat rem','Terdengar suara dari area rem'),
('G003','Getaran saat pengereman','Setir atau pedal bergetar saat pengereman');
INSERT IGNORE INTO kerusakan(kode_kerusakan,nama_kerusakan,deskripsi,rekomendasi) VALUES
('K001','Kampas Rem Aus','Kampas rem mengalami keausan sehingga kemampuan pengereman berkurang.','Periksa ketebalan kampas rem dan ganti sesuai spesifikasi kendaraan.');
INSERT IGNORE INTO aturan(kode_aturan,id_kerusakan) SELECT 'AT001',id_kerusakan FROM kerusakan WHERE kode_kerusakan='K001';
INSERT IGNORE INTO detail_aturan(id_aturan,id_gejala) SELECT a.id_aturan,g.id_gejala FROM aturan a JOIN gejala g ON g.kode_gejala IN ('G001','G002') WHERE a.kode_aturan='AT001';
-- Buat hash password dengan: php -r "echo password_hash('rahasia123', PASSWORD_DEFAULT);"
-- INSERT pengguna setelah hash dibuat: INSERT INTO pengguna(nama,username,password,role) VALUES ('Pengguna Demo','pengguna','HASH','pengguna'),('Pakar Demo','pakar','HASH','pakar');

-- Akun sistem untuk mencatat konsultasi tanpa modul login pada tugas konstruksi ini.
INSERT IGNORE INTO pengguna(id_pengguna,nama,username,password,role,status) VALUES (1,'Pengguna Umum','guest','-', 'pengguna','aktif');
