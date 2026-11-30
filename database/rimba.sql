-- ==========================================================
-- DATABASE: rimba_db
-- Website Informasi dan Monitoring Bahaya Karhutla (RIMBA)
-- Dibuat untuk demonstrasi prototype tugas kuliah.
-- CATATAN: Seluruh data hotspot, laporan, dan edukasi di bawah ini
-- merupakan DATA DEMONSTRASI / SIMULASI, bukan data riil terkini.
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `rimba_db`;
USE `rimba_db`;

-- ----------------------------------------------------------
-- 1. Tabel: hotspot
-- Menyimpan data titik panas terdeteksi di berbagai wilayah
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `hotspot`;
CREATE TABLE `hotspot` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `lokasi` VARCHAR(100) NOT NULL,
  `provinsi` VARCHAR(100) NOT NULL,
  `latitude` DECIMAL(10, 6) NOT NULL,
  `longitude` DECIMAL(10, 6) NOT NULL,
  `tanggal` DATE NOT NULL,
  `tingkat_bahaya` VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data simulasi hotspot
INSERT INTO `hotspot` (`id`, `lokasi`, `provinsi`, `latitude`, `longitude`, `tanggal`, `tingkat_bahaya`) VALUES
(1, 'Palangka Raya', 'Kalimantan Tengah', -2.207700, 113.916500, '2026-11-28', 'Tinggi'),
(2, 'Sampit, Kotawaringin Timur', 'Kalimantan Tengah', -2.079800, 112.946300, '2026-11-29', 'Sangat Tinggi'),
(3, 'Kuala Kapuas', 'Kalimantan Tengah', -1.556200, 114.385500, '2026-11-27', 'Sedang'),
(4, 'Ketapang', 'Kalimantan Barat', -1.849400, 109.971400, '2026-11-29', 'Tinggi'),
(5, 'Kubu Raya', 'Kalimantan Barat', -0.233300, 109.333300, '2026-11-30', 'Sedang'),
(6, 'Pangkalan Kerinci, Pelalawan', 'Riau', 0.334400, 101.884500, '2026-11-29', 'Sangat Tinggi'),
(7, 'Bengkalis', 'Riau', 1.464700, 102.138400, '2026-11-27', 'Tinggi'),
(8, 'Dumai Barat', 'Riau', 1.666700, 101.450000, '2026-11-25', 'Rendah'),
(9, 'Kayu Agung, Ogan Komering Ilir', 'Sumatera Selatan', -3.383300, 105.166700, '2026-11-28', 'Sangat Tinggi'),
(10, 'Sekayu, Musi Banyuasin', 'Sumatera Selatan', -2.890600, 103.811800, '2026-11-26', 'Tinggi'),
(11, 'Muaro Jambi', 'Jambi', -1.591200, 103.613100, '2026-11-28', 'Sedang'),
(12, 'Tanjung Jabung Timur', 'Jambi', -1.135000, 103.616700, '2026-11-30', 'Rendah');

-- ----------------------------------------------------------
-- 2. Tabel: laporan
-- Menyimpan laporan masyarakat mengenai indikasi kebakaran
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `laporan`;
CREATE TABLE `laporan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `lokasi` VARCHAR(150) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `tanggal` DATE NOT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data simulasi laporan masyarakat
INSERT INTO `laporan` (`id`, `nama`, `lokasi`, `deskripsi`, `tanggal`, `status`) VALUES
(1, 'Budi Santoso', 'Kecamatan Bukit Batu, Palangka Raya', 'Terlihat kepulan asap tebal di area lahan gambut dekat pemukiman warga sejak pagi hari.', '2026-11-28', 'Diproses'),
(2, 'Siti Rahma', 'Desa Teluk Bakung, Kubu Raya', 'Ada bekas pembakaran semak liar yang mulai merembet ke arah sempadan kebun sawit warga.', '2026-11-29', 'Menunggu'),
(3, 'Hendra Wijaya', 'Kecamatan Pangkalan Kerinci, Pelalawan', 'Api di semak belukar pinggir jalan lintas sudah berhasil dipadamkan oleh tim relawan setempat.', '2026-11-27', 'Selesai'),
(4, 'Ahmad Fauzi', 'Sungai Gelam, Muaro Jambi', 'Titik api kecil terlihat di areal semak belukar kering di belakang perumahan.', '2026-11-30', 'Menunggu'),
(5, 'Dewi Lestari', 'Pedamaran, Ogan Komering Ilir', 'Kabut asap tebal mulai masuk ke permukiman, diduga berasal dari lahan rawa sebelah timur.', '2026-11-30', 'Diproses');

-- ----------------------------------------------------------
-- 3. Tabel: edukasi
-- Menyimpan informasi dan artikel edukasi seputar Karhutla
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `edukasi`;
CREATE TABLE `edukasi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(200) NOT NULL,
  `kategori` VARCHAR(50) NOT NULL,
  `isi` TEXT NOT NULL,
  `tanggal` DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data simulasi artikel edukasi
INSERT INTO `edukasi` (`id`, `judul`, `kategori`, `isi`, `tanggal`) VALUES
(1, 'Apa Itu Karhutla?', 'Dasar Pengetahuan', 'Kebakaran Hutan dan Lahan (Karhutla) adalah peristiwa terbakarnya hutan atau lahan, baik yang terjadi secara alami akibat cuaca kering berkepanjangan maupun akibat kelalaian atau kesengajaan manusia. Di Indonesia, Karhutla paling rentan terjadi pada musim kemarau, khususnya di wilayah lahan gambut yang memiliki lapisan bahan organik tebal sehingga api dapat merambat di bawah permukaan tanah tanpa terlihat jelas dari atas.', '2026-11-20'),
(2, 'Penyebab Utama Karhutla di Indonesia', 'Faktor Risiko', 'Sebagian besar kasus karhutla di Indonesia dipicu oleh aktivitas manusia, terutama metode pembukaan lahan dengan cara membakar (slash and burn) karena dinilai paling murah dan cepat. Selain itu, faktor cuaca ekstrem seperti anomali iklim El Niño, kelembapan udara yang sangat rendah, dan tiupan angin kencang membuat api kecil cepat membesar menjadi kobaran api tak terkendali.', '2026-11-22'),
(3, 'Dampak Karhutla terhadap Kesehatan dan Lingkungan', 'Dampak Lingkungan', 'Asap hasil kebakaran karhutla mengandung partikulat halus PM2.5, karbon monoksida, dan gas beracun lain yang dapat menyebabkan gangguan pernapasan akut (ISPA), asma kronis, iritasi mata, dan alergi kulit. Dalam skala luas, karhutla memusnahkan habitat satwa endemik, merusak ekosistem hutan hujan tropis, serta melepaskan jutaan ton karbon ke atmosfer yang mempercepat laju perubahan iklim global.', '2026-11-25'),
(4, 'Cara Mencegah Karhutla Bersama Masyarakat', 'Pencegahan', 'Mencegah kebakaran hutan dan lahan membutuhkan peran aktif seluruh elemen masyarakat. Langkah nyata yang dapat dilakukan meliputi: 1) Tidak membuka lahan pertanian atau perkebunan dengan cara membakar; 2) Tidak membuang puntung rokok yang masih menyala di semak-semak kering; 3) Menjaga tata kelola air dan kelembapan di wilayah lahan gambut; 4) Berpartisipasi dalam kelompok Masyarakat Peduli Api (MPA); dan 5) Segera melaporkan titik asap awal melalui sistem informasi seperti RIMBA atau posko terdekat.', '2026-11-28');
