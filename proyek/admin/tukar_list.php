<?php
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/koneksi_admin.php';

// Ambil data permintaan_tukar + info user + info nilai_tukar (satuan & jenis)
$sql = "
    SELECT pt.id,
           pt.user_id,
           u.username,
           nt.jenis_sampah,
           pt.jumlah,
           nt.satuan,              -- satuan dari tabel nilai_tukar (Kg / Liter)
           pt.koin_estimasi,
           pt.tanggal_pengajuan,
           pt.status
    FROM permintaan_tukar pt
    JOIN users u        ON pt.user_id       = u.id
    JOIN nilai_tukar nt ON pt.nilai_tukar_id = nt.id
    ORDER BY pt.id DESC
";

$res = $conn->query($sql);

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/sidebar.php';
?>
<h3 class="mb-3">Validasi Tukar Sampah → Koin</h3>

<div class="card">
  <div class="card-body table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>User</th>
          <th>Jenis</th>
          <th>Jumlah</th>
          <th>Satuan</th>
          <th>Koin Estimasi</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th width="280">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($res && $res->num_rows > 0): ?>
          <?php while($r = $res->fetch_assoc()):
            $status = $r['status'] ?? '';
          ?>
          <tr>
            <td><?= (int)$r['id']; ?></td>

            <!-- user_id + username -->
            <td>
              <?= (int)$r['user_id']; ?> - 
              <?= e($r['username']); ?>
            </td>

            <td><?= e($r['jenis_sampah']); ?></td>
            <td><?= e($r['jumlah']); ?></td>

            <!-- Satuan dari nilai_tukar (Kg / Liter) -->
            <td><?= e($r['satuan']); ?></td>

            <td><?= (int)$r['koin_estimasi']; ?></td>
            <td><?= e($r['tanggal_pengajuan']); ?></td>
            <td><?= e($status); ?></td>

            <td>
              <?php if ($status === 'Pending'): ?>
                <form class="d-flex gap-2" method="post" action="tukar_action.php">
                  <input type="hidden" name="id" value="<?= (int)$r['id']; ?>">
                  <input class="form-control form-control-sm"
                         name="alasan_admin"
                         placeholder="Catatan admin (opsional)">
                  <button class="btn btn-sm btn-success" name="aksi" value="TERIMA">
                    Terima
                  </button>
                  <button class="btn btn-sm btn-danger" name="aksi" value="TOLAK">
                    Tolak
                  </button>
                </form>
              <?php else: ?>
                <span class="text-muted small">Tidak bisa diubah</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="9" class="text-center">Belum ada permintaan tukar.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
