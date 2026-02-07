<?php
$latestArticles = [];


if (isset($koneksi) && $koneksi instanceof mysqli) {
    if (@$koneksi->connect_errno === 0) {
        $qArtikel = @$koneksi->query("
            SELECT id, slug, judul, gambar, tanggal_publikasi
            FROM artikel
            ORDER BY tanggal_publikasi DESC, id DESC
            LIMIT 2
        ");

        if ($qArtikel instanceof mysqli_result) {
            while ($row = $qArtikel->fetch_assoc()) {
                $latestArticles[] = $row;
            }
        }
    }
}

if (!function_exists('formatTanggalIndo')) {
    function formatTanggalIndo($tgl)
    {
        if (!$tgl) return '';
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        $d = date('d', strtotime($tgl));
        $m = (int)date('m', strtotime($tgl));
        $y = date('Y', strtotime($tgl));
        return $d . ' ' . $bulan[$m] . ' ' . $y;
    }
}
?>

<footer class="mt-5 pt-5 pb-3 text-white" style="background-color: #0a0a0a !important;">

    <div class="container">
        <div class="row g-4 align-items-start text-center text-md-start">
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="mb-3">Hubungi Kami</h5>

                    <div class="d-flex flex-column flex-sm-row 
                            align-items-center align-items-sm-start 
                            justify-content-center justify-content-sm-start 
                            mb-3">
                    <i class="bi bi-telephone text-success me-sm-3 mb-2 mb-sm-0 pt-1"></i>
                    <div>
                        <p class="small-text mb-0 fw-bold text-light">Telepon</p>
                        <a href="tel:+62 882-8908-2184" class="footer-link-fixed small-text">
                            +62 882-8908-2184
                        </a>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row 
                            align-items-center align-items-sm-start 
                            justify-content-center justify-content-sm-start 
                            mb-3">
                    <i class="bi bi-envelope text-success me-sm-3 mb-2 mb-sm-0 pt-1"></i>

                    <div>
                        <p class="small-text mb-0 fw-bold text-light">Email</p>
                        <a href="mailto:livora.system@gmail.com" class="footer-link-fixed small-text">
                            livora.system@gmail.com
                        </a>
                    </div>
                </div>

                 <div class="d-flex flex-column flex-sm-row 
                            align-items-center align-items-sm-start 
                            justify-content-center justify-content-sm-start 
                            mb-3">
                    <i class="bi bi-geo-alt text-success me-sm-3 mb-2 mb-sm-0 pt-1"></i>
                    <div>
                        <p class="small-text mb-0 fw-bold text-light">Alamat</p>
                        <p class="footer-link-fixed small-text mb-0">
                            Jl. Lingkungan Hijau No. 11, Jakarta Pusat, Indonesia
                        </p>
                    </div>
                </div>
            </div>

            
            <div class="col-lg-3 col-md-6 mb-4 text-center text-md-start">
                <h5 class="fw-bold mb-3">Telusuri</h5>
                <ul class="list-unstyled d-inline-block text-start">
                    <li class="mb-2">
                        <a href="index.php" class="footer-link-fixed">Tentang kami</a>
                    </li>
                    <li class="mb-2">
                        <a href="sistem_koin.php" class="footer-link-fixed">Tukar Sampah</a>
                    </li>
                    <li class="mb-2">
                        <a href="kontak.php" class="footer-link-fixed">Hubungi Kami</a>
                    </li>
                </ul>
            </div>

            
            <div class="col-lg-5 col-md-12 mb-4 text-center text-md-start">
                <h5 class="fw-bold mb-3">Artikel Terbaru</h5>

                <?php if (!empty($latestArticles)): ?>
                    <?php foreach ($latestArticles as $a): 
                        $img = !empty($a['gambar']) ? $a['gambar'] : 'assets/img/sampah.jpg';
                    ?>
                        <div class="d-flex align-items-center mb-3 footer-article">
                            <img src="<?= htmlspecialchars($img); ?>"
                                 alt="artikel"
                                 class="me-3 rounded"
                                 style="width:70px;height:70px;object-fit:cover;">
                            <div>
                                <small class="d-block article-date">
                                    <?= htmlspecialchars(formatTanggalIndo($a['tanggal_publikasi'])); ?>
                                </small>
                                <a href="artikel_detail.php?slug=<?= urlencode($a['slug']); ?>"
                                   class="text-white small-text footer-link-article">
                                    <?= htmlspecialchars($a['judul']); ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="small-text text-muted">Belum ada artikel.</p>
                <?php endif; ?>
            </div>
        </div>

        <hr class="footer-hr mt-3 mb-3">

        <div class="d-flex flex-column flex-md-row 
            justify-content-center justify-content-md-between 
            align-items-center text-center">
            <p class="small-text mb-2 mb-md-0 copyright-text">
                © 2025 Livora. Semua hak dilindungi.
            </p>
            <div class="social-icons-footer d-flex align-items-center">
                <span class="small-text me-3 social-text">Ikuti kami:</span>
                <a href="#" class="social-circle me-2"><i class="fab fa-youtube"></i></a>
                <a href="#" class="social-circle me-2"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-circle me-2"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-circle me-2"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>

    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

</body>
</html>
