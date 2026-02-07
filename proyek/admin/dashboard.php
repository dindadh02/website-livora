<?php
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/koneksi_admin.php';

$cntArtikel = (int)$conn->query("SELECT COUNT(*) c FROM artikel")->fetch_assoc()['c'];
$cntTukar   = (int)$conn->query("SELECT COUNT(*) c FROM permintaan_tukar WHERE status='Pending'")->fetch_assoc()['c'];
$cntReward  = (int)$conn->query("SELECT COUNT(*) c FROM permintaan_reward WHERE status='Pending'")->fetch_assoc()['c'];

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/sidebar.php';
?>
<h3 class="mb-3">Dashboard</h3>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <div class="text-muted">Total Artikel</div>
      <div class="fs-3 fw-bold"><?= $cntArtikel ?></div>
    </div></div>
  </div>

  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <div class="text-muted">Pending Tukar Sampah</div>
      <div class="fs-3 fw-bold"><?= $cntTukar ?></div>
      <a class="btn btn-sm btn-dark mt-2" href="tukar_list.php">Lihat</a>
    </div></div>
  </div>

  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <div class="text-muted">Pending Redeem Reward</div>
      <div class="fs-3 fw-bold"><?= $cntReward ?></div>
      <a class="btn btn-sm btn-dark mt-2" href="reward_list.php">Lihat</a>
    </div></div>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
