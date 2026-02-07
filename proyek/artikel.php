<?php 
include 'header.php'; 
include 'koneksi.php'; 

$sql = "SELECT id, judul, slug, deskripsi_singkat, kategori, gambar, tanggal_publikasi
        FROM artikel 
        ORDER BY tanggal_publikasi DESC";

$result = $koneksi->query($sql);
?>

<div class="container py-5">
    <h1 class="fw-bold text-center display-4 mb-3">
        Artikel <span class="text-success">Edukasi</span>
    </h1>
    <p class="lead text-muted text-center mb-5">
        Baca lebih lanjut tentang tips, isu, dan manfaat kontribusi lingkungan.
    </p>

    <div class="row g-4">

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($a = $result->fetch_assoc()): ?>

                <div class="col-md-4">
                    <div class="card h-100 rounded-4 shadow-sm border-0 overflow-hidden">

                        <!-- GAMBAR -->
                        <img src="<?= htmlspecialchars($a['gambar']); ?>" 
                             class="card-img-top" 
                             alt="<?= htmlspecialchars($a['judul']); ?>">

                        <div class="card-body d-flex flex-column">
                            
                            <!-- KATEGORI -->
                            <span class="badge bg-success mb-2 align-self-start">
                                <?= htmlspecialchars($a['kategori']); ?>
                            </span>

                            <!-- TANGGAL -->
                            <p class="card-text small text-secondary mb-1">
                                <i class="bi bi-calendar me-1"></i>
                                <?= date('d M Y', strtotime($a['tanggal_publikasi'])); ?>
                            </p>

                            <!-- JUDUL -->
                            <h5 class="card-title fw-bold mt-2">
                                <?= htmlspecialchars($a['judul']); ?>
                            </h5>

                            <!-- DESKRIPSI -->
                            <p class="card-text text-muted flex-grow-1">
                                <?= htmlspecialchars($a['deskripsi_singkat']); ?>
                            </p>

                            <!-- LINK DETAIL -->
                            <a href="artikel_detail.php?slug=<?= urlencode($a['slug']); ?>"
                               class="btn btn-sm btn-outline-dark mt-auto align-self-start rounded-pill">
                                Baca Selengkapnya →
                            </a>

                        </div>
                    </div>
                </div>

            <?php endwhile; ?>

        <?php else: ?>
            <p class="text-center text-muted lead">
                Belum ada artikel yang tersedia.
            </p>
        <?php endif; ?>

    </div>
</div>

<?php include 'footer.php'; ?>
