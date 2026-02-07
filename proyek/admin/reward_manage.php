<?php
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/koneksi_admin.php'; 


$sql = "
    SELECT id, nama_reward, deskripsi, koin_harga, stok, kategori, gambar
    FROM reward_list
    ORDER BY id ASC
";
$result = $conn->query($sql);

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/sidebar.php';
?>

<h3 class="mb-3">Kelola Reward</h3>

<div class="card">
  <div class="card-body table-responsive">
    <table class="table table-striped align-middle mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Reward</th>
          <th>Kategori</th>
          <th>Deskripsi</th>
          <th>Harga Koin</th>
          <th>Stok</th>
          <th>Gambar</th>
          <th width="150">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= (int)$row['id']; ?></td>
              <td><?= htmlspecialchars($row['nama_reward']); ?></td>
              <td><?= htmlspecialchars($row['kategori']); ?></td>
              <td>
                <span class="d-inline-block text-truncate" style="max-width: 200px;">
                  <?= htmlspecialchars($row['deskripsi']); ?>
                </span>
              </td>
              <td><?= number_format($row['koin_harga']); ?></td>
              <td><?= (int)$row['stok']; ?> pcs</td>
              <td>
                <?php if (!empty($row['gambar'])): ?>
                  <img src="../<?= htmlspecialchars($row['gambar']); ?>"
                       alt="reward"
                       style="height:40px;border-radius:4px;">
                <?php else: ?>
                  <span class="text-muted small">Tidak ada</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="reward_edit.php?id=<?= (int)$row['id']; ?>"
                   class="btn btn-sm btn-primary">
                  Edit
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="text-center">Belum ada data reward.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
