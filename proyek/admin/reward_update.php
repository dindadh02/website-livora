<?php
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/koneksi_admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: reward_manage.php');
    exit;
}

$id          = (int)($_POST['id'] ?? 0);
$nama        = trim($_POST['nama_reward'] ?? '');
$harga_koin  = (int)($_POST['koin_harga'] ?? 0);
$kategori    = trim($_POST['kategori'] ?? '');
$stok        = (int)($_POST['stok'] ?? 0);
$deskripsi   = trim($_POST['deskripsi'] ?? '');

if ($id <= 0 || $nama === '' || $harga_koin <= 0) {
    header('Location: reward_manage.php?type=error&msg=' . urlencode('Data tidak lengkap.'));
    exit;
}


$stmtOld = $conn->prepare("SELECT gambar FROM reward_list WHERE id = ?");
$stmtOld->bind_param('i', $id);
$stmtOld->execute();
$old = $stmtOld->get_result()->fetch_assoc();
$gambar_lama = $old['gambar'] ?? null;


$gambar_path = $gambar_lama;

if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $tmp  = $_FILES['gambar']['tmp_name'];
    $name = basename($_FILES['gambar']['name']);

    $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif','webp'];

    if (in_array($ext, $allowed)) {
        $newName = 'reward_' . $id . '_' . time() . '.' . $ext;
        $destRel = 'assets/img/' . $newName;   
        $destAbs = __DIR__ . '/../' . $destRel;

        if (move_uploaded_file($tmp, $destAbs)) {
            $gambar_path = $destRel;
        }
    }
}

$sql = "
    UPDATE reward_list
    SET nama_reward = ?, deskripsi = ?, koin_harga = ?, stok = ?, kategori = ?, gambar = ?
    WHERE id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param(
    'ssisssi',
    $nama,
    $deskripsi,
    $harga_koin,
    $stok,
    $kategori,
    $gambar_path,
    $id
);

if ($stmt->execute()) {
    header('Location: reward_manage.php?type=success&msg=' . urlencode('Reward berhasil diupdate.'));
} else {
    header('Location: reward_manage.php?type=error&msg=' . urlencode('Gagal mengupdate reward.'));
}
exit;
