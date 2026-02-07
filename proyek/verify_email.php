<?php
include 'koneksi.php';

$token = $_GET['token'] ?? '';

if ($token == '') {
    die("Token tidak valid.");
}


$stmt = $koneksi->prepare("SELECT id FROM users WHERE verify_token = ? AND email_verified = 0");
$stmt->bind_param("s", $token);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "Token tidak valid atau sudah digunakan.";
    exit;
}

$user = $res->fetch_assoc();
$user_id = $user['id'];

$update = $koneksi->prepare("
    UPDATE users 
    SET email_verified = 1, verify_token = NULL
    WHERE id = ?
");
$update->bind_param("i", $user_id);
$update->execute();

echo "Email berhasil diverifikasi. Silakan <a href='login.php'>login</a>.";
