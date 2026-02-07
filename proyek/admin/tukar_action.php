<?php
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/koneksi_admin.php';

$id     = (int)($_POST['id'] ?? 0);
$aksi   = $_POST['aksi'] ?? '';
$alasan = trim($_POST['alasan_admin'] ?? '');

if (!$id || !in_array($aksi, ['TERIMA', 'TOLAK'], true)) {
    header("Location: tukar_list.php");
    exit;
}

$conn->begin_transaction();

try {
    // ambil dan kunci permintaan_tukar
    $stmt = $conn->prepare("
        SELECT id, user_id, jenis_sampah, jumlah, satuan, koin_estimasi, status
        FROM permintaan_tukar
        WHERE id = ?
        FOR UPDATE
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $req = $stmt->get_result()->fetch_assoc();

    if (!$req) {
        throw new Exception("Permintaan tidak ditemukan.");
    }
    if (($req['status'] ?? '') !== 'Pending') {
        throw new Exception("Permintaan sudah diproses.");
    }

    if ($aksi === 'TOLAK') {
        $stmt = $conn->prepare("
            UPDATE permintaan_tukar
            SET status = 'Ditolak', alasan_admin = ?
            WHERE id = ?
        ");
        $stmt->bind_param("si", $alasan, $id);
        $stmt->execute();

        $conn->commit();
        header("Location: tukar_list.php");
        exit;
    }

    // TERIMA → tambah koin + progres + transaksi
    $user_id = (int)$req['user_id'];
    $koin    = (int)$req['koin_estimasi'];
    $jenis   = $req['jenis_sampah'];
    $jumlah  = (float)$req['jumlah'];
    $satuan  = $req['satuan'];

    if ($user_id <= 0 || $koin <= 0) {
        throw new Exception("Data permintaan tidak valid.");
    }

    // pastikan baris data_pengguna ada
    $conn->query("
        INSERT IGNORE INTO data_pengguna
        (user_id, total_koin, sampah_terkumpul_kg, minyak_terdaur_liter, status_member, tanggal_join)
        VALUES ($user_id, 0, 0, 0, 'Bronze', NOW())
    ");

    // + total_koin akumulatif
    $stmt = $conn->prepare("
        UPDATE data_pengguna
        SET total_koin = total_koin + ?
        WHERE user_id = ?
    ");
    $stmt->bind_param("ii", $koin, $user_id);
    $stmt->execute();

    // + saldo aktif di users
    $stmt = $conn->prepare("
        UPDATE users
        SET koin = koin + ?
        WHERE id = ?
    ");
    $stmt->bind_param("ii", $koin, $user_id);
    $stmt->execute();

    // update progres sampah/minyak
    if ($jumlah > 0) {
        if (stripos($jenis, 'minyak') !== false) {
            $stmt = $conn->prepare("
                UPDATE data_pengguna
                SET minyak_terdaur_liter = minyak_terdaur_liter + ?
                WHERE user_id = ?
            ");
            $stmt->bind_param("di", $jumlah, $user_id);
            $stmt->execute();
        } else {
            $stmt = $conn->prepare("
                UPDATE data_pengguna
                SET sampah_terkumpul_kg = sampah_terkumpul_kg + ?
                WHERE user_id = ?
            ");
            $stmt->bind_param("di", $jumlah, $user_id);
            $stmt->execute();
        }
    }

    // catat transaksi
    $deskripsi = "Tukar Sampah: {$jenis} ({$jumlah}{$satuan})";
    $jenis_transaksi = 'Tukar Sampah';

    $stmt = $conn->prepare("
        INSERT INTO transaksi (user_id, jenis_transaksi, deskripsi, jumlah_koin, tanggal_transaksi)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->bind_param("issi", $user_id, $jenis_transaksi, $deskripsi, $koin);
    $stmt->execute();

    // update status permintaan_tukar
    $stmt = $conn->prepare("
        UPDATE permintaan_tukar
        SET status = 'Diterima', alasan_admin = ?
        WHERE id = ?
    ");
    $stmt->bind_param("si", $alasan, $id);
    $stmt->execute();

    $conn->commit();
    header("Location: tukar_list.php");
    exit;

} catch (Throwable $e) {
    $conn->rollback();
    die("Gagal memproses: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
