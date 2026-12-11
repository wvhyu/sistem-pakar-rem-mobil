# Skenario Pengujian Manual

Dokumen ini berisi skenario yang disarankan untuk memeriksa fungsi utama aplikasi. **Skenario di bawah belum dinyatakan telah dijalankan atau lulus.** Jalankan pada lingkungan lokal setelah database `sql/schema.sql` diimpor.

## Prasyarat

- PHP 8.1+ dan MySQL/MariaDB berjalan.
- Database `sistem_pakar_rem` berhasil dibuat dari `sql/schema.sql`.
- Aplikasi dapat dibuka melalui web server lokal.

## Skenario konsultasi

| ID | Kondisi / langkah | Hasil yang diharapkan |
|---|---|---|
| TC-01 | Kirim formulir tanpa memilih gejala | Aplikasi menolak proses dan meminta pengguna memilih minimal satu gejala. |
| TC-02 | Pilih G001 dan G002 pada data demo | Aturan AT001 cocok dan hasil K001 ditampilkan. |
| TC-03 | Pilih hanya G001 pada data demo | AT001 tidak cocok karena G002 belum dipilih; aplikasi menyatakan kerusakan tidak teridentifikasi. |
| TC-04 | Pilih G001, G002, dan G003 pada data demo | AT001 tetap cocok karena seluruh prasyaratnya terpenuhi. |
| TC-05 | Kirim ID gejala yang tidak aktif atau tidak valid | Aplikasi menolak pilihan dan meminta halaman dimuat ulang. |
| TC-06 | Kirim formulir dengan token CSRF yang tidak valid | Aplikasi menolak permintaan. |

## Skenario pengelolaan data

| ID | Kondisi / langkah | Hasil yang diharapkan |
|---|---|---|
| TC-07 | Cari gejala menggunakan kode atau nama | Daftar gejala terfilter sesuai kata kunci. |
| TC-08 | Tambahkan gejala dengan kode unik | Data gejala tersimpan dan dapat ditampilkan. |
| TC-09 | Tambahkan gejala dengan kode yang sudah digunakan | Database menolak duplikasi kode; aplikasi sebaiknya menampilkan pesan yang mudah dipahami. |
| TC-10 | Nonaktifkan gejala | Gejala tidak lagi muncul pada pilihan konsultasi aktif. |
| TC-11 | Tambahkan aturan dengan beberapa gejala prasyarat | Aturan dan detail gejalanya tersimpan sebagai satu kesatuan. |
| TC-12 | Nonaktifkan aturan | Aturan tidak lagi dipakai dalam proses diagnosis. |

## Catatan pencatatan hasil

Saat menjalankan pengujian, catat:
- Tanggal dan lingkungan pengujian (versi PHP, MySQL/MariaDB, browser).
- ID skenario yang dijalankan.
- Input yang digunakan.
- Hasil aktual dan hasil yang diharapkan.
- Status aktual: Lulus / Gagal / Perlu pemeriksaan.
- Bukti berupa screenshot atau pesan error bila ada.

Jangan mengubah status skenario menjadi lulus sebelum pengujian benar-benar dilakukan.
