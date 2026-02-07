<?php
session_start();
include 'koneksi.php';

$pesan_error = "";


if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $koneksi->prepare("
        SELECT id, username, password, koin, email_verified 
        FROM users 
        WHERE username = ?
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $username_db, $password_db, $koin_db, $email_verified);
        $stmt->fetch();

              
                $password_ok = false;

               
                $password_db_str = (string)$password_db;

                
                if (!empty($password_db_str) &&
                    strlen($password_db_str) >= 50 &&
                    strpos($password_db_str, '$2y$') === 0) {

                   
                    $password_ok = password_verify($password, $password_db_str);

                } else {
                    
                    $password_ok = ($password === $password_db_str);
                }


        if ($password_ok) {
            if ((int)$email_verified === 0) {
                $pesan_error = "Email Anda belum diverifikasi. Silakan cek email dan klik link verifikasi.";
            } else {
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id']       = $id;
                $_SESSION['username']      = $username_db;
                $_SESSION['koin']          = $koin_db;

                header("Location: index.php");
                exit();
            }
        } else {
            $pesan_error = "Password salah.";
        }
    } else {
        $pesan_error = "Username tidak ditemukan.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Livora</title>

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
h3 {
    font-family: 'Poppins', sans-serif; 
    font-weight: 700;
}
.login-container { 
    max-width: 420px; 
    padding: 36px; 
    background: #fff; 
    border-radius: 16px; 
    box-shadow: 0 7px 25px rgba(0,0,0,0.08); 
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
<div class="login-container">
    <h3 class="text-center fw-bold mb-3">Masuk <span class="text-success">Livora</span></h3>

    <?php if ($pesan_error): ?>
        <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">

      
        <div class="mb-2">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

       
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="position-relative">
                <input type="password" name="password" id="passwordInput" class="form-control pe-5" required>

             
                <i class="bi bi-eye-slash toggle-password-icon" id="togglePasswordIcon"></i>
            </div>
        </div>

        <button class="btn btn-success w-100 mt-1" type="submit">Login</button>

        <div class="d-flex justify-content-between mt-2 small">
            <a href="forgot_password.php" class="text-success">Lupa password?</a>
            <a href="forgot_username.php" class="text-success">Lupa username?</a>
        </div>

        <p class="text-center mt-3 mb-0">
            Belum punya akun? 
            <a href="register.php" class="text-success fw-bold">Daftar di sini</a>
        </p>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('passwordInput');
    const toggleIcon    = document.getElementById('togglePasswordIcon');

    toggleIcon.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';

        toggleIcon.classList.toggle('bi-eye', !isPassword);
        toggleIcon.classList.toggle('bi-eye-slash', isPassword);
    });
});
</script>

</body>
</html>
