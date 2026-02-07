<?php
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/koneksi_admin.php';

$res = $conn->query("SELECT * FROM artikel ORDER BY id DESC");

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/sidebar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Kelola Artikel</h3>
  <a class="btn btn-dark" href="artikel_tambah.php">+ Tambah Artikel</a>
</div>

<div class="card">
  <div class="card-body table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Judul</th>
          <th>Slug</th>
          <th>Kategori</th>
          <th>Gambar</th>
          <th>Tgl Publikasi</th>
          <th width="170">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while($a = $res->fetch_assoc()): ?>
        <tr>
          <td><?= (int)$a['id'] ?></td>
          <td><?= e($a['judul']) ?></td>
          <td><?= e($a['slug']) ?></td>
          <td><?= e($a['kategori']) ?></td>
          <td>
            <?php if(!empty($a['gambar'])): ?>
              <img src="../<?= e($a['gambar']) ?>" style="height:50px;border-radius:8px;">
            <?php else: ?>
              <span class="text-muted">-</span>
            <?php endif; ?>
          </td>
          <td><?= e($a['tanggal_publikasi']) ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="artikel_edit.php?id=<?= (int)$a['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" onclick="return confirm('Hapus artikel ini?')"
               href="artikel_hapus.php?id=<?= (int)$a['id'] ?>">Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
