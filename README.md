# Sistem Pakar Diagnosis Kerusakan Sistem Rem Mobil

Aplikasi web prototipe untuk membantu proses identifikasi awal kerusakan sistem rem mobil berdasarkan gejala yang dipilih pengguna. Sistem menerapkan metode **Forward Chaining** dengan aturan berbentuk **IF–THEN**.

> **Status proyek:** Prototipe akademik untuk pembelajaran Rekayasa Perangkat Lunak. Hasil diagnosis bukan pengganti pemeriksaan fisik oleh teknisi atau mekanik profesional.

## Fitur

- **Konsultasi diagnosis** — pengguna memilih gejala, lalu sistem memeriksa aturan yang seluruh kondisi gejalanya terpenuhi.
- **Pengelolaan data gejala** — melihat, mencari, menambah, mengubah, dan menonaktifkan data gejala.
- **Pengelolaan basis aturan** — melihat, menambah, dan menonaktifkan aturan yang menghubungkan kumpulan gejala dengan data kerusakan.
- **Penyimpanan riwayat konsultasi dan hasil diagnosis** pada database.
- **Validasi input dan perlindungan formulir CSRF** pada alur konsultasi.

## Teknologi

- PHP 8.1+
- MySQL atau MariaDB
- PDO (PHP Data Objects)
- HTML, CSS, JavaScript
- XAMPP untuk lingkungan pengembangan lokal

## Struktur proyek

```text
sistem-pakar-rem-mobil/
├── config/          # Koneksi database dan autoload
├── controllers/     # Alur aplikasi untuk setiap modul
├── models/          # Akses data dan logika diagnosis
├── public/          # Halaman aplikasi dan aset statis
│   └── assets/
├── sql/             # Skema database dan data demo
├── views/           # Tampilan antarmuka
├── docs/            # Dokumentasi algoritma dan pengujian
├── .gitignore
└── README.md
```

## Persiapan dan instalasi lokal

1. Pastikan PHP 8.1+ dan MySQL/MariaDB tersedia. XAMPP dapat digunakan untuk menjalankan keduanya secara lokal.
2. Clone repository ini ke folder web server lokal, misalnya `C:/xampp/htdocs/sistem-pakar-rem-mobil`.
3. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
4. Buka phpMyAdmin, lalu impor file `sql/schema.sql`. Skrip tersebut membuat database `sistem_pakar_rem` beserta tabel dan data demo.
5. Periksa konfigurasi koneksi pada `config/Database.php`. Nilai bawaan: host `localhost`, database `sistem_pakar_rem`, user `root`, password kosong. Sesuaikan dengan konfigurasi lokal masing-masing.
6. Buka halaman aplikasi melalui browser:
   - Konsultasi: `http://localhost/sistem-pakar-rem-mobil/public/konsultasi.php`
   - Data gejala: `http://localhost/sistem-pakar-rem-mobil/public/data_gejala.php`
   - Basis aturan: `http://localhost/sistem-pakar-rem-mobil/public/basis_aturan.php`

> Jika nama folder hasil clone berbeda, sesuaikan bagian URL setelah `localhost/`.

## Gambaran metode Forward Chaining

Forward Chaining adalah pendekatan penalaran yang memulai proses dari fakta yang diketahui, kemudian memeriksa aturan untuk memperoleh kesimpulan.

Dalam aplikasi ini:
1. Pengguna memilih satu atau lebih gejala aktif sebagai fakta awal.
2. Sistem memvalidasi pilihan gejala dan menyimpan data konsultasi.
3. Sistem mengambil aturan yang berstatus aktif.
4. Kondisi suatu aturan dibandingkan dengan fakta pilihan pengguna. Aturan terpenuhi jika **semua gejala yang disyaratkan aturan tersebut terdapat dalam pilihan pengguna**.
5. Jika aturan terpenuhi, data kerusakan terkait diambil sebagai hasil diagnosis. Hasil untuk kerusakan yang sama tidak ditampilkan berulang.
6. Jika tidak ada aturan yang terpenuhi, sistem menyampaikan bahwa kerusakan belum dapat diidentifikasi berdasarkan aturan yang tersedia.

Penjelasan alur dan contoh aturan tersedia di [Dokumentasi Forward Chaining](docs/ALGORITMA-FORWARD-CHAINING.md).

## Database dan data demo

Database utama bernama `sistem_pakar_rem`. Tabel inti meliputi:

- `pengguna` — identitas pengguna sistem.
- `gejala` — daftar gejala yang dapat dipilih.
- `kerusakan` — data jenis kerusakan dan rekomendasi.
- `aturan` — aturan yang menghubungkan kerusakan dengan basis gejala.
- `detail_aturan` — daftar gejala pembentuk setiap aturan.
- `konsultasi` dan `detail_konsultasi` — data konsultasi dan gejala yang dipilih.
- `hasil_diagnosis` — kesimpulan dan rekomendasi yang disimpan.

Data pada `sql/schema.sql` merupakan **data contoh untuk simulasi awal**, bukan basis pengetahuan otomotif yang telah divalidasi secara menyeluruh. Tambahkan dan validasi gejala, aturan, serta rekomendasi bersama dosen pembimbing atau pakar yang kompeten sebelum penggunaan di luar kebutuhan akademik.

## Pengujian

Skenario pengujian manual yang disarankan tersedia di [Dokumentasi Pengujian](docs/PENGUJIAN.md). Pengujian perlu dilakukan pada lingkungan lokal setelah database diimpor; repository ini tidak menyatakan bahwa seluruh skenario telah dijalankan atau lulus.

## Batasan

- Akurasi hasil bergantung pada kelengkapan, konsistensi, dan validitas basis aturan.
- Sistem menggunakan pencocokan aturan berdasarkan seluruh gejala prasyarat yang dipilih; sistem tidak menghitung probabilitas atau tingkat kepastian diagnosis.
- Paket konstruksi ini tidak menyertakan modul login. Konsultasi demo dicatat menggunakan akun pengguna umum yang disiapkan oleh skrip SQL.
- Aplikasi merupakan prototipe akademik dan tidak boleh dijadikan satu-satunya dasar untuk menentukan keamanan kendaraan.

## Kontribusi dan pengembangan

Saran, pelaporan bug, dan pengembangan fitur dapat diajukan melalui GitHub Issues atau Pull Request pada repository ini.

## Lisensi

Belum ada lisensi open-source yang ditetapkan. Penggunaan ulang dan distribusi kode perlu mendapat persetujuan pemilik repository.
