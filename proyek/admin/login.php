<?php
session_start();
require_once __DIR__ . '/koneksi_admin.php';

if (!empty($_SESSION['admin_login'])) {
  header("Location: dashboard.php"); exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $identity = trim($_POST['identity'] ?? ''); 
  $password = trim($_POST['password'] ?? '');

  if ($identity === "" || $password === "") {
    $error = "Username/Email dan password wajib diisi.";
  } else {
    $stmt = $conn->prepare("SELECT id_admin, username, email, password_hash FROM admins WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $identity, $identity);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if (!$admin) {
      $error = "Akun admin tidak terdaftar.";
    } elseif (!password_verify($password, $admin['password_hash'])) {
      $error = "Password salah.";
    } else {
      $_SESSION['admin_login'] = true;
      $_SESSION['admin_id'] = (int)$admin['id_admin'];
      $_SESSION['admin_username'] = $admin['username'];
      header("Location: dashboard.php"); exit;
    }
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-5">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h4 class="mb-3">Login Admin</h4>
          <?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label">Username / Email</label>
              <input class="form-control" name="identity" required value="<?= e($_POST['identity'] ?? '') ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input class="form-control" type="password" name="password" required>
            </div>
            <button class="btn btn-dark w-100">Masuk</button>
          </form>

          <div class="text-muted small mt-3">
            Tidak ada register. Hanya admin yang ada di tabel <b>admins</b> yang bisa masuk.
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
