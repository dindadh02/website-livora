<?php
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/koneksi_admin.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT gambar FROM artikel WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if($row){
  $pathDb = $row['gambar'] ?? '';
  if(!empty($pathDb) && str_starts_with($pathDb, "assets/img/artikel/")){
    $file = __DIR__ . "/../" . $pathDb;
    if(file_exists($file)) unlink($file);
  }

  $stmt = $conn->prepare("DELETE FROM artikel WHERE id=?");
  $stmt->bind_param("i",$id);
  $stmt->execute();
}

header("Location: artikel_list.php");
exit;
