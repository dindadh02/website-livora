<?php 

require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/koneksi_admin.php'; 


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'], $_POST['id'])) {
    $aksi = $_POST['aksi'];
    $id   = (int) $_POST['id'];

    if ($aksi === 'baca') {
        $stmt = $conn->prepare("UPDATE pesan_kontak SET status_baca = 'Dibaca' WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    
    header('Location: kontak_list.php');
    exit;
}


$status_filter = $_GET['status'] ?? 'all';

$sql = "SELECT * FROM pesan_kontak";
if ($status_filter === 'unread') {
    $sql .= " WHERE status_baca = 'Belum Dibaca'";
}
$sql .= " ORDER BY tanggal_kirim DESC";

$result = $conn->query($sql);

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/sidebar.php';
?>

<h3 class="mb-3">Pesan Kontak Pengguna</h3>

<div class="mb-3">
    <a href="kontak_list.php"
       class="btn btn-outline-secondary btn-sm <?= ($status_filter === 'all') ? 'active' : ''; ?>">
        Semua
    </a>
    <a href="kontak_list.php?status=unread"
       class="btn btn-outline-primary btn-sm <?= ($status_filter === 'unread') ? 'active' : ''; ?>">
        Belum Dibaca
    </a>
</div>

<div class="card">
  <div class="card-body table-responsive">
    <table class="table table-striped table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No.telp</th>
                <th>Subjek</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Pesan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php
                        
                        $status_baca = $row['status_baca'] ?? 'Belum Dibaca';
                    ?>
                    <tr <?= ($status_baca === 'Belum Dibaca') ? 'style="font-weight:bold;"' : ''; ?>>
                        <td><?= (int)$row['id']; ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['telepon']); ?></td>
                        <td><?= htmlspecialchars($row['subjek']); ?></td>
                        <td><?= htmlspecialchars($row['tanggal_kirim']); ?></td>
                        <td><?= htmlspecialchars($status_baca); ?></td>
                        <td style="max-width: 280px;">
                            <details>
                                <summary>Lihat</summary>
                                <div class="mt-1 small">
                                    <?= nl2br(htmlspecialchars($row['pesan'])); ?>
                                </div>
                            </details>
                        </td>
                        <td>
                            <?php if ($status_baca === 'Belum Dibaca'): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="id" value="<?= (int)$row['id']; ?>">
                                    <button type="submit" name="aksi" value="baca" class="btn btn-sm btn-success">
                                        Tandai Dibaca
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted small">Sudah dibaca</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="text-center text-muted">
                        Belum ada pesan yang dikirim pengguna.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
