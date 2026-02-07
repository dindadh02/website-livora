<?php
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/koneksi_admin.php';

function make_slug($text){
  $text = strtolower(trim($text));
  $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
  $text = preg_replace('/\s+/', '-', $text);
  return trim($text, '-');
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM artikel WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$artikel = $stmt->get_result()->fetch_assoc();
if(!$artikel) die("Artikel tidak ditemukan.");

$error=""; $sukses="";

if($_SERVER['REQUEST_METHOD']==='POST'){
  $judul = trim($_POST['judul'] ?? '');
  $kategori = trim($_POST['kategori'] ?? '');
  $deskripsi = trim($_POST['deskripsi_singkat'] ?? '');
  $konten = trim($_POST['konten_lengkap'] ?? '');
  $tanggal = $_POST['tanggal_publikasi'] ?? $artikel['tanggal_publikasi'];

  if($judul==="" || $kategori==="" || $deskripsi==="" || $konten===""){
    $error="Semua field wajib diisi.";
  } else {
    $slug = make_slug($judul);
    $pathDb = $artikel['gambar'];


    if(!empty($_FILES['gambar']['name'])){
      $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
      $allow = ['jpg','jpeg','png','webp'];
      if(!in_array($ext,$allow)) $error="Format gambar harus jpg/jpeg/png/webp.";
      else{
        $filename = "artikel_".time()."_".rand(1000,9999).".".$ext;
        $targetDir = __DIR__ . "/../assets/img/artikel/";
        if(!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $target = $targetDir.$filename;
        if(!move_uploaded_file($_FILES['gambar']['tmp_name'],$target)) $error="Upload gambar baru gagal.";
        else{
          if(!empty($pathDb) && str_starts_with($pathDb, "assets/img/artikel/")){
            $oldPath = __DIR__ . "/../" . $pathDb;
            if(file_exists($oldPath)) unlink($oldPath);
          }
          $pathDb = "assets/img/artikel/".$filename;
        }
      }
    }

    if($error===""){
      $stmt = $conn->prepare("UPDATE artikel SET judul=?, slug=?, deskripsi_singkat=?, konten_lengkap=?, kategori=?, gambar=?, tanggal_publikasi=? WHERE id=?");
      $stmt->bind_param("sssssssi",$judul,$slug,$deskripsi,$konten,$kategori,$pathDb,$tanggal,$id);
      $stmt->execute();

      // refresh
      $stmt = $conn->prepare("SELECT * FROM artikel WHERE id=?");
      $stmt->bind_param("i",$id);
      $stmt->execute();
      $artikel = $stmt->get_result()->fetch_assoc();

      $sukses="Artikel berhasil diupdate.";
    }
  }
}

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/sidebar.php';
?>
<h3 class="mb-3">Edit Artikel</h3>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if($sukses): ?><div class="alert alert-success"><?= e($sukses) ?></div><?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Judul</label>
        <input class="form-control" name="judul" required value="<?= e($artikel['judul']) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <input class="form-control" name="kategori" required value="<?= e($artikel['kategori']) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi Singkat</label>
        <textarea class="form-control" name="deskripsi_singkat" rows="3" required><?= e($artikel['deskripsi_singkat']) ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Konten Lengkap</label>
        <textarea class="form-control" name="konten_lengkap" rows="7" required><?= e($artikel['konten_lengkap']) ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal Publikasi</label>
        <input class="form-control" type="date" name="tanggal_publikasi" value="<?= e($artikel['tanggal_publikasi']) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Gambar Saat Ini</label><br>
        <?php if(!empty($artikel['gambar'])): ?>
          <img src="../<?= e($artikel['gambar']) ?>" style="height:90px;border-radius:10px;">
          <div class="text-muted small mt-1"><?= e($artikel['gambar']) ?></div>
        <?php else: ?>
          <span class="text-muted">Tidak ada</span>
        <?php endif; ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Update Gambar (opsional)</label>
        <input class="form-control" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
      </div>

      <button class="btn btn-dark">Update</button>
      <a class="btn btn-secondary" href="artikel_list.php">Kembali</a>
    </form>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
