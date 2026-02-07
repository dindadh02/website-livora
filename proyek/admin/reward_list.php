<?php   
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/koneksi_admin.php'; 


$sql = "
    SELECT pr.id,
           pr.user_id,
           u.username,
           pr.reward_id,
           r.nama_reward,
           r.stok AS stok_reward,      -- stok reward saat ini
           pr.koin_terpakai,
           pr.tanggal_pengajuan,
           pr.status,
           pr.catatan_admin
    FROM permintaan_reward pr
    JOIN users u       ON pr.user_id   = u.id
    JOIN reward_list r ON pr.reward_id = r.id
    ORDER BY pr.tanggal_pengajuan DESC
";
$result = $conn->query($sql);

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/sidebar.php';
?>

<h3 class="mb-3">Validasi Tukar Koin → Reward</h3>

<div class="card">
  <div class="card-body table-responsive">
    <table class="table table-striped align-middle mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th>User</th>
          <th>Reward ID</th>
          <th>Nama Reward</th>
          <th>Stok Reward</th>
          <th>Koin Terpakai</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th width="320">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <?php $stokReward = (int)$row['stok_reward']; ?>
            <tr>
              <td><?= (int)$row['id']; ?></td>
              <td><?= (int)$row['user_id']; ?> - <?= htmlspecialchars($row['username']); ?></td>
              <td><?= (int)$row['reward_id']; ?></td>
              <td><?= htmlspecialchars($row['nama_reward']); ?></td>

              <!-- TAMPILKAN STOK -->
              <td>
                <?php if ($stokReward > 0): ?>
                  <?= $stokReward; ?> pcs
                  <?php if ($stokReward <= 5): ?>
                    <span class="badge bg-warning text-dark ms-1">Menipis</span>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="badge bg-danger">Habis</span>
                <?php endif; ?>
              </td>

              <td><?= number_format($row['koin_terpakai']); ?></td>
              <td><?= htmlspecialchars($row['tanggal_pengajuan']); ?></td>
              <td><?= htmlspecialchars($row['status']); ?></td>

              <td>
                <?php if ($row['status'] === 'Pending'): ?>
                  <!-- HANYA validasi: Selesai / Tolak -->
                  <form action="reward_action.php" method="POST" class="d-flex gap-2">
                    <input type="hidden" name="permintaan_id" value="<?= (int)$row['id']; ?>">
                    <input type="text"
                           name="catatan_admin"
                           class="form-control form-control-sm"
                           placeholder="Catatan admin"
                           value="<?= htmlspecialchars($row['catatan_admin'] ?? ''); ?>">

                    <button type="submit"
                            name="aksi"
                            value="selesai"
                            class="btn btn-success btn-sm"
                            <?= $stokReward <= 0 ? 'disabled' : ''; ?>>
                      Selesai
                    </button>

                    <button type="submit"
                            name="aksi"
                            value="tolak"
                            class="btn btn-danger btn-sm">
                      Tolak
                    </button>
                  </form>

                  <?php if ($stokReward <= 0): ?>
                    <small class="text-danger d-block mt-1">
                      Stok habis — tidak bisa disetujui sebelum stok ditambah.
                    </small>
                  <?php endif; ?>

                <?php else: ?>
                  <span class="text-muted small d-block">
                    <?= htmlspecialchars($row['catatan_admin'] ?: 'Reward telah diproses.'); ?>
                  </span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="9" class="text-center">Belum ada permintaan reward.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
