<?php
// ==========================================================
// HALAMAN PETA KARHUTLA
// File: peta.php
// Menampilkan sebaran titik panas (hotspot) di peta Leaflet.js
// ==========================================================

include 'koneksi.php';

// Ambil data hotspot dari database
$query = mysqli_query($koneksi, "SELECT * FROM hotspot ORDER BY tanggal DESC, id DESC");

$hotspots = [];
if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $hotspots[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Karhutla - RIMBA</title>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Pemberitahuan Data Demonstrasi -->
    <div class="demo-banner">
        
    </div>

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
                        <a class="nav-link-rimba active" href="peta.php">Peta Karhutla</a>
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

    <main class="py-4">
        <div class="container">
            <!-- Header Halaman -->
            <div class="mb-4">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-2 rounded-pill" style="background-color: var(--forest-light); color: var(--forest-primary); font-size: 0.8rem; font-weight: 700;">
                    Monitoring Spasial
                </div>
                <h2 style="font-weight: 800; color: var(--forest-dark); margin-bottom: 0.35rem;">Peta Sebaran Titik Panas (Hotspot)</h2>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">
                    Pantau sebaran titik panas di wilayah Indonesia. Klik pada marker lingkaran untuk melihat detail lokasi dan tingkat bahaya.
                </p>
            </div>

            <!-- Petunjuk Warna / Legend -->
            <div class="map-legend mb-3">
                <div class="row align-items-center g-2">
                    <div class="col-12 col-md-auto fw-bold text-dark" style="font-size: 0.88rem;">
                        Tingkat Bahaya Marker:
                    </div>
                    <div class="col-auto">
                        <div class="legend-item">
                            <span class="legend-color-dot" style="background-color: #2d6a4f;"></span>
                            <span>Hijau = Rendah</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="legend-item">
                            <span class="legend-color-dot" style="background-color: #d97706;"></span>
                            <span>Kuning = Sedang</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="legend-item">
                            <span class="legend-color-dot" style="background-color: #ea580c;"></span>
                            <span>Orange = Tinggi</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="legend-item">
                            <span class="legend-color-dot" style="background-color: #dc2626;"></span>
                            <span>Merah = Sangat Tinggi</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kontainer Peta Leaflet -->
            <div class="map-container mb-4">
                <div id="map"></div>
            </div>

            <!-- Daftar Tabel Hotspot Sederhana -->
            <div class="card p-4 border rounded-3 bg-white shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-1" style="color: var(--forest-dark);">Daftar Titik Panas Terdaftar</h5>
                        <p class="text-muted mb-0" style="font-size: 0.85rem;">Total <?= count($hotspots) ?> titik panas tercatat di sistem.</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Lokasi</th>
                                <th>Provinsi</th>
                                <th>Koordinat (Lat, Lng)</th>
                                <th>Tanggal</th>
                                <th style="width: 140px;">Tingkat Bahaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($hotspots)): ?>
                                <?php $no = 1; foreach ($hotspots as $item): ?>
                                    <?php
                                    $tingkat = strtolower($item['tingkat_bahaya']);
                                    $badge_class = 'badge-rendah';
                                    if (strpos($tingkat, 'sangat tinggi') !== false) {
                                        $badge_class = 'badge-sangat-tinggi';
                                    } elseif (strpos($tingkat, 'tinggi') !== false) {
                                        $badge_class = 'badge-tinggi';
                                    } elseif (strpos($tingkat, 'sedang') !== false) {
                                        $badge_class = 'badge-sedang';
                                    }
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td class="fw-bold" style="color: var(--forest-dark);"><?= htmlspecialchars($item['lokasi']) ?></td>
                                        <td><?= htmlspecialchars($item['provinsi']) ?></td>
                                        <td class="font-monospace text-muted" style="font-size: 0.82rem;">
                                            <?= htmlspecialchars($item['latitude']) ?>, <?= htmlspecialchars($item['longitude']) ?>
                                        </td>
                                        <td><?= htmlspecialchars($item['tanggal']) ?></td>
                                        <td>
                                            <span class="badge-bahaya <?= $badge_class ?>">
                                                <?= htmlspecialchars($item['tingkat_bahaya']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Tidak ada data titik panas ditemukan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
            
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
    <!-- Oper data hotspot dari PHP ke JavaScript -->
    <script>
        window.hotspotData = <?= json_encode($hotspots) ?>;
    </script>
    <script src="script.js"></script>
</body>
</html>
