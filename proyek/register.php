<?php
session_start();
include 'koneksi.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/phpmailer/phpmailer/src/Exception.php';
require __DIR__ . '/phpmailer/phpmailer/src/PHPMailer.php';
require __DIR__ . '/phpmailer/phpmailer/src/SMTP.php';

$pesan_error  = "";
$pesan_sukses = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email      = trim($_POST['email']);
    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']);
    $konfirmasi = trim($_POST['konfirmasi']);

    
    if (empty($email) || empty($username) || empty($password) || empty($konfirmasi)) {
        $pesan_error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan_error = "Format email tidak valid.";
    } elseif ($password !== $konfirmasi) {
        $pesan_error = "Konfirmasi password tidak cocok.";
    } else {
        
        $cek = $koneksi->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $cek->bind_param("ss", $email, $username);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $pesan_error = "Email atau Username sudah terdaftar.";
        } else {

            $koneksi->begin_transaction();

            try {
                
                $password_simpan = password_hash($password, PASSWORD_BCRYPT);

                
                $verify_token = bin2hex(random_bytes(32));

                
                $stmt = $koneksi->prepare("
                    INSERT INTO users (email, username, password, koin, email_verified, verify_token) 
                    VALUES (?, ?, ?, 0, 0, ?)
                ");
                $stmt->bind_param("ssss", $email, $username, $password_simpan, $verify_token);

                if (!$stmt->execute()) {
                    throw new Exception("Gagal menyimpan data user.");
                }

                $user_id_baru = $stmt->insert_id;

                
                $stmt2 = $koneksi->prepare("
                    INSERT INTO data_pengguna 
                        (user_id, total_koin, sampah_terkumpul_kg, minyak_terdaur_liter, status_member, tanggal_join)
                    VALUES (?, 0, 0, 0, 'Bronze', NOW())
                ");
                $stmt2->bind_param("i", $user_id_baru);
                $stmt2->execute();

                $koneksi->commit();

                
                $baseUrl  = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
                $baseUrl .= "://".$_SERVER['HTTP_HOST'];
                $baseUrl .= rtrim(dirname($_SERVER['PHP_SELF']), '/\\');

                $verifikasi_link = $baseUrl . "/verify_email.php?token=" . $verify_token;

                $mail = new PHPMailer(true);

                try {
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'livora.system@gmail.com';
                    $mail->Password   = 'ukuu xrbt lwmo gghd'; 
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587;

                    $mail->setFrom('from@testwebsite.com', 'Livora System');
                    $mail->addAddress($email, $username);

                    $mail->isHTML(true);
                    $mail->Subject = 'Verifikasi Akun Livora';
                    $mail->Body    = "
                        Halo <b>$username</b>,<br><br>
                        Terima kasih sudah mendaftar di Livora.<br>
                        Klik link berikut untuk verifikasi akun Anda:<br>
                        <a href='$verifikasi_link'>$verifikasi_link</a><br><br>
                    ";

                    $mail->send();
                    $pesan_sukses = "Pendaftaran berhasil! Email verifikasi telah dikirim.";

                } catch (Exception $eMail) {
                    $pesan_error = "Akun berhasil dibuat tetapi email verifikasi gagal dikirim.";
                }

            } catch (Exception $e) {
                $koneksi->rollback();
                $pesan_error = "Terjadi kesalahan: " . $e->getMessage();
            }
        }
        $cek->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register - Livora</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
body { 
    background-color: #f7fff7; 
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Nunito', sans-serif; 
}
.register-container { 
    max-width: 420px;
    padding: 36px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 7px 25px rgba(0,0,0,0.1);
}
.toggle-password-icon {
    position: absolute;
    right: 12px;
    top: 54%;
    transform: translateY(-50%);
    font-size: 1.2rem;
    color: #666;
    cursor: pointer;
}
.toggle-password-icon:hover {
    color: #198754;
}
</style>
</head>
<body>

<div class="register-container">
    <h3 class="text-center fw-bold mb-3">Buat Akun <span class="text-success">Livora</span></h3>

    <?php if ($pesan_error): ?>
        <div class="alert alert-danger"><?= $pesan_error ?></div>
    <?php elseif ($pesan_sukses): ?>
        <div class="alert alert-success"><?= $pesan_sukses ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-2">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Password</label>
            <div class="position-relative">
                <input type="password" name="password" id="passwordInput" class="form-control pe-5" required>
                <i class="bi bi-eye-slash toggle-password-icon" id="togglePasswordIcon"></i>
            </div>
        </div>

        <div class="mb-3">
            <label>Konfirmasi Password</label>
            <div class="position-relative">
                <input type="password" name="konfirmasi" id="confirmPasswordInput" class="form-control pe-5" required>
                <i class="bi bi-eye-slash toggle-password-icon" id="toggleConfirmPasswordIcon"></i>
            </div>
        </div>

        <button class="btn btn-success w-100">Daftar</button>
        <p class="text-center mt-3 mb-0">
            Sudah punya akun? <a href="login.php" class="text-success">Login</a>
        </p>
    </form>
</div>

<script>
function setupTogglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);

    icon.addEventListener('click', () => {
        const isPass = input.type === "password";
        input.type = isPass ? "text" : "password";
        icon.classList.toggle("bi-eye", !isPass);
        icon.classList.toggle("bi-eye-slash", isPass);
    });
}

setupTogglePassword("passwordInput", "togglePasswordIcon");
setupTogglePassword("confirmPasswordInput", "toggleConfirmPasswordIcon");
</script>

</body>
</html>
