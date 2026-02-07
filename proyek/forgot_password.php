<?php
session_start();
include 'koneksi.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/phpmailer/phpmailer/src/Exception.php';
require __DIR__ . '/phpmailer/phpmailer/src/PHPMailer.php';
require __DIR__ . '/phpmailer/phpmailer/src/SMTP.php';

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";
    } else {
        $stmt = $koneksi->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($user_id);
        $found = $stmt->fetch();
        $stmt->close();

        $pesan = "Jika email terdaftar, link reset password telah dikirim ke email tersebut.";

        if ($found && $user_id) {
            $token   = bin2hex(random_bytes(32));
            $expired = date('Y-m-d H:i:s', time() + 3600); // 1 jam

            $stmt2 = $koneksi->prepare("UPDATE users SET reset_token = ?, reset_expired = ? WHERE id = ?");
            $stmt2->bind_param("ssi", $token, $expired, $user_id);
            $stmt2->execute();
            $stmt2->close();

            $baseUrl  = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
            $baseUrl .= "://".$_SERVER['HTTP_HOST'];
            $baseUrl .= rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
            $reset_link = $baseUrl . "/reset_password.php?token=" . $token;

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
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Reset Password Akun Livora';
                $mail->Body    = "
                    Halo,<br><br>
                    Kami menerima permintaan untuk mengubah password akun Livora Anda.<br>
                    Silakan klik link berikut untuk mengatur password baru (berlaku 1 jam):<br>
                    <a href='$reset_link'>$reset_link</a><br><br>
                    Jika Anda tidak merasa meminta reset, abaikan email ini.
                ";
                $mail->AltBody = "Silakan buka link berikut untuk reset password (berlaku 1 jam):\n$reset_link\n";

                $mail->send();
            } catch (Exception $e) {
                
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lupa Password - Livora</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&family=Nunito:wght@400&display=swap" rel="stylesheet">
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
</style>
</head>
<body>
<div class="container-box">
    <h3 class="text-center mb-3">Lupa <span class="text-success">Password</span></h3>

    <?php if ($pesan): ?>
        <div class="alert alert-info"><?php echo $pesan; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Masukkan Email yang Terdaftar</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Kirim Link Reset</button>
        <p class="text-center mt-3 mb-0">
            Kembali ke <a href="login.php" class="text-success">Login</a>
        </p>
    </form>
</div>
</body>
</html>
