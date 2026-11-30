# RIMBA - Informasi dan Monitoring Bahaya Karhutla

Website sederhana untuk informasi dan pemantauan titik panas (hotspot) Kebakaran Hutan dan Lahan (Karhutla) di Indonesia. Dibuat sebagai **prototype tugas kuliah** dengan arsitektur PHP Native, MySQL, HTML, CSS, dan JavaScript sederhana.

---

## 📁 Struktur File Proyek

```text
rimba/
│
├── index.php             # Halaman beranda (hero section, 3 statistik, preview)
├── peta.php              # Peta interaktif Leaflet.js dengan marker tingkat bahaya
├── edukasi.php           # Pusat informasi & edukasi pencegahan karhutla (modal baca)
├── laporan.php           # Formulir pelaporan kebakaran & fitur cek status laporan
├── koneksi.php           # Koneksi sederhana PHP ke MySQL (rimba_db)
├── proses_laporan.php    # Handler pemrosesan form POST dan penyimpanan ke database
├── style.css             # Tema warna Forest Green, clean & minimalis
├── script.js             # Skrip peta Leaflet & interaktivitas halaman
├── README.md             # Panduan instalasi dan penggunaan
└── database/
    └── rimba.sql         # Skrip pembuatan database, 3 tabel, dan data simulasi
```

---

## 🗄️ Database: `rimba_db`

Database menggunakan 3 tabel utama:
1. **`hotspot`** : Menyimpan data titik panas (lokasi, provinsi, latitude, longitude, tanggal, tingkat_bahaya).
2. **`laporan`** : Menyimpan laporan kebakaran dari masyarakat (nama, lokasi, deskripsi, tanggal, status: *Menunggu*, *Diproses*, *Selesai*).
3. **`edukasi`** : Menyimpan artikel edukasi pencegahan karhutla (judul, kategori, isi, tanggal).

> **Catatan Akademik:** Seluruh data titik panas dan laporan merupakan **data simulasi/demonstrasi**, bukan data karhutla riil.

---

## 🚀 Panduan Menjalankan di XAMPP

### Langkah 1: Pindahkan Folder Proyek ke XAMPP
Salin folder `rimba` ini ke folder `htdocs` XAMPP Anda:
- Biasanya berlokasi di: `C:\xampp\htdocs\rimba` (atau `C:\XAMPP_2\htdocs\rimba`)

### Langkah 2: Nyalakan Service XAMPP
1. Buka aplikasi **XAMPP Control Panel**.
2. Klik tombol **Start** pada modul **Apache**.
3. Klik tombol **Start** pada modul **MySQL**.

### Langkah 3: Import Database `rimba_db`
1. Buka browser dan buka alamat: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Klik tab **Import** pada menu atas.
3. Klik tombol **Choose File / Browse**, lalu pilih file:
   `rimba/database/rimba.sql`
4. Gulir ke bawah dan klik tombol **Import / Go**.
5. Database `rimba_db` beserta ketiga tabel dan data demonstrasi akan otomatis terbuat.

### Langkah 4: Buka Website di Browser
Buka tab baru di browser Anda dan akses:
👉 **[http://localhost/rimba](http://localhost/rimba)**

---

## 🎨 Konsep Desain
- **Warna Utama:** Forest Green (`#1b4332`, `#2d6a4f`) melambangkan kelestarian hutan Indonesia.
- **Warna Latar:** Putih & Off-White (`#f8faf8`).
- **Indikator Bahaya:**
  - Hijau = Rendah
  - Kuning = Sedang
  - Orange = Tinggi
  - Merah = Sangat Tinggi
- **Komponen:** Menggunakan Bootstrap 5.3 CDN & Leaflet.js CDN tanpa ketergantungan framework backend yang rumit.
