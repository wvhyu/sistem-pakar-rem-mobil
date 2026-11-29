# Sistem Pakar Diagnosis Kerusakan Sistem Rem Mobil

Aplikasi web sederhana untuk tugas Rekayasa Perangkat Lunak: diagnosis kerusakan sistem rem mobil menggunakan metode **Forward Chaining**.

## Modul yang tersedia

1. **Konsultasi Diagnosis** — pengguna memilih gejala, sistem mencocokkan fakta dengan aturan IF–THEN, lalu menampilkan kemungkinan kerusakan dan rekomendasi.
2. **Data Gejala** — pakar dapat melihat, mencari, menambah, mengubah, dan menonaktifkan data gejala.
3. **Basis Aturan** — pakar dapat melihat, menambah, dan menonaktifkan aturan yang menghubungkan gejala dengan kerusakan.

Modul Login tidak disertakan pada paket konstruksi ini. Konsultasi demo dicatat menggunakan satu akun pengguna umum yang dibuat otomatis oleh SQL.

## Teknologi

- PHP 8.1 atau lebih baru
- MySQL / MariaDB
- PDO
- HTML, CSS, JavaScript
- XAMPP untuk lingkungan lokal

## Cara menjalankan di XAMPP

1. Ekstrak folder `sistem_pakar_revisi` ke `C:/xampp/htdocs/`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, lalu impor file `sql/schema.sql`.
5. Pastikan konfigurasi database pada `config/Database.php` sesuai dengan lingkungan lokal. Pengaturan bawaan: host `localhost`, database `sistem_pakar_rem`, user `root`, password kosong.
6. Buka salah satu alamat berikut:
   - `http://localhost/sistem_pakar_revisi/public/konsultasi.php`
   - `http://localhost/sistem_pakar_revisi/public/data_gejala.php`
   - `http://localhost/sistem_pakar_revisi/public/basis_aturan.php`

## Struktur folder

```text
sistem_pakar_revisi/
├── config/          # Koneksi database dan autoload
├── controllers/     # Logika pengendali tiap modul
├── models/          # Akses data dan proses diagnosis
├── public/          # Halaman yang diakses melalui browser
│   └── assets/      # CSS dan JavaScript
├── sql/             # Struktur database dan data demo
├── views/           # Tampilan antarmuka
├── .gitignore
└── README.md
```

## Data demo

File SQL menambahkan beberapa gejala, satu contoh kerusakan, satu aturan, dan akun pengguna umum untuk pencatatan konsultasi tanpa login. Data tersebut hanya contoh awal untuk menjalankan simulasi; sesuaikan dengan basis pengetahuan final yang divalidasi kelompok/pakar.

## Catatan

- Hasil diagnosis bergantung pada kelengkapan dan ketepatan aturan yang dimasukkan.
- Sistem ini merupakan prototipe akademik dan bukan pengganti pemeriksaan fisik oleh mekanik profesional.
- Paket ini belum diklaim lolos pengujian integrasi pada semua konfigurasi XAMPP. Lakukan pengujian lokal setelah database diimpor.
