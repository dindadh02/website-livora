<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id        = (int)$_SESSION['user_id'];
$nilai_tukar_id = (int)($_POST['nilai_tukar_id'] ?? 0);
$koin_per       = (float)($_POST['koin_per_satuan'] ?? 0);
$jumlah         = (float)($_POST['jumlah'] ?? 0);

if ($nilai_tukar_id <= 0 || $koin_per <= 0 || $jumlah <= 0) {
    header("Location: sistem_koin.php?status=error&msg=Input+tukar+sampah+tidak+valid");
    exit;
}


$sql = "SELECT jenis_sampah, satuan, koin_per_satuan
        FROM nilai_tukar
        WHERE id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $nilai_tukar_id);
$stmt->execute();
$nilai = $stmt->get_result()->fetch_assoc();

if (!$nilai) {
    header("Location: sistem_koin.php?status=error&msg=Nilai+tukar+tidak+ditemukan");
    exit;
}

$jenis_sampah = $nilai['jenis_sampah'];
$satuan       = $nilai['satuan'];
$koin_per     = (float)$nilai['koin_per_satuan'];

$koin_estimasi = (int)round($jumlah * $koin_per);

$sqlInsert = "
    INSERT INTO permintaan_tukar
    (user_id, nilai_tukar_id, jenis_sampah, jumlah, satuan, koin_estimasi, tanggal_pengajuan, status, alasan_admin)
    VALUES (?, ?, ?, ?, ?, ?, NOW(), 'Pending', NULL)
";
$stmt = $koneksi->prepare($sqlInsert);
$stmt->bind_param("iissdi", $user_id, $nilai_tukar_id, $jenis_sampah, $jumlah, $satuan, $koin_estimasi);

if ($stmt->execute()) {
    header("Location: sistem_koin.php?status=success");
} else {
    header("Location: sistem_koin.php?status=error&msg=Gagal+menyimpan+permintaan");
}
exit;
