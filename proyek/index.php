<?php 
include 'header.php'; 

$cara_kerja = [
    [
        "icon" => "bi-search", 
        "title" => "Pelajari & Pilah", 
        "description" => "Baca artikel edukasi tentang cara memilah sampah dan mengolah minyak jelantah dengan benar"
    ],
    [
        "icon" => "bi-recycle", 
        "title" => "Kumpulkan Sampah", 
        "description" => "Kumpulkan sampah terpilah (plastik, kardus, kaleng, kertas) dan minyak jelantah Anda"
    ],
    [
        "icon" => "bi-coin", 
        "title" => "Tukar dengan Koin", 
        "description" => "Tukarkan sampah ke sistem kami dan dapatkan koin sesuai nilai tukar yang berlaku"
    ],
    [
        "icon" => "bi-gift", 
        "title" => "Dapatkan Reward", 
        "description" => "Gunakan koin untuk mendapatkan voucher belanja, produk ramah lingkungan, atau tanaman hias"
    ]
];

$mengapa_kami = [
  
    [
        "icon" => "bi-globe-asia-australia", 
        "title" => "Ramah Lingkungan", 
        "description" => "Kurangi limbah dengan memilah sampah dan daur ulang minyak jelantah menjadi produk bermanfaat"
    ],
    [
        "icon" => "bi-bullseye", 
        "title" => "Misi Bersama", 
        "description" => "Bergabung dengan ribuan pengguna lain untuk menciptakan lingkungan yang lebih bersih dan hijau"
    ],
    [
        "icon" => "bi-heart", 
        "title" => "Peduli Bumi", 
        "description" => "Setiap tindakan kecil Anda berkontribusi besar untuk masa depan planet yang lebih baik"
    ],
    [
        "icon" => "bi-award", 
        "title" => "Dapatkan Reward", 
        "description" => "Tukar koin hasil daur ulang dengan produk ramah lingkungan, voucher, dan tanaman hias"
    ]
];
?>

<section class="hero py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <h1 class="display-4 fw-bold">Wujudkan Bumi <span class="text-success">Hijau</span> Bersama</h1>
                <p class="lead text-muted my-4">Bergabunglah dalam gerakan EcoLiving! Tukar sampah Anda dengan koin reward 
                dan pelajari cara memilah sampah serta mengolah minyak jelantah dengan benar.</p>
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <a href="sistem_koin.php" class="btn btn-success btn-lg">Mulai Tukar Sampah</a>
                    <a href="artikel.php" class="btn btn-outline-dark btn-lg">Pelajari Lebih Lanjut</a>
                </div>
            </div>
            <div class="col-md-6 position-relative image-box">
                <img src="assets/img/sampah.jpg" class="img-fluid rounded-4 shadow-lg" alt="Sampah daur ulang">
                <div class="coin-overlay p-3 rounded-3 shadow-sm">
                    <span class="d-block fw-bold fs-5 text-white">♻️ +50 Koin</span>
                    <span class="d-block fs-6 text-white">Per 1Kg Sampah</span>
    </div>
</div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center fw-bold mb-3">Mengapa <span class="text-success">Livora?</span></h2>
        <p class="lead text-muted text-center mb-5">
            Platform edukasi dan pengelolaan sampah yang memberikan reward untuk setiap 
            kontribusi Anda dalam menjaga kelestarian lingkungan
        </p>
        
        <div class="row g-4 text-center">
            <?php foreach ($mengapa_kami as $item): ?>
                <div class="col-lg-3 col-sm-6">
                    <div class="feature-card p-4 rounded-4 shadow-sm h-100">
                        <div class="feature-icon mb-4">
                            <i class="bi <?= $item['icon']; ?> display-5"></i>
                        </div>
                        <h4 class="fw-bold mb-3"><?= $item['title']; ?></h4>
                        <p class="text-muted"><?= $item['description']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 bg-light-green">
    <div class="container">
        <p class="text-center text-success fw-bold mb-1">Cara Kerja</p>
        <h2 class="text-center fw-bold mb-3 display-5">Mudah & <span class="text-success">Menguntungkan</span></h2>
        <p class="lead text-muted text-center mb-5">
            Hanya 4 langkah sederhana untuk berkontribusi pada lingkungan dan mendapatkan reward
        </p>

        <div class="row g-4 text-center">
            <?php foreach ($cara_kerja as $step): ?>
                <div class="col-lg-3 col-sm-6">
                    <div class="step-card p-4 rounded-4 shadow-sm h-100 position-relative">
                        <div class="step-content pt-2">
                             <div class="step-icon mb-4 mx-auto">
                                 <i class="bi <?= $step['icon']; ?> display-5"></i>
                            </div>
                            <h4 class="fw-bold mb-3"><?= $step['title']; ?></h4>
                            <p class="text-muted"><?= $step['description']; ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center fw-bold mb-3 display-5">Dampak <span class="text-success">Positif Kita</span></h2>
        <p class="lead text-muted text-center mb-5">
            Bersama-sama kita telah menciptakan perubahan nyata untuk lingkungan
        </p>
         <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="impact-card-v2 bg-light-success-05 p-4 d-flex flex-column justify-content-between">
                <div>
                    <i class="bi bi-wind impact-icon text-success"></i>
                    <p class="impact-value text-success">3.2 Ton</p>
                    <p class="impact-label">CO₂ Dikurangi</p>
                </div>
                <div>
                    <div class="progress mt-3">
                        <div class="progress-bar bg-dark" role="progressbar" style="width: 64%" aria-valuenow="64" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="small text-muted mt-2">64% dari target tahun ini</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="impact-card-v2 bg-light-primary-05 p-4 d-flex flex-column justify-content-between">
                <div>
                    <i class="bi bi-droplet impact-icon text-primary"></i>
                    <p class="impact-value text-primary">850 Liter</p>
                    <p class="impact-label">Minyak Jelantah Terdaur</p>
                </div>
                <div>
                    <div class="progress mt-3">
                        <div class="progress-bar bg-dark" role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="small text-muted mt-2">85% dari target tahun ini</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="impact-card-v2 bg-light-success-05 p-4 d-flex flex-column justify-content-between">
                <div>
                    <i class="bi bi-tree impact-icon text-success"></i>
                    <p class="impact-value text-success">420 Pohon</p>
                    <p class="impact-label">Pohon Diselamatkan</p>
                </div>
                <div>
                    <div class="progress mt-3">
                        <div class="progress-bar bg-dark" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="small text-muted mt-2">70% dari target tahun ini</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="impact-card-v2 bg-light-purple-05 p-4 d-flex flex-column justify-content-between">
                <div>
                    <i class="bi bi-people impact-icon text-purple"></i>
                    <p class="impact-value text-purple">1,200+</p>
                    <p class="impact-label">Keluarga Teredukasi</p>
                </div>
                <div>
                    <div class="progress mt-3">
                        <div class="progress-bar bg-dark" role="progressbar" style="width: 92%" aria-valuenow="92" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="small text-muted mt-2">92% dari target tahun ini</p>
                </div>
            </div>
        </div>
    </div>
</div>
    </div>
</section>


<section class="py-5 bg-success cta-section">
    <div class="container text-center text-white">
        <p class="fw-bold mb-3 display-5">Siap Menjadi Bagian dari Perubahan?</p>
        <p class="lead mb-5">
            Mulai perjalanan hijau Anda hari ini dan rasakan manfaatnya untuk lingkungan dan diri Anda sendiri
        </p>
        <div class="d-flex justify-content-center gap-3">
            <a href="sistem_koin.php" class="btn btn-light btn-lg text-success fw-bold rounded-pill px-5">Mulai Tukar Sampah</a>
            <a href="artikel.php" class="btn btn-outline-light btn-lg fw-bold rounded-pill px-5">Baca Artikel Edukasi</a>
        </div>
    </div>
</section>

<?php 
include 'footer.php'; 
?>