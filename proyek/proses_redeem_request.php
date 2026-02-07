<?php 
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id    = (int)$_SESSION['user_id'];
$id_hadiah  = (int)($_POST['id_hadiah'] ?? 0);


if ($id_hadiah <= 0) {
    header("Location: sistem_koin.php?status=error&msg=Data+reward+tidak+valid");
    exit;
}

$stmt = $koneksi->prepare("
    SELECT id, nama_reward, koin_harga, stok 
    FROM reward_list 
    WHERE id = ?
");
$stmt->bind_param("i", $id_hadiah);
$stmt->execute();
$reward = $stmt->get_result()->fetch_assoc();

if (!$reward) {
    header("Location: sistem_koin.php?status=error&msg=Reward+tidak+ditemukan");
    exit;
}

$harga_asli = (int)$reward['koin_harga'];
$stok       = (int)$reward['stok'];


if ($stok <= 0) {
    header("Location: sistem_koin.php?status=error&msg=Stok+reward+ini+sudah+habis");
    exit;
}


$stmt = $koneksi->prepare("SELECT koin FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$saldo = $user ? (int)$user['koin'] : 0;

if ($saldo < $harga_asli) {
    $kurang = $harga_asli - $saldo;
    header("Location: sistem_koin.php?status=error_koin&kurang={$kurang}");
    exit;
}


$stmt = $koneksi->prepare("
    INSERT INTO permintaan_reward
    (user_id, reward_id, koin_terpakai, tanggal_pengajuan, status, catatan_admin)
    VALUES (?, ?, ?, NOW(), 'Pending', NULL)
");
$stmt->bind_param("iii", $user_id, $id_hadiah, $harga_asli);

if ($stmt->execute()) {
    header("Location: sistem_koin.php?status=success_redeem");
} else {
    header("Location: sistem_koin.php?status=error&msg=Gagal+mengajukan+redeem");
}
exit;
