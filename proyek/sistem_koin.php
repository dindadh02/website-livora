<?php
require_once 'koneksi.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$user_id = (int)$_SESSION['user_id'];


$saldo_aktif = 0;

$sqlUser = "SELECT koin FROM users WHERE id = $user_id";
$resultUser = $koneksi->query($sqlUser);
if ($resultUser && $rowUser = $resultUser->fetch_assoc()) {
    $saldo_aktif = (int)$rowUser['koin'];
    $_SESSION['koin'] = $saldo_aktif;
}


include 'header.php';


$stats = [
    'total_koin'           => 0,
    'sampah_terkumpul_kg'  => 0.00,
    'minyak_terdaur_liter' => 0.00,
    'status_member'        => 'Bronze'
];

$query_stats = "SELECT total_koin, sampah_terkumpul_kg, minyak_terdaur_liter, status_member
                FROM data_pengguna
                WHERE user_id = $user_id";
$result_stats = $koneksi->query($query_stats);
if ($result_stats && $result_stats->num_rows > 0) {
    $stats = $result_stats->fetch_assoc();
}


$total_koin_akumulatif =
    (isset($stats['total_koin']) && $stats['total_koin'] !== null)
        ? (int)$stats['total_koin']
        : (int)$saldo_aktif;


$status_member = 'Bronze';
if ($total_koin_akumulatif >= 10000) {
    $status_member = 'Gold';
} elseif ($total_koin_akumulatif >= 5000) {
    $status_member = 'Silver';
}


if (!isset($stats['status_member']) || $stats['status_member'] !== $status_member) {
    $stmt = $koneksi->prepare("UPDATE data_pengguna SET status_member = ? WHERE user_id = ?");
    $stmt->bind_param("si", $status_member, $user_id);
    $stmt->execute();
}


$status_color = '';
$text_class   = 'text-dark';

if ($status_member === 'Gold') {
    $status_color = '#ffd700';
    $text_class   = 'text-warning';
} elseif ($status_member === 'Silver') {
    $status_color = '#c0c0c0';
    $text_class   = 'text-secondary';
} elseif ($status_member === 'Bronze') {
    $status_color = '#cd7f32';
    $text_class   = 'text-bronze';
}


$bulan_ini = date('Y-m');

$query_transaksi_bulan = "
    SELECT COUNT(id) AS total_transaksi
    FROM transaksi
    WHERE user_id = $user_id
      AND DATE_FORMAT(tanggal_transaksi, '%Y-%m') = '$bulan_ini'
";
$result_transaksi_bulan = $koneksi->query($query_transaksi_bulan);
$transaksi_bulan_ini = $result_transaksi_bulan
    ? (int)$result_transaksi_bulan->fetch_assoc()['total_transaksi']
    : 0;


$query_nilai  = "SELECT * FROM nilai_tukar ORDER BY koin_per_satuan DESC";
$result_nilai = $koneksi->query($query_nilai);


$query_reward  = "
    SELECT id, nama_reward, deskripsi, koin_harga, stok, gambar, kategori
    FROM reward_list
    ORDER BY koin_harga ASC
";
$result_reward = $koneksi->query($query_reward);


$query_riwayat = "
    (SELECT 'Sampah Request' AS tipe,
            id,
            jenis_sampah AS deskripsi,
            koin_estimasi AS jumlah_koin,
            tanggal_pengajuan AS tanggal_transaksi,
            status
     FROM permintaan_tukar
     WHERE user_id = $user_id)
    UNION ALL
    (SELECT 'Koin Transaksi' AS tipe,
            id,
            deskripsi,
            jumlah_koin,
            tanggal_transaksi,
            'Diterima' AS status
     FROM transaksi
     WHERE user_id = $user_id)
    ORDER BY tanggal_transaksi DESC
    LIMIT 8
";
$riwayat_result = $koneksi->query($query_riwayat);


function hitungWaktuLalu($tanggal) {
    if (!$tanggal) return '-';

    $tz = new DateTimeZone('Asia/Jakarta');
    $waktu_transaksi = new DateTime($tanggal, $tz);
    $sekarang        = new DateTime('now', $tz);

    $interval = $waktu_transaksi->diff($sekarang);

    if ($interval->days == 0) {
        if ($interval->h > 0)  return $interval->h . ' jam lalu';
        if ($interval->i > 0)  return $interval->i . ' menit lalu';
        return 'Baru saja';
    }

    if ($interval->days == 1)    return '1 hari lalu';
    if ($interval->days < 7)     return $interval->days . ' hari lalu';

    return $waktu_transaksi->format('d M Y');
}
?>

<div class="container py-5">
    <h2 class="fw-bold text-center display-4 mb-3">Tukar <span class="text-success">Sampah</span></h2>
    <p class="lead text-muted text-center mb-5">
        Tukar sampah Anda dengan koin dan dapatkan reward menarik. 
        <br>
        Semakin banyak berkontribusi, semakin banyak keuntungan yang diperoleh!
    </p>

    <?php if (isset($_GET['status'])): ?>
    <div class="alert alert-<?= ($_GET['status'] == 'success' || $_GET['status'] == 'success_redeem') ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
        <?php 
        if ($_GET['status'] == 'success') {
            echo "<strong>Pengajuan Berhasil!</strong> Permintaan penukaran sampah Anda telah diajukan dan sedang menunggu validasi admin.";
        } else if ($_GET['status'] == 'success_redeem') {
            echo "<strong>Pengajuan Redeem Berhasil!</strong> Permintaan penukaran reward telah dikirim dan sedang menunggu validasi admin. Koin akan dikurangi setelah disetujui.";
        } else if ($_GET['status'] == 'error_koin') {
            echo "<strong>Koin Tidak Cukup!</strong> Anda membutuhkan <span class='fw-bold'>" . number_format($_GET['kurang']) . " koin</span> lagi untuk menukarkan hadiah ini.";
        } else if ($_GET['status'] == 'error') {
            echo "<strong>Gagal!</strong> " . htmlspecialchars($_GET['msg'] ?? 'Terjadi kesalahan.');
        }
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>


    <div class="row flex-nowrap overflow-auto text-center mt-4 g-4 pb-3 mb-5">
        <div class="col-9 col-sm-6 col-md-4 col-lg-3">
            <div class="stats-card text-center h-100 p-4 border-warning rounded-4 shadow-sm" style="background-color: #fff4e6; min-width: 180px;"> 
                <i class="bi bi-coin text-warning mb-3" style="font-size: 2.5rem;"></i> 
                <h3 class="fw-bold mb-1 text-warning" style="font-size: 2.25rem;">
                    <?= number_format($total_koin_akumulatif, 0, ',', '.'); ?>
                </h3> 
                <p class="text-muted mb-0 fw-semibold">Total Koin Diperoleh</p>
            </div>
        </div>
        
        <div class="col-9 col-sm-6 col-md-4 col-lg-3">
            <div class="stats-card text-center h-100 p-4 rounded-4 shadow-sm" style="min-width: 180px;">
                <i class="bi bi-graph-up-arrow text-primary mb-3" style="font-size: 2.5rem;"></i> 
                <h3 class="fw-bold mb-1 text-dark" style="font-size: 2.25rem;">
                    <?= number_format($stats['sampah_terkumpul_kg'], 0, ',', '.'); ?>kg
                </h3>
                <p class="text-muted mb-0 fw-semibold">Sampah Terkumpul</p>
            </div>
        </div>

        <div class="col-9 col-sm-6 col-md-4 col-lg-3">
            <div class="stats-card text-center h-100 p-4 rounded-4 shadow-sm" style="min-width: 180px;">
                <i class="bi bi-droplet-fill text-info mb-3" style="font-size: 2.5rem;"></i> 
                <h3 class="fw-bold mb-1 text-dark" style="font-size: 2.25rem;">
                    <?= number_format($stats['minyak_terdaur_liter'], 0, ',', '.'); ?>L
                </h3>
                <p class="text-muted mb-0 fw-semibold">Minyak Jelantah Terdaur</p>
            </div>
        </div>
        
            <div class="col-9 col-sm-6 col-md-4 col-lg-3">
        <div class="stats-card text-center h-100 p-4 rounded-4 shadow-sm" style="min-width: 180px;">
            <i class="bi bi-arrow-repeat text-danger mb-3" style="font-size: 2.5rem;"></i>
            <h3 class="fw-bold mb-1 text-dark" style="font-size: 2.25rem;">
                <?= number_format($transaksi_bulan_ini); ?>x
            </h3>
            <p class="text-muted mb-0 fw-semibold">Transaksi Bulan Ini</p>
        </div>
    </div>


        <div class="col-9 col-sm-6 col-md-4 col-lg-3">
            <div class="stats-card text-center h-100 p-4 rounded-4 shadow-sm" style="min-width: 180px;">
                <i class="bi bi-star-fill mb-3" style="font-size: 2.5rem; color: <?= $status_color; ?>;"></i> 
                <h3 class="fw-bold mb-1 <?= $text_class; ?>" style="font-size: 2.25rem;">
                    <?= $status_member; ?>
                </h3>
                <p class="text-muted mb-0 fw-semibold">Status Member</p>
            </div>
        </div>
    </div>
    
    
    <ul class="nav nav-tabs justify-content-center border-0" id="coinTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-top-3 px-4 py-2" id="nilai-tab" data-bs-toggle="tab" data-bs-target="#nilai" type="button" role="tab" aria-controls="nilai" aria-selected="true">
                Nilai Tukar
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-top-3 px-4 py-2" id="reward-tab" data-bs-toggle="tab" data-bs-target="#reward" type="button" role="tab" aria-controls="reward" aria-selected="false">
                Reward
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-top-3 px-4 py-2" id="riwayat-tab" data-bs-toggle="tab" data-bs-target="#riwayat" type="button" role="tab" aria-controls="riwayat" aria-selected="false">
                Riwayat
            </button>
        </li>
    </ul>

    <div class="tab-content mt-0" id="coinTabsContent">
        
        <div class="tab-pane fade show active p-4 border bg-white rounded-bottom-4 rounded-top-end-4 shadow-sm" id="nilai" role="tabpanel" aria-labelledby="nilai-tab">
            <h5 class="fw-bold text-dark">
                <i class="bi bi-table me-2 text-success"></i> Nilai Tukar Sampah & Minyak Jelantah
            </h5>
            <p class="text-muted small">Koin akan ditambahkan setelah pengajuan penukaran divalidasi oleh admin.</p>
            
            <div class="list-group mt-3">
                <?php 
                if ($result_nilai && $result_nilai->num_rows > 0) {
                    while($n = $result_nilai->fetch_assoc()):
                ?>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi <?= $n['icon_class']; ?> me-2 <?= $n['warna']; ?>"></i>
                        <span class="fw-bold"><?= $n['jenis_sampah']; ?></span> <br>
                        <small class="text-muted">
                            Setiap 1 <?= $n['satuan']; ?> =
                            <span class="text-success fw-bold"><?= number_format($n['koin_per_satuan']); ?> Koin</span>
                        </small>
                    </div>
                    <button type="button"
                            class="btn btn-success btn-sm fw-bold btn-tambah-nilai"
                            data-bs-toggle="modal"
                            data-bs-target="#tambahTukarModal" 
                            data-id="<?= $n['id']; ?>"
                            data-jenis="<?= $n['jenis_sampah']; ?>"
                            data-satuan="<?= $n['satuan']; ?>"
                            data-koin="<?= $n['koin_per_satuan']; ?>"
                            data-icon="<?= $n['icon_class']; ?>">
                        </i> Tukar
                    </button>
                </div>
                <?php 
                    endwhile; 
                } else {
                    echo "<p class='text-muted'>Belum ada nilai tukar yang ditetapkan.</p>";
                }
                ?>
            </div>
        </div>

        
        <div class="tab-pane fade p-4 border bg-white rounded-bottom-4 rounded-top-end-4 shadow-sm" id="reward" role="tabpanel" aria-labelledby="reward-tab">
            <h5 class="fw-bold text-dark">
                <i class="bi bi-trophy me-2 text-success"></i> Daftar Reward yang Tersedia
            </h5>
            
            <div class="row flex-nowrap overflow-auto g-4 mt-3 pb-3">
                <?php 
                if ($result_reward && $result_reward->num_rows > 0) {
                    while($r = $result_reward->fetch_assoc()):
                        $stok       = (int)$r['stok'];
                        $koin_cukup = $saldo_aktif >= $r['koin_harga'];
                        $koin_kurang  = $r['koin_harga'] - $saldo_aktif;

                        $tombol_class   = 'btn-secondary disabled';
                        $tulisan_tombol = 'Tukar';

                        if ($stok <= 0) {
                            $tulisan_tombol = 'Habis';
                        } elseif ($koin_cukup) {
                            $tombol_class = 'btn-dark';
                        }
                ?>
                <div class="col-md-3 col-6" style="min-width: 240px;">
                    <div class="reward-card h-100 rounded-4 shadow-sm border position-relative">
                        <span class="reward-label badge bg-info"><?= $r['kategori']; ?></span>
                        <img src="<?= $r['gambar'] ?? 'assets/img/reward_default.jpg'; ?>"
                             alt="<?= $r['nama_reward']; ?>"
                             class="card-img-top rounded-top-4">
                        <div class="p-3">
                            <h6 class="mb-1 fw-bold text-dark"><?= $r['nama_reward']; ?></h6>

                            <?php if (!empty($r['deskripsi'])): ?>
                                <p class="text-muted small mb-2">
                                    <?= $r['deskripsi']; ?>
                                </p>
                            <?php endif; ?>

                            <p class="text-muted small mb-2">
                                Stok:
                                <?php if ($stok > 0): ?>
                                    <span class="fw-semibold"><?= $stok; ?> pcs</span>
                                <?php else: ?>
                                    <span class="text-danger fw-semibold">Habis</span>
                                <?php endif; ?>
                            </p>

                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="text-success fw-bold">
                                    <i class="bi bi-coin me-1"></i> <?= number_format($r['koin_harga']); ?>
                                </span>
                                
                                <button type="button"
                                        class="btn <?= $tombol_class; ?> btn-sm fw-bold redeem-button" 
                                        data-koin-cukup="<?= ($koin_cukup && $stok > 0) ? 'true' : 'false'; ?>"
                                        data-reward-id="<?= $r['id']; ?>"
                                        data-reward-nama="<?= $r['nama_reward']; ?>"
                                        data-reward-harga="<?= $r['koin_harga']; ?>"
                                        data-user-koin="<?= $saldo_aktif; ?>"
                                        data-reward-gambar="<?= $r['gambar'] ?? 'assets/img/reward_default.jpg'; ?>"
                                        data-koin-kurang="<?= $koin_kurang; ?>"
                                        data-stok="<?= $stok; ?>">
                                    <?= $tulisan_tombol; ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    endwhile; 
                } else {
                    echo "<p class='text-muted'>Belum ada hadiah yang tersedia.</p>";
                }
                ?>
            </div>
        </div>

    
        <div class="tab-pane fade p-4 border bg-white rounded-bottom-4 rounded-top-end-4 shadow-sm" id="riwayat" role="tabpanel" aria-labelledby="riwayat-tab">
            <h5 class="fw-bold text-dark">
                <i class="bi bi-clock-history me-2 text-success"></i> Riwayat Transaksi
            </h5>
            
            <div class="mt-3">
                <?php 
                if ($riwayat_result && $riwayat_result->num_rows > 0) {
                    while($t = $riwayat_result->fetch_assoc()): 
                        $tipe    = $t['tipe'];
                        $status  = $t['status'];
                        $jumlah  = abs($t['jumlah_koin']);

                        $label_transaksi = 'Transaksi Koin';
                        $icon_class      = 'bi-currency-exchange text-dark';
                        $bg_color        = '#f8f9fa';
                        $coin_display    = "<span class='fw-bold text-dark'>"
                                         . ($t['jumlah_koin'] > 0 ? '+'.$jumlah : '-'.$jumlah)
                                         . "</span>";

                        if ($tipe == 'Sampah Request') {
                            $icon_class      = 'bi-box-arrow-in-right text-info';
                            $bg_color        = '#f0f8ff';
                            $label_transaksi = 'Pengajuan Tukar Sampah';
                            
                            if ($status == 'Diterima') {
                                $icon_class      = 'bi-recycle text-success';
                                $bg_color        = '#e6ffe6';
                                $label_transaksi = 'Tukar Sampah (Diterima)';
                                $coin_display    = "<span class='fw-bold text-success'>+".number_format($jumlah)."</span>";
                            } elseif ($status == 'Ditolak') {
                                $icon_class      = 'bi-x-circle text-danger';
                                $bg_color        = '#fcebeb';
                                $label_transaksi = 'Tukar Sampah (Ditolak)';
                                $coin_display    = "<span class='text-danger'>0</span>";
                            } else {
                                $coin_display    = "<span class='text-info'>~+".number_format($jumlah)."</span>"; 
                            }

                        } else {
                            if (strpos($t['deskripsi'], 'Redeem:') !== false) {
                                $label_transaksi = 'Redeem Reward';
                                $icon_class      = 'bi-gift-fill text-danger';
                                $bg_color        = '#fcebeb';
                                $coin_display    = "<span class='fw-bold text-danger'>-".number_format($jumlah)."</span>";
                            } elseif (strpos($t['deskripsi'], 'Bonus') !== false) {
                                $label_transaksi = 'Bonus';
                                $icon_class      = 'bi-star-fill text-warning';
                                $bg_color        = '#fff4e6';
                                $coin_display    = "<span class='fw-bold text-success'>+".number_format($jumlah)."</span>";
                            }
                        }

                        $waktu_lalu = hitungWaktuLalu($t['tanggal_transaksi']);
                ?>
                <div class="transaction-item d-flex align-items-center justify-content-between p-3 mb-2 rounded-4 border"
                     style="background-color: <?= $bg_color; ?>;">
                    <div class="d-flex align-items-center">
                        <i class="<?= $icon_class; ?> me-3"
                           style="font-size: 1.8rem;
                                  background-color: <?= str_replace(
                                      ['#e6ffe6', '#fcebeb', '#fff4e6', '#f0f8ff'],
                                      ['#ccffcc', '#ffd6d6', '#ffecc6', '#d6eaff'],
                                      $bg_color
                                  ); ?>;
                                  padding: 10px;
                                  border-radius: 50%;"></i>
                        <div>
                            <h6 class="mb-0 fw-bold"><?= $t['deskripsi']; ?></h6>
                            <small class="text-muted">
                                <?= $label_transaksi; ?> 
                                <?php if ($status == 'Pending'): ?>
                                    (<span class='text-danger fw-bold'>Menunggu Validasi</span>)
                                <?php endif; ?>
                            </small>
                        </div>
                    </div>
                    <div class="text-end">
                        <?= $coin_display; ?>
                        <p class="mb-0 text-muted small"><?= $waktu_lalu; ?></p>
                    </div>
                </div>
                <?php 
                    endwhile; 
                } else {
                    echo "<p class='text-muted text-center mt-3'>Belum ada riwayat transaksi.</p>";
                }
                ?>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="tambahTukarModal" tabindex="-1" aria-labelledby="tambahTukarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 shadow-lg">
            <div class="modal-header bg-white border-0 pb-0">
                <h5 class="modal-title fw-bold" id="tambahTukarModalLabel">
                    <i class="bi bi-box me-2 text-dark"></i> Tukar <span id="modal_jenis_sampah_title"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="proses_tukar_request.php" method="POST">
                <div class="modal-body pt-0">
                    <input type="hidden" name="nilai_tukar_id" id="modal_nilai_tukar_id">
                    <input type="hidden" name="koin_per_satuan" id="modal_koin_per_satuan">

                    <p class="text-muted mb-3">
                        Masukkan jumlah <span id="modal_jenis_sampah_desc" class="fw-normal"></span> yang ingin Anda tukar
                    </p>

                    <div class="mb-4">
                        <label for="jumlah_input" class="form-label fw-bold">
                            Jumlah (<span id="modal_satuan"></span>)
                        </label>
                        <input type="number"
                               step="0.01"
                               min="0"
                               class="form-control form-control-lg"
                               id="jumlah_input"
                               name="jumlah"
                               placeholder="0"
                               required
                               oninput="hitungKoinEstimasi()">
                    </div>

                    <div class="p-3 mt-3 rounded-3" style="background-color: #e6ffe6;">
                        <div class="d-flex justify-content-between">
                            <span class="text-dark">Nilai Tukar:</span>
                            <span class="fw-bold text-dark">
                                <span id="display_koin_satuan"></span> koin/<span id="display_satuan_bawah"></span>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span class="text-dark">Koin yang didapat:</span>
                            <span class="fw-bold text-success" style="font-size: 1.1rem;">
                                <i class="bi bi-clock me-1"></i>
                                <span id="display_koin_didapat">+0</span>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-success rounded-pill fw-bold px-4">
                        <i class="bi bi-recycle me-1"></i> Tukar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="konfirmasiRewardModal" tabindex="-1" aria-labelledby="konfirmasiRewardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md"> 
        <div class="modal-content rounded-4 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="konfirmasiRewardModalLabel">Konfirmasi Penukaran Reward</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <p class="text-muted small">Apakah Anda yakin ingin menukar koin dengan reward ini?</p>
                
                <div class="text-center mb-3 p-0" style="max-height: 280px; overflow: hidden; border-radius: 8px;">
                    <img src="assets/img/reward_default.jpg"
                         id="modal_reward_img" 
                         alt="Gambar Reward" 
                         class="img-fluid" 
                         style="width: 100%; object-fit: contain;"> 
                </div>
                
                <h5 class="fw-bold text-dark" id="modal_reward_nama"></h5>
                <span class="badge bg-secondary" id="modal_reward_kategori"></span>

                <div class="card p-3 mt-3 border">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted">Harga Reward:</span>
                        <span class="fw-bold text-success">
                            <i class="bi bi-coin me-1"></i>
                            <span id="modal_reward_harga"></span>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted">Koin Anda Saat Ini:</span>
                        <span class="fw-bold text-dark">
                            <i class="bi bi-coin me-1"></i>
                            <span id="modal_user_koin"></span>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                        <span class="fw-bold text-dark">Sisa Koin Setelah Tukar:</span>
                        <span class="fw-bold text-info">
                            <i class="bi bi-coin me-1"></i>
                            <span id="modal_sisa_koin"></span>
                        </span>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">
                    Batal
                </button>
                
                <form action="proses_redeem_request.php" method="POST" id="form_redeem_reward">
                    <input type="hidden" name="id_hadiah" id="input_id_hadiah">
                    <input type="hidden" name="harga_koin" id="input_harga_koin">
                    <button type="submit" class="btn btn-success rounded-pill fw-bold">
                        <i class="bi bi-gift me-1"></i> Tukar Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function hitungKoinEstimasi() {
    var jumlah = parseFloat(document.getElementById('jumlah_input').value) || 0;
    var koin_per_satuan = parseFloat(document.getElementById('modal_koin_per_satuan').value) || 0;
    var koin_didapat = Math.round(jumlah * koin_per_satuan);

    document.getElementById('display_koin_didapat').textContent =
        '+' + koin_didapat.toLocaleString('id-ID'); 
}

document.addEventListener('DOMContentLoaded', function () {
    
    var tambahTukarModal = document.getElementById('tambahTukarModal');
    tambahTukarModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var id     = button.getAttribute('data-id');
        var jenis  = button.getAttribute('data-jenis');
        var satuan = button.getAttribute('data-satuan');
        var koin_per_satuan = button.getAttribute('data-koin');
        var icon_class      = button.getAttribute('data-icon');

        document.getElementById('modal_nilai_tukar_id').value   = id;
        document.getElementById('modal_koin_per_satuan').value  = koin_per_satuan;
        
        var modalTitleIcon = document.querySelector('#tambahTukarModalLabel i.bi');
        modalTitleIcon.className = 'bi me-2 text-dark ' + icon_class; 
        
        document.getElementById('modal_jenis_sampah_title').textContent = jenis;
        document.getElementById('modal_jenis_sampah_desc').textContent  = jenis.toLowerCase(); 

        document.getElementById('modal_satuan').textContent        = satuan;
        document.getElementById('display_satuan_bawah').textContent = satuan;
        document.getElementById('display_koin_satuan').textContent =
            parseInt(koin_per_satuan).toLocaleString('id-ID');
        
        document.getElementById('jumlah_input').value = ''; 
        hitungKoinEstimasi(); 
    });

    
    document.querySelectorAll('.redeem-button').forEach(button => {
        button.addEventListener('click', function() {
            const koinCukup    = this.getAttribute('data-koin-cukup') === 'true';
            const rewardId     = this.getAttribute('data-reward-id');
            const rewardNama   = this.getAttribute('data-reward-nama');
            const rewardHarga  = parseInt(this.getAttribute('data-reward-harga'));
            const userKoin     = parseInt(this.getAttribute('data-user-koin'));
            const koinKurang   = parseInt(this.getAttribute('data-koin-kurang'));
            const rewardGambar = this.getAttribute('data-reward-gambar');
            const rewardKategori = this.closest('.reward-card').querySelector('.reward-label').textContent;
            const stok         = parseInt(this.getAttribute('data-stok'));

            if (stok <= 0) {
                window.location.href =
                    "sistem_koin.php?status=error&msg=Stok+reward+ini+sudah+habis";
                return;
            }

            if (!koinCukup) {
                window.location.href =
                    `sistem_koin.php?status=error_koin&kurang=${koinKurang}`;
            } else {
                const sisaKoin = userKoin - rewardHarga;
                
                document.getElementById('modal_reward_nama').textContent = rewardNama;
                document.getElementById('modal_reward_img').src          = rewardGambar;
                document.getElementById('modal_reward_kategori').textContent = rewardKategori;
                document.getElementById('modal_reward_harga').textContent =
                    rewardHarga.toLocaleString('id-ID');
                document.getElementById('modal_user_koin').textContent   =
                    userKoin.toLocaleString('id-ID');
                document.getElementById('modal_sisa_koin').textContent   =
                    sisaKoin.toLocaleString('id-ID');
                
                document.getElementById('input_id_hadiah').value  = rewardId;
                document.getElementById('input_harga_koin').value = rewardHarga;

                var konfirmasiRewardModal =
                    new bootstrap.Modal(document.getElementById('konfirmasiRewardModal'));
                konfirmasiRewardModal.show();
            }
        });
    });
});
</script>

<?php 
include 'footer.php'; 
?>
