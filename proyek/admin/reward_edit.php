<?php
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/koneksi_admin.php';   

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: reward_manage.php');
    exit;
}

$sql = "SELECT * FROM reward_list WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$reward = $stmt->get_result()->fetch_assoc();

if (!$reward) {
    header('Location: reward_manage.php');
    exit;
}

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/sidebar.php';
?>

<h3 class="mb-3">Edit Reward</h3>

<div class="card">
  <div class="card-body">
    <form action="reward_update.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= (int)$reward['id']; ?>">

      <div class="mb-3">
        <label class="form-label">Nama Reward</label>
        <input type="text" name="nama_reward" class="form-control"
               value="<?= e($reward['nama_reward']); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Harga Koin</label>
        <input type="number" name="koin_harga" class="form-control"
               value="<?= (int)$reward['koin_harga']; ?>" min="1" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" class="form-control"
               value="<?= e($reward['kategori']); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Stok Reward</label>
        <input type="number" name="stok" class="form-control"
               value="<?= (int)$reward['stok']; ?>" min="0" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi Reward</label>
        <textarea name="deskripsi" class="form-control" rows="3"><?= e($reward['deskripsi']); ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Gambar Reward (opsional)</label>
        <input type="file" name="gambar" class="form-control">
        <?php if (!empty($reward['gambar'])): ?>
          <div class="mt-2">
            <img src="../<?= e($reward['gambar']); ?>" alt="reward"
                 style="height:80px;border-radius:4px;">
          </div>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn btn-success">Update Reward</button>
      <a href="reward_manage.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
