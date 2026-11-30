<?php
// ==========================================================
// HALAMAN BERANDA
// File: index.php
// Menampilkan overview, statistik karhutla, dan navigasi utama
// ==========================================================

include 'koneksi.php';

// Ambil total titik hotspot
$query_hotspot = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM hotspot");
$data_hotspot  = mysqli_fetch_assoc($query_hotspot);
$total_hotspot = $data_hotspot['total'] ?? 0;

// Ambil total laporan masuk
$query_laporan = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM laporan");
$data_laporan  = mysqli_fetch_assoc($query_laporan);
$total_laporan = $data_laporan['total'] ?? 0;

// Ambil total wilayah/provinsi terdampak
$query_wilayah = mysqli_query($koneksi, "SELECT COUNT(DISTINCT provinsi) AS total FROM hotspot");
$data_wilayah  = mysqli_fetch_assoc($query_wilayah);
$total_wilayah = $data_wilayah['total'] ?? 0;

// Ambil 4 hotspot terbaru untuk ringkasan cepat
$query_terbaru = mysqli_query($koneksi, "SELECT * FROM hotspot ORDER BY tanggal DESC, id DESC LIMIT 4");

// Ambil 3 artikel edukasi untuk preview
$query_edukasi_preview = mysqli_query($koneksi, "SELECT * FROM edukasi ORDER BY id ASC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RIMBA - Informasi dan Monitoring Bahaya Karhutla</title>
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
                        <a class="nav-link-rimba active" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-rimba" href="peta.php">Peta Karhutla</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-rimba" href="edukasi.php">Edukasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-rimba" href="laporan.php">Laporkan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-3 rounded-pill" style="background-color: var(--forest-light); color: var(--forest-primary); font-size: 0.85rem; font-weight: 700;">
                            <span>●</span> Sistem Informasi Karhutla Terpadu
                        </div>
                        <h1 class="hero-title">Pantau Karhutla, Lindungi Hutan Kita</h1>
                        <p class="hero-subtitle">
                            RIMBA membantu masyarakat mendapatkan informasi mengenai titik panas, risiko karhutla, dan cara mencegah kebakaran hutan dan lahan.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="peta.php" class="btn-rimba-primary">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon>
                                    <line x1="8" y1="2" x2="8" y2="18"></line>
                                    <line x1="16" y1="6" x2="16" y2="22"></line>
                                </svg>
                                Lihat Peta
                            </a>
                            <a href="laporan.php" class="btn-rimba-outline">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="12" y1="18" x2="12" y2="12"></line>
                                    <line x1="9" y1="15" x2="15" y2="15"></line>
                                </svg>
                                Laporkan Kebakaran
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5 text-center">
                        <div class="hero-image-card">
                            <!-- Ilustrasi Hutan & Alam Indonesia Elegan SVG -->
                            <svg viewBox="0 0 450 300" class="img-fluid" style="max-height: 280px; width: 100%;" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="skyGrad" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#e8f5e9" />
                                        <stop offset="100%" stop-color="#ffffff" />
                                    </linearGradient>
                                    <linearGradient id="mountainGrad" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#b7e4c7" />
                                        <stop offset="100%" stop-color="#74c69d" />
                                    </linearGradient>
                                </defs>
                                <rect width="450" height="300" rx="10" fill="url(#skyGrad)"/>
                                <!-- Awan -->
                                <path d="M80 80 Q100 60 120 80 Q140 60 160 80 Q170 95 155 105 Q70 105 80 80 Z" fill="#ffffff" opacity="0.8"/>
                                <path d="M290 60 Q305 45 325 60 Q345 45 365 60 Q375 75 360 85 Q280 85 290 60 Z" fill="#ffffff" opacity="0.7"/>
                                <!-- Pegunungan Belakang -->
                                <polygon points="50,220 180,110 290,220" fill="url(#mountainGrad)" opacity="0.85"/>
                                <polygon points="190,220 310,130 420,220" fill="url(#mountainGrad)" opacity="0.7"/>
                                <!-- Bukit Hijau Depan -->
                                <path d="M0,230 Q120,180 240,220 T450,200 L450,300 L0,300 Z" fill="#40916c"/>
                                <path d="M0,250 Q150,210 300,245 T450,230 L450,300 L0,300 Z" fill="#2d6a4f"/>
                                <path d="M0,270 Q160,250 320,265 T450,255 L450,300 L0,300 Z" fill="#1b4332"/>
                                <!-- Pepohonan Hutan -->
                                <g fill="#1b4332">
                                    <polygon points="60,210 50,240 70,240"/>
                                    <polygon points="60,195 53,220 67,220"/>
                                    <rect x="58" y="240" width="4" height="15" fill="#402010"/>
                                    
                                    <polygon points="95,200 85,230 105,230"/>
                                    <polygon points="95,185 88,210 102,210"/>
                                    <rect x="93" y="230" width="4" height="15" fill="#402010"/>

                                    <polygon points="340,205 330,235 350,235"/>
                                    <polygon points="340,190 333,215 347,215"/>
                                    <rect x="338" y="235" width="4" height="15" fill="#402010"/>

                                    <polygon points="380,215 372,240 388,240"/>
                                    <rect x="378" y="240" width="4" height="15" fill="#402010"/>
                                </g>
                                <!-- Simbol Menara Pantau Rimba -->
                                <g stroke="#1b4332" stroke-width="2" fill="none">
                                    <line x1="215" y1="230" x2="225" y2="160"/>
                                    <line x1="235" y1="230" x2="225" y2="160"/>
                                    <line x1="218" y1="195" x2="232" y2="195"/>
                                    <rect x="220" y="150" width="10" height="10" fill="#2d6a4f"/>
                                    <line x1="225" y1="150" x2="225" y2="140"/>
                                </g>
                            </svg>
                            <div class="mt-2 text-center" style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">
                                Kawasan Konservasi Hutan Tropis Indonesia
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 3 Statistik Sederhana -->
        <section class="py-5">
            <div class="container">
                <div class="row g-4">
                    <!-- Stat 1: Titik Hotspot -->
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon stat-icon-red">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="stat-number"><?= htmlspecialchars($total_hotspot) ?></div>
                                <div class="stat-label">Titik Hotspot</div>
                                <small class="text-muted" style="font-size: 0.78rem;">Terdeteksi di database</small>
                            </div>
                        </div>
                    </div>

                    <!-- Stat 2: Laporan Masuk -->
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon stat-icon-orange">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                            </div>
                            <div>
                                <div class="stat-number"><?= htmlspecialchars($total_laporan) ?></div>
                                <div class="stat-label">Laporan Masuk</div>
                                <small class="text-muted" style="font-size: 0.78rem;">Dari partisipasi masyarakat</small>
                            </div>
                        </div>
                    </div>

                    <!-- Stat 3: Wilayah Terdampak -->
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon stat-icon-green">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon>
                                    <line x1="8" y1="2" x2="8" y2="18"></line>
                                    <line x1="16" y1="6" x2="16" y2="22"></line>
                                </svg>
                            </div>
                            <div>
                                <div class="stat-number"><?= htmlspecialchars($total_wilayah) ?></div>
                                <div class="stat-label">Wilayah Terdampak</div>
                                <small class="text-muted" style="font-size: 0.78rem;">Provinsi terpantau</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Titik Panas Terkini (Ringkasan Cepat) -->
        <section class="py-4" style="background-color: #ffffff; border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light);">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h3 style="font-weight: 800; color: var(--forest-dark); margin-bottom: 0.25rem;">Titik Panas Terkini</h3>
                        <p class="text-muted mb-0" style="font-size: 0.9rem;">Informasi lokasi sebaran hotspot terkini di Indonesia</p>
                    </div>
                    <a href="peta.php" class="btn-rimba-outline" style="padding: 0.45rem 1rem; font-size: 0.88rem;">
                        Buka Peta Lengkap &rarr;
                    </a>
                </div>

                <div class="row g-3">
                    <?php if (mysqli_num_rows($query_terbaru) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($query_terbaru)): ?>
                            <?php
                            $tingkat = strtolower($row['tingkat_bahaya']);
                            $badge_class = 'badge-rendah';
                            if (strpos($tingkat, 'sangat tinggi') !== false) {
                                $badge_class = 'badge-sangat-tinggi';
                            } elseif (strpos($tingkat, 'tinggi') !== false) {
                                $badge_class = 'badge-tinggi';
                            } elseif (strpos($tingkat, 'sedang') !== false) {
                                $badge_class = 'badge-sedang';
                            }
                            ?>
                            <div class="col-md-6 col-lg-3">
                                <div class="p-3 border rounded-3 bg-white h-100 shadow-sm">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge-bahaya <?= $badge_class ?>"><?= htmlspecialchars($row['tingkat_bahaya']) ?></span>
                                        <small class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($row['tanggal']) ?></small>
                                    </div>
                                    <h6 class="fw-bold mb-1" style="color: var(--forest-dark);"><?= htmlspecialchars($row['lokasi']) ?></h6>
                                    <div class="text-muted" style="font-size: 0.82rem;"><?= htmlspecialchars($row['provinsi']) ?></div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12 text-center text-muted py-3">
                            Belum ada data titik panas yang tersimpan di database.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Section Edukasi Singkat -->
        <section class="py-5">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h3 style="font-weight: 800; color: var(--forest-dark); margin-bottom: 0.25rem;">Edukasi & Pencegahan</h3>
                        <p class="text-muted mb-0" style="font-size: 0.9rem;">Pahami bahaya karhutla dan cara mencegahnya demi keselamatan bersama</p>
                    </div>
                    <a href="edukasi.php" class="btn-rimba-outline" style="padding: 0.45rem 1rem; font-size: 0.88rem;">
                        Semua Artikel &rarr;
                    </a>
                </div>

                <div class="row g-4">
                    <?php while ($edukasi = mysqli_fetch_assoc($query_edukasi_preview)): ?>
                        <div class="col-md-4">
                            <div class="card-rimba">
                                <div class="card-rimba-body">
                                    <span class="card-category-tag"><?= htmlspecialchars($edukasi['kategori']) ?></span>
                                    <h5 class="card-rimba-title"><?= htmlspecialchars($edukasi['judul']) ?></h5>
                                    <p class="card-rimba-text">
                                        <?= htmlspecialchars(substr($edukasi['isi'], 0, 130)) ?>...
                                    </p>
                                    <div>
                                        <a href="edukasi.php" class="btn-rimba-outline w-100 justify-content-center" style="padding: 0.45rem 0.8rem; font-size: 0.85rem;">
                                            Baca Selengkapnya
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>

        <!-- Call to Action Sederhana -->
        <section class="py-5" style="background-color: var(--forest-light); border-top: 1px solid var(--border-light);">
            <div class="container text-center">
                <div class="mx-auto" style="max-width: 600px;">
                    <h3 style="font-weight: 800; color: var(--forest-dark); margin-bottom: 0.75rem;">Melihat Titik Api atau Asap Liar?</h3>
                    <p class="text-muted mb-4" style="font-size: 0.95rem;">
                        Jangan biarkan meluas. Bantu tim pemadam dan relawan dengan melaporkan titik kebakaran di sekitar lingkungan Anda.
                    </p>
                    <a href="laporan.php" class="btn-rimba-primary px-4 py-2">
                        Laporkan Kejadian Sekarang
                    </a>
                </div>
            </div>
        </section>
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
