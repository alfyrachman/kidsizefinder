# Kid SizeFinder

Aplikasi web untuk membantu orang tua menemukan **ukuran pakaian dan jeans anak usia 1–10 tahun**, dibangun dengan **PHP** dan **MySQL**. Ukuran dihitung dari tinggi badan sebagai faktor utama, lalu disesuaikan dengan rasio berat badan dan lingkar pinggang, sehingga hasilnya mengikuti postur anak — bukan hanya umurnya.

## Fitur

- Input data anak: nama, jenis kelamin, usia, tinggi, berat, dan lingkar pinggang, dengan validasi di sisi klien dan server.
- Perhitungan ukuran bertahap:
  - Ukuran dasar dari tinggi badan.
  - Koreksi postur dari rasio berat/tinggi (kurus → turun, berisi → naik).
  - Koreksi akhir dari lingkar pinggang.
- Hasil berupa label ukuran yang ramah dibaca, misalnya "Size 6 (6–7 tahun)", beserta jenis fit dan catatan.
- Pilihan brand dan model jeans (mis. Uniqlo Kids, H&M Kids, Carter's; model jogger, denim, chino).
- Riwayat hasil perhitungan tersimpan di database dan ditampilkan kembali.
- API JSON sederhana untuk menyimpan (`api/save.php`) dan mengambil riwayat (`api/history.php`, 50 data terbaru).

## Teknologi

- PHP (native, tanpa framework)
- MySQL / MariaDB dengan PDO (prepared statement)
- HTML + CSS (font Baloo 2)
- JavaScript

## Cara Menjalankan

### Prasyarat

- PHP 8.x
- MySQL/MariaDB (paket XAMPP sudah mencakup keduanya)
- Web server Apache (via XAMPP)

### Langkah

1. **Siapkan database**

   Buat database, lalu buat tabel riwayat:

   ```sql
   CREATE DATABASE IF NOT EXISTS kidsizefinder;
   USE kidsizefinder;

   CREATE TABLE size_history (
     id INT AUTO_INCREMENT PRIMARY KEY,
     brand VARCHAR(100),
     model VARCHAR(100),
     gender ENUM('male','female'),
     height INT,
     weight INT,
     waist INT,
     size VARCHAR(20),
     description TEXT,
     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```

2. **Sesuaikan koneksi database**

   Edit kredensial pada `api/db.php` agar sesuai dengan database lokal.

3. **Jalankan aplikasi**

   Salin folder proyek ke `htdocs` (XAMPP), nyalakan Apache dan MySQL, lalu buka:

   ```text
   http://localhost/kidsizefinder/
   ```

## Struktur Singkat

```text
index.php           Halaman utama / landing
input-body.php      Form input ukuran tubuh anak
select-jeans.php    Pilihan brand dan model jeans
result.php          Perhitungan ukuran dan tampilan hasil + riwayat
api/
  db.php            Koneksi database (PDO)
  save.php          API simpan hasil perhitungan (JSON)
  history.php       API ambil riwayat (JSON)
assets/             Ilustrasi halaman
```

## Lisensi

Proyek ini dibuat untuk keperluan pembelajaran.
