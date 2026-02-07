<?php
session_start();
include 'koneksi.php';

$token = $_GET['token'] ?? '';
$valid = false;
$pesan_error = "";
$pesan_sukses = "";


if ($token) {
    $stmt = $koneksi->prepare("
        SELECT id, reset_expired 
        FROM users 
        WHERE reset_token = ?
    ");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->bind_result($user_id, $reset_expired);
    if ($stmt->fetch()) {
        if ($reset_expired && strtotime($reset_expired) >= time()) {
            $valid = true;
        } else {
            $pesan_error = "Link reset password sudah kedaluwarsa.";
        }
    } else {
        $pesan_error = "Token reset password tidak valid.";
    }
    $stmt->close();
} else {
    $pesan_error = "Token tidak ditemukan.";
}

if ($valid && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $password   = trim($_POST['password']);
    $konfirmasi = trim($_POST['konfirmasi']);

    if (empty($password) || empty($konfirmasi)) {
        $pesan_error = "Password dan konfirmasi wajib diisi.";
    } elseif ($password !== $konfirmasi) {
        $pesan_error = "Konfirmasi password tidak cocok.";
    } else {
        $hash_baru = password_hash($password, PASSWORD_DEFAULT);

        $stmt2 = $koneksi->prepare("
            UPDATE users 
            SET password = ?, reset_token = NULL, reset_expired = NULL
            WHERE id = ?
        ");
        $stmt2->bind_param("si", $hash_baru, $user_id);
        if ($stmt2->execute()) {
            $pesan_sukses = "Password berhasil diubah. Silakan login dengan password baru.";
            $valid = false; 
        } else {
            $pesan_error = "Gagal mengubah password.";
        }
        $stmt2->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reset Password - Livora</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&family=Nunito:wght@400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
body { 
    background-color: #f7fff7; 
    display: flex; 
    justify-content: center; 
    align-items: center; 
    min-height: 100vh;
    font-family: 'Nunito', sans-serif; 
}
.container-box { 
    max-width: 420px; 
    padding: 32px; 
    background: #fff; 
    border-radius: 16px; 
    box-shadow: 0 7px 25px rgba(0,0,0,0.08); 
}
h3 {
    font-family: 'Poppins', sans-serif; 
    font-weight: 700;
}
.toggle-password-icon {
    position: absolute;
    right: 12px;
    top: 54%;
    transform: translateY(-50%);
    font-size: 1.2rem;
    color: #6c757d;
    cursor: pointer;
    padding: 4px;
}
.toggle-password-icon:hover {
    color: #198754;
}
</style>
</head>
<body>
<div class="container-box">
    <h3 class="text-center mb-3">Reset <span class="text-success">Password</span></h3>

    <?php if ($pesan_error): ?>
        <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
    <?php endif; ?>
    <?php if ($pesan_sukses): ?>
        <div class="alert alert-success"><?php echo $pesan_sukses; ?></div>
        <p class="text-center mt-3 mb-0">
            <a href="login.php" class="btn btn-success w-100">Ke Halaman Login</a>
        </p>
    <?php endif; ?>

    <?php if ($valid): ?>
    <form method="POST">
        <div class="mb-2">
            <label class="form-label">Password Baru</label>
            <div class="position-relative">
                <input type="password" name="password" id="passwordInput" class="form-control pe-5" required>
                <i class="bi bi-eye-slash toggle-password-icon" id="togglePasswordIcon"></i>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Konfirmasi Password Baru</label>
            <div class="position-relative">
                <input type="password" name="konfirmasi" id="confirmPasswordInput" class="form-control pe-5" required>
                <i class="bi bi-eye-slash toggle-password-icon" id="toggleConfirmPasswordIcon"></i>
            </div>
        </div>
        <button type="submit" class="btn btn-success w-100">Simpan Password Baru</button>
    </form>
    <?php endif; ?>

    <p class="text-center mt-3 mb-0">
        Kembali ke <a href="login.php" class="text-success">Login</a>
    </p>
</div>

<script>
function setupTogglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (!input || !icon) return;
    icon.addEventListener('click', function () {
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        icon.classList.toggle('bi-eye', !isPassword);
        icon.classList.toggle('bi-eye-slash', isPassword);
    });
}
document.addEventListener('DOMContentLoaded', function () {
    setupTogglePassword('passwordInput', 'togglePasswordIcon');
    setupTogglePassword('confirmPasswordInput', 'toggleConfirmPasswordIcon');
});
</script>
</body>
</html>
