# Dokumentasi Metode Forward Chaining

## Tujuan

Dokumen ini menjelaskan cara kerja penalaran pada aplikasi Sistem Pakar Diagnosis Kerusakan Sistem Rem Mobil.

Forward Chaining merupakan metode penalaran yang bergerak dari fakta awal menuju kesimpulan dengan memeriksa aturan-aturan yang tersedia.

## Representasi pengetahuan

Pengetahuan disimpan sebagai aturan IF–THEN. Secara konseptual:

```text
IF gejala_1 AND gejala_2 AND ... AND gejala_n
THEN kerusakan tertentu
```

Pada database:
- Tabel `gejala` menyimpan fakta/gejala.
- Tabel `aturan` menyimpan aturan dan relasinya ke data kerusakan.
- Tabel `detail_aturan` menyimpan gejala yang menjadi prasyarat setiap aturan.
- Tabel `kerusakan` menyimpan kesimpulan, deskripsi, dan rekomendasi.

## Alur proses pada aplikasi

1. Pengguna memilih gejala dari daftar gejala aktif.
2. Aplikasi menghapus pilihan duplikat dan memvalidasi bahwa seluruh ID gejala yang dipilih masih aktif.
3. Pilihan disimpan sebagai detail konsultasi.
4. Aplikasi membaca aturan yang berstatus aktif.
5. Untuk setiap aturan, aplikasi mengambil seluruh gejala prasyaratnya.
6. Aturan dinyatakan cocok apabila tidak ada gejala prasyarat yang hilang dari fakta pilihan pengguna.
7. Jika cocok, data kerusakan terkait diambil. Jika beberapa aturan mengarah ke kerusakan yang sama, hasil dikelompokkan agar kerusakan tersebut tidak diduplikasi.
8. Hasil diagnosis dan rekomendasi disimpan. Jika tidak ada aturan cocok, konsultasi ditandai sebagai tidak ditemukan.

## Contoh aturan dari data demo

Data contoh pada `sql/schema.sql` berisi aturan:

```text
AT001
IF G001 AND G002
THEN K001
```

Keterangan:
- G001: Pedal rem terasa lebih dalam.
- G002: Bunyi decit saat rem.
- K001: Kampas Rem Aus.

Contoh evaluasi:

| Fakta yang dipilih | Hasil pencocokan AT001 |
|---|---|
| G001 dan G002 | Terpenuhi |
| Hanya G001 | Tidak terpenuhi |
| G001, G002, dan G003 | Terpenuhi |

Aturan tetap cocok ketika pengguna memilih gejala tambahan, selama seluruh gejala prasyarat aturan tersedia.

**Catatan:** contoh ini hanya menjelaskan perilaku pencocokan pada data demo. Hubungan gejala dan kerusakan harus divalidasi oleh pakar otomotif sebelum dipakai untuk kebutuhan nyata.

## Pseudocode

```text
fakta = gejala yang dipilih pengguna
hasil = []

UNTUK setiap aturan aktif:
    kondisi = seluruh gejala prasyarat aturan

    JIKA semua kondisi terdapat dalam fakta:
        ambil data kerusakan dari aturan
        tambahkan ke hasil jika belum ada

JIKA hasil kosong:
    tampilkan "Kerusakan tidak teridentifikasi"
LAINNYA:
    simpan dan tampilkan hasil diagnosis
```

## Implementasi dalam source code

Bagian utama implementasi dapat ditelusuri pada:
- `controllers/KonsultasiController.php` — validasi pilihan, pengelolaan transaksi, dan proses Forward Chaining.
- `models/Aturan.php` — pengambilan aturan dan fungsi pencocokan kondisi dengan fakta.
- `models/DetailAturan.php` — pengambilan daftar gejala prasyarat aturan.
- `models/Kerusakan.php` — pengambilan data kerusakan aktif.

## Batasan metode pada prototipe

- Sistem hanya memeriksa kecocokan seluruh prasyarat aturan (AND).
- Sistem tidak menerapkan bobot, probabilitas, certainty factor, atau tingkat keyakinan.
- Jika basis aturan tidak lengkap, sistem dapat gagal menemukan kesimpulan meskipun kendaraan memiliki masalah.
- Hasil aplikasi bukan diagnosis mekanis final dan tidak menggantikan inspeksi kendaraan.
