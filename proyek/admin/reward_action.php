<?php
require_once 'auth_admin.php';
require_once 'koneksi_admin.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: reward_list.php');
    exit;
}

$permintaan_id  = isset($_POST['permintaan_id']) ? (int)$_POST['permintaan_id'] : 0;
$aksi           = $_POST['aksi'] ?? '';
$catatan_admin  = trim($_POST['catatan_admin'] ?? '');

if ($permintaan_id <= 0 || ($aksi !== 'selesai' && $aksi !== 'tolak')) {
    header('Location: reward_list.php?type=error&msg=' . urlencode('Data tidak valid.'));
    exit;
}


$sql = "
    SELECT pr.*,
           u.koin AS koin_user,
           u.username,
           r.nama_reward,
           r.stok AS stok_reward
    FROM permintaan_reward pr
    JOIN users u      ON pr.user_id   = u.id
    JOIN reward_list r ON pr.reward_id = r.id
    WHERE pr.id = ? AND pr.status = 'Pending'
";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $permintaan_id);
$stmt->execute();
$result = $stmt->get_result();
$permintaan = $result->fetch_assoc();

if (!$permintaan) {
    header('Location: reward_list.php?type=error&msg=' . urlencode('Permintaan reward tidak ditemukan atau sudah diproses.'));
    exit;
}

$user_id        = (int)$permintaan['user_id'];
$reward_id      = (int)$permintaan['reward_id'];
$koin_terpakai  = (int)$permintaan['koin_terpakai'];
$nama_reward    = $permintaan['nama_reward'];
$stok_reward    = (int)$permintaan['stok_reward'];

if ($aksi === 'tolak') {
    
    if ($catatan_admin === '') {
        $catatan_admin = 'Permintaan reward ditolak oleh admin.';
    }

    $update = $conn->prepare("
        UPDATE permintaan_reward
        SET status = 'Ditolak', catatan_admin = ?
        WHERE id = ?
    ");
    $update->bind_param('si', $catatan_admin, $permintaan_id);
    $update->execute();

    header('Location: reward_list.php?type=success&msg=' . urlencode('Permintaan reward berhasil ditolak.'));
    exit;
}


if ($stok_reward <= 0) {
    header('Location: reward_list.php?type=error&msg=' . urlencode('Stok reward ini sudah habis, tidak bisa diproses.'));
    exit;
}

$conn->begin_transaction();

try {
    $sqlUpdateStok = "
        UPDATE reward_list
        SET stok = stok - 1
        WHERE id = ? AND stok > 0
    ";
    $stmtStok = $conn->prepare($sqlUpdateStok);
    $stmtStok->bind_param('i', $reward_id);
    $stmtStok->execute();

    if ($stmtStok->affected_rows === 0) {
        $conn->rollback();
        header('Location: reward_list.php?type=error&msg=' . urlencode('Stok reward sudah habis atau gagal diupdate.'));
        exit;
    }

    
    $sqlUpdateKoin = "
        UPDATE users
        SET koin = koin - ?
        WHERE id = ? AND koin >= ?
    ";
    $stmtKoin = $conn->prepare($sqlUpdateKoin);
    $stmtKoin->bind_param('iii', $koin_terpakai, $user_id, $koin_terpakai);
    $stmtKoin->execute();

    if ($stmtKoin->affected_rows === 0) {
        $conn->rollback();
        header('Location: reward_list.php?type=error&msg=' . urlencode('Koin user tidak mencukupi untuk dipotong.'));
        exit;
    }

    
    $jenis_transaksi = 'Redeem';
    $deskripsi       = 'Redeem: ' . $nama_reward;
    $jumlah_koin     = -$koin_terpakai;

    $sqlTrans = "
        INSERT INTO transaksi (user_id, jenis_transaksi, deskripsi, jumlah_koin, tanggal_transaksi)
        VALUES (?, ?, ?, ?, NOW())
    ";
    $stmtTrans = $conn->prepare($sqlTrans);
    $stmtTrans->bind_param('issi', $user_id, $jenis_transaksi, $deskripsi, $jumlah_koin);
    $stmtTrans->execute();


    if ($catatan_admin === '') {
        $catatan_admin = 'Reward telah diproses.';
    }

    $sqlUpdateReq = "
        UPDATE permintaan_reward
        SET status = 'Selesai', catatan_admin = ?
        WHERE id = ?
    ";
    $stmtReq = $conn->prepare($sqlUpdateReq);
    $stmtReq->bind_param('si', $catatan_admin, $permintaan_id);
    $stmtReq->execute();

    $conn->commit();

    header('Location: reward_list.php?type=success&msg=' . urlencode('Reward berhasil diproses, stok berkurang, dan koin user telah dikurangi.'));
    exit;

} catch (Exception $e) {
    $conn->rollback();
    header('Location: reward_list.php?type=error&msg=' . urlencode('Terjadi kesalahan: ' . $e->getMessage()));
    exit;
}
