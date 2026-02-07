<?php
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/koneksi_admin.php';

function make_slug($text){
  $text = strtolower(trim($text));
  $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
  $text = preg_replace('/\s+/', '-', $text);
  return trim($text, '-');
}

$error=""; $sukses="";

if($_SERVER['REQUEST_METHOD']==='POST'){
  $judul = trim($_POST['judul'] ?? '');
  $kategori = trim($_POST['kategori'] ?? '');
  $deskripsi = trim($_POST['deskripsi_singkat'] ?? '');
  $konten = trim($_POST['konten_lengkap'] ?? '');
  $tanggal = $_POST['tanggal_publikasi'] ?? date('Y-m-d');

  if($judul==="" || $kategori==="" || $deskripsi==="" || $konten===""){
    $error="Semua field wajib diisi (kecuali gambar).";
  } else {
    $slug = make_slug($judul);

    
    $pathDb = null;

    if(!empty($_FILES['gambar']['name'])){
      $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
      $allow = ['jpg','jpeg','png','webp'];
      if(!in_array($ext,$allow)) $error="Format gambar harus jpg/jpeg/png/webp.";
      else{
        $filename = "artikel_".time()."_".rand(1000,9999).".".$ext;
        $targetDir = __DIR__ . "/../assets/img/artikel/";
        if(!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $target = $targetDir.$filename;
        if(!move_uploaded_file($_FILES['gambar']['tmp_name'],$target)) $error="Upload gambar gagal.";
        else $pathDb = "assets/img/artikel/".$filename;
      }
    }

    if($error===""){
      $stmt = $conn->prepare("INSERT INTO artikel (judul, slug, deskripsi_singkat, konten_lengkap, kategori, gambar, tanggal_publikasi)
                              VALUES (?,?,?,?,?,?,?)");
      $stmt->bind_param("sssssss",$judul,$slug,$deskripsi,$konten,$kategori,$pathDb,$tanggal);
      $stmt->execute();
      $sukses="Artikel berhasil ditambahkan.";
    }
  }
}

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/sidebar.php';
?>
<h3 class="mb-3">Tambah Artikel</h3>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if($sukses): ?><div class="alert alert-success"><?= e($sukses) ?></div><?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Judul</label>
        <input class="form-control" name="judul" required value="<?= e($_POST['judul'] ?? '') ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <input class="form-control" name="kategori" required value="<?= e($_POST['kategori'] ?? '') ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi Singkat</label>
        <textarea class="form-control" name="deskripsi_singkat" rows="3" required><?= e($_POST['deskripsi_singkat'] ?? '') ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Konten Lengkap</label>
        <textarea class="form-control" name="konten_lengkap" rows="7" required><?= e($_POST['konten_lengkap'] ?? '') ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal Publikasi</label>
        <input class="form-control" type="date" name="tanggal_publikasi" value="<?= e($_POST['tanggal_publikasi'] ?? date('Y-m-d')) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Gambar (opsional)</label>
        <input class="form-control" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
      </div>

      <button class="btn btn-dark">Simpan</button>
      <a class="btn btn-secondary" href="artikel_list.php">Kembali</a>
    </form>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
