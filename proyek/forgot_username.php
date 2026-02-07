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
        $stmt = $koneksi->prepare("SELECT username FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($username);
        $found = $stmt->fetch();
        $stmt->close();

       
        $pesan = "Jika email terdaftar, username Anda telah dikirim ke email tersebut.";

        if ($found && $username) {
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
                $mail->Subject = 'Username Akun Livora Anda';
                $mail->Body    = "Halo,<br><br>Username akun Livora Anda adalah: <b>{$username}</b><br><br>Salam hijau,<br>Livora";
                $mail->AltBody = "Username akun Livora Anda: {$username}";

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
<title>Lupa Username - Livora</title>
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
    <h3 class="text-center mb-3">Lupa <span class="text-success">Username</span></h3>

    <?php if ($pesan): ?>
        <div class="alert alert-info"><?php echo $pesan; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Masukkan Email yang Terdaftar</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Kirim Username</button>
        <p class="text-center mt-3 mb-0">
            Kembali ke <a href="login.php" class="text-success">Login</a>
        </p>
    </form>
</div>
</body>
</html>
