<?php

include 'koneksi.php';

// Ambil artikel edukasi dari database
$query_edukasi = mysqli_query($koneksi, "SELECT * FROM edukasi ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edukasi Karhutla - RIMBA</title>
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
                        <a class="nav-link-rimba active" href="edukasi.php">Edukasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-rimba" href="laporan.php">Laporkan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-5">
        <div class="container">
            <!-- Header Halaman -->
            <div class="text-center mb-5">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-2 rounded-pill" style="background-color: var(--forest-light); color: var(--forest-primary); font-size: 0.85rem; font-weight: 700;">
                    Pusat Pengetahuan
                </div>
                <h2 style="font-weight: 800; color: var(--forest-dark); margin-bottom: 0.5rem;">Edukasi & Informasi Karhutla</h2>
                <p class="text-muted mx-auto" style="max-width: 620px; font-size: 1rem;">
                    Kumpulan panduan singkat mengenai penyebab, dampak, dan langkah nyata yang dapat kita lakukan bersama untuk mencegah kebakaran hutan dan lahan di Indonesia.
                </p>
            </div>

            <!-- Grid Card Edukasi -->
            <div class="row g-4">
                <?php if (mysqli_num_rows($query_edukasi) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($query_edukasi)): ?>
                        <?php
                        $modal_id = "modalArtikel" . $row['id'];
                        // Potongan deskripsi singkat
                        $ringkasan = strlen($row['isi']) > 120 ? substr($row['isi'], 0, 120) . '...' : $row['isi'];
                        ?>
                        <div class="col-md-6 col-lg-6">
                            <div class="card-rimba">
                                <div class="card-rimba-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="card-category-tag"><?= htmlspecialchars($row['kategori']) ?></span>
                                        <small class="text-muted" style="font-size: 0.8rem;"><?= htmlspecialchars($row['tanggal']) ?></small>
                                    </div>
                                    <h4 class="card-rimba-title"><?= htmlspecialchars($row['judul']) ?></h4>
                                    <p class="card-rimba-text">
                                        <?= htmlspecialchars($ringkasan) ?>
                                    </p>
                                    <div class="pt-2">
                                        <button type="button" class="btn-rimba-primary" data-bs-toggle="modal" data-bs-target="#<?= $modal_id ?>">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                            </svg>
                                            Baca
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Detail Artikel Sederhana -->
                        <div class="modal fade" id="<?= $modal_id ?>" tabindex="-1" aria-labelledby="<?= $modal_id ?>Label" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content" style="border-radius: 12px; border: 1px solid var(--border-light);">
                                    <div class="modal-header" style="border-bottom: 1px solid var(--border-light); background-color: var(--forest-subtle);">
                                        <div>
                                            <span class="card-category-tag mb-1"><?= htmlspecialchars($row['kategori']) ?></span>
                                            <h5 class="modal-title fw-bold" id="<?= $modal_id ?>Label" style="color: var(--forest-dark); font-size: 1.25rem;">
                                                <?= htmlspecialchars($row['judul']) ?>
                                            </h5>
                                            <small class="text-muted">Diterbitkan: <?= htmlspecialchars($row['tanggal']) ?></small>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4" style="font-size: 1rem; line-height: 1.8; color: #374151;">
                                        <p><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
                                    </div>
                                    <div class="modal-footer" style="border-top: 1px solid var(--border-light);">
                                        <button type="button" class="btn-rimba-outline" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5 text-muted">
                        Belum ada artikel edukasi yang tersedia saat ini.
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tips Singkat Cepat Tanggap -->
            <div class="mt-5 p-4 rounded-3" style="background-color: var(--forest-light); border: 1px solid #c7e6cf;">
                <div class="row align-items-center g-3">
                    <div class="col-md-8">
                        <h5 class="fw-bold mb-1" style="color: var(--forest-dark);">Punya Informasi Titik Kebakaran?</h5>
                        <p class="mb-0 text-muted" style="font-size: 0.92rem;">
                            Jangan ragu untuk berpartisipasi melaporkan kejadian karhutla di lingkungan Anda agar petugas dan satgas terkait dapat segera menindaklanjuti.
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <a href="laporan.php" class="btn-rimba-primary">Kirim Laporan</a>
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
            
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
