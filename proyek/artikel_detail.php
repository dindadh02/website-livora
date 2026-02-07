<?php 
include 'header.php'; 
include 'koneksi.php'; 

$slug_artikel = $koneksi->real_escape_string($_GET['slug'] ?? ''); 

$query = "SELECT * FROM artikel WHERE slug = '$slug_artikel'";
$result = $koneksi->query($query);

$artikel_ditemukan = null;
if ($result && $result->num_rows > 0) {
    $artikel_ditemukan = $result->fetch_assoc();
}

if ($artikel_ditemukan):
?>

<div class="container py-5">
    <a href="artikel.php" class="btn btn-sm btn-link text-success mb-3"><i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Artikel</a>

    <h1 class="fw-bold display-5 mb-3"><?= $artikel_ditemukan['judul']; ?></h1>
    
    <p class="text-muted small">
        <span class="badge bg-success me-2"><?= $artikel_ditemukan['kategori']; ?></span>
        <i class="bi bi-calendar me-1"></i> <?= date('d M Y', strtotime($artikel_ditemukan['tanggal_publikasi'])); ?> | <i class="bi bi-person me-1"></i> Admin
    </p>

    <div class="mb-4">
        <img src="<?= $artikel_ditemukan['gambar']; ?>" class="img-fluid rounded-4 shadow-sm" alt="<?= $artikel_ditemukan['judul']; ?>">
    </div>

    <div class="mt-4">
        <p class="lead fw-normal text-dark"><?= $artikel_ditemukan['deskripsi_singkat']; ?></p>
        
        <p class="text-secondary" style="line-height: 1.8;">
            <?php 
            
                echo nl2br($artikel_ditemukan['konten_lengkap']); 
            ?> 
        </p>
    </div>

</div>

<?php else: ?>
<div class="container py-5 text-center">
    <h1 class="text-danger">Artikel Tidak Ditemukan</h1>
    <p class="lead text-muted">Artikel yang Anda cari tidak tersedia. Pastikan URL benar.</p>
    <a href="artikel.php" class="btn btn-success mt-3">Kembali ke Daftar Artikel</a>
</div>

<?php 
endif;

include 'footer.php'; 
?>