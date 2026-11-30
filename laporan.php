<?php
// ==========================================================
// HALAMAN LAPORAN MASYARAKAT & CEK STATUS
// File: laporan.php
// Formulir pelaporan kejadian karhutla dan pencarian status laporan
// ==========================================================

include 'koneksi.php';

// Tangkap status pengiriman formulir
$pesan_status = isset($_GET['pesan']) ? $_GET['pesan'] : '';
$laporan_id_baru = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Tangkap pencarian status laporan
$cari_id = isset($_GET['cek_id']) ? intval($_GET['cek_id']) : 0;
$hasil_cari = null;
$status_pencarian = false;

if ($cari_id > 0) {
    $status_pencarian = true;
    $query_cek = mysqli_query($koneksi, "SELECT * FROM laporan WHERE id = $cari_id LIMIT 1");
    if ($query_cek && mysqli_num_rows($query_cek) > 0) {
        $hasil_cari = mysqli_fetch_assoc($query_cek);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporkan Karhutla - RIMBA</title>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg navbar-rimba sticky-top">
        <div class="container">
            <a class="navbar-brand-rimba" href="index.php">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#2d6a4f" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L7 9h4l-4 7h5l-3 6 8-10h-4l5-6h-5z"/>
                </svg>
                <span>RIMBA</span>
                <span class="brand-badge">Karhutla Info</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav gap-1 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link-rimba" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-rimba" href="peta.php">Peta Karhutla</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-rimba" href="edukasi.php">Edukasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-rimba active" href="laporan.php">Laporkan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    
                    <!-- Header Judul -->
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-2 rounded-pill" style="background-color: var(--forest-light); color: var(--forest-primary); font-size: 0.85rem; font-weight: 700;">
                            Layanan Warga
                        </div>
                        <h2 style="font-weight: 800; color: var(--forest-dark); margin-bottom: 0.5rem;">Laporkan Kejadian Karhutla</h2>
                        <p class="text-muted mx-auto" style="max-width: 580px; font-size: 0.95rem;">
                            Bantu lindungi hutan dan lingkungan kita. Sampaikan informasi awal mengenai titik api atau kepulan asap yang Anda temui.
                        </p>
                    </div>

                    <!-- Notifikasi Hasil Pengiriman -->
                    <div id="hasil-laporan">
                        <?php if ($pesan_status === 'sukses' && $laporan_id_baru > 0): ?>
                            <div class="alert alert-success d-flex align-items-start gap-3 p-3 mb-4 rounded-3 shadow-sm border-0" style="background-color: #d1fae5; color: #065f46;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0 mt-1">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                                <div>
                                    <div class="fw-bold" style="font-size: 1.05rem;">Laporan berhasil dikirim.</div>
                                    <div>Nomor ID Laporan Anda adalah: <strong class="badge bg-success px-2 py-1" style="font-size: 0.9rem;">#<?= $laporan_id_baru ?></strong></div>
                                    <div class="mt-1" style="font-size: 0.88rem;">
                                        Simpan nomor ID ini untuk memantau perkembangan penanganan pada formulir <strong>Cek Status Laporan</strong> di bawah halaman ini.
                                    </div>
                                </div>
                            </div>
                        <?php elseif ($pesan_status === 'kosong'): ?>
                            <div class="alert alert-warning p-3 mb-4 rounded-3 border-0" style="background-color: #fef3c7; color: #92400e;">
                                <strong>Peringatan:</strong> Mohon lengkapi semua kolom formulir sebelum mengirim laporan.
                            </div>
                        <?php elseif ($pesan_status === 'gagal'): ?>
                            <div class="alert alert-danger p-3 mb-4 rounded-3 border-0" style="background-color: #fee2e2; color: #991b1b;">
                                <strong>Terjadi Kesalahan:</strong> Gagal menyimpan laporan ke database. Silakan coba kembali.
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Formulir Pelaporan -->
                    <div class="form-card mb-5" id="form-laporan">
                        <h4 class="fw-bold mb-3" style="color: var(--forest-dark); border-bottom: 1px solid var(--border-light); padding-bottom: 0.75rem;">
                            Formulir Laporan
                        </h4>
                        
                        <form action="proses_laporan.php" method="POST">
                            <!-- Nama Pelapor -->
                            <div class="mb-3">
                                <label for="nama" class="form-label form-label-rimba">Nama Pelapor <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-rimba" id="nama" name="nama" placeholder="Contoh: Budi Santoso" required>
                            </div>

                            <!-- Lokasi Kejadian -->
                            <div class="mb-3">
                                <label for="lokasi" class="form-label form-label-rimba">Lokasi Kejadian <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-rimba" id="lokasi" name="lokasi" placeholder="Contoh: Jl. Lintas Timur KM 14, Pangkalan Kerinci, Riau" required>
                                <small class="text-muted">Sebutkan nama jalan, desa, kecamatan, atau patokan lokasi terdekat.</small>
                            </div>

                            <!-- Tanggal Kejadian -->
                            <div class="mb-3">
                                <label for="inputTanggal" class="form-label form-label-rimba">Tanggal Kejadian <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-rimba" id="inputTanggal" name="tanggal" required>
                            </div>

                            <!-- Deskripsi Kejadian -->
                            <div class="mb-4">
                                <label for="deskripsi" class="form-label form-label-rimba">Deskripsi Kejadian <span class="text-danger">*</span></label>
                                <textarea class="form-control form-control-rimba" id="deskripsi" name="deskripsi" rows="4" placeholder="Jelaskan kondisi kebakaran, kepulan asap, luas perkiraan lahan yang terbakar, atau kondisi sekitar..." required></textarea>
                            </div>

                            <!-- Tombol Kirim -->
                            <div class="d-grid">
                                <button type="submit" class="btn-rimba-primary justify-content-center py-2" style="font-size: 1rem;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="22" y1="2" x2="11" y2="13"></line>
                                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                    </svg>
                                    Kirim Laporan
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Section Cek Status Laporan -->
                    <div class="form-card" id="cek-status" style="background-color: var(--forest-subtle);">
                        <div class="text-center mb-3">
                            <h4 class="fw-bold mb-1" style="color: var(--forest-dark);">Cek Status Laporan</h4>
                            <p class="text-muted" style="font-size: 0.9rem;">
                                Masukkan nomor ID laporan yang Anda peroleh saat mengirim laporan untuk melihat progres penanganannya.
                            </p>
                        </div>

                        <!-- Form Pencarian ID -->
                        <form action="laporan.php#cek-status" method="GET" class="mb-4">
                            <div class="input-group">
                                <input type="number" name="cek_id" class="form-control form-control-rimba" placeholder="Masukkan ID Laporan (contoh: 1)" value="<?= $cari_id > 0 ? $cari_id : '' ?>" required min="1">
                                <button class="btn-rimba-primary" type="submit">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                    Cek Status
                                </button>
                            </div>
                        </form>

                        <!-- Hasil Pencarian Status -->
                        <?php if ($status_pencarian): ?>
                            <?php if ($hasil_cari): ?>
                                <?php
                                $status_text = $hasil_cari['status'];
                                $status_class = 'status-menunggu';
                                if (strtolower($status_text) === 'diproses') {
                                    $status_class = 'status-diproses';
                                } elseif (strtolower($status_text) === 'selesai') {
                                    $status_class = 'status-selesai';
                                }
                                ?>
                                <div class="card p-3 border rounded-3 bg-white shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                        <div class="fw-bold text-dark" style="font-size: 1.15rem;">
                                            Laporan #<?= htmlspecialchars($hasil_cari['id']) ?>
                                        </div>
                                        <div>
                                            Status: <span class="badge-status <?= $status_class ?>"><?= htmlspecialchars($status_text) ?></span>
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-2" style="font-size: 0.9rem;">
                                        <div class="col-sm-4 text-muted">Pelapor:</div>
                                        <div class="col-sm-8 fw-semibold text-dark"><?= htmlspecialchars($hasil_cari['nama']) ?></div>

                                        <div class="col-sm-4 text-muted">Lokasi:</div>
                                        <div class="col-sm-8 fw-semibold text-dark"><?= htmlspecialchars($hasil_cari['lokasi']) ?></div>

                                        <div class="col-sm-4 text-muted">Tanggal Lapor:</div>
                                        <div class="col-sm-8 text-dark"><?= htmlspecialchars($hasil_cari['tanggal']) ?></div>

                                        <div class="col-sm-4 text-muted">Deskripsi:</div>
                                        <div class="col-sm-8 text-dark"><?= nl2br(htmlspecialchars($hasil_cari['deskripsi'])) ?></div>
                                    </div>
                                    <div class="mt-2 pt-2 border-top text-muted" style="font-size: 0.8rem;">
                                        Status penanganan: 
                                        <?php if (strtolower($status_text) === 'menunggu'): ?>
                                            Laporan telah diterima dalam antrean verifikasi satgas.
                                        <?php elseif (strtolower($status_text) === 'diproses'): ?>
                                            Petugas/satgas pemadam kebakaran sedang menuju lokasi atau menangani area.
                                        <?php elseif (strtolower($status_text) === 'selesai'): ?>
                                            Penanganan titik api di lokasi ini telah selesai dan aman terkendali.
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning text-center border-0 rounded-3 mb-0" style="background-color: #fef3c7; color: #92400e;">
                                    Laporan dengan nomor <strong>#<?= htmlspecialchars($cari_id) ?></strong> tidak ditemukan di database. Pastikan nomor laporan yang Anda masukkan sudah benar.
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <!-- Footer Sederhana -->
    <footer class="footer-rimba">
        <div class="container">
            <div class="row align-items-center justify-content-between gy-3">
                <div class="col-md-6 text-center text-md-start">
                    <div class="footer-brand mb-1">RIMBA</div>
                    <div class="footer-desc">
                        Informasi dan Monitoring Bahaya Karhutla
                    </div>
                </div>
                <div class="col-md-6 text-center text-md-end footer-nav">
                    <a href="index.php">Beranda</a> |
                    <a href="peta.php">Peta</a> |
                    <a href="edukasi.php">Edukasi</a> |
                    <a href="laporan.php">Laporkan</a>
                </div>
            </div>
            
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
