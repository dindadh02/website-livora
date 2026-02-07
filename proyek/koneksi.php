<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ecoliving_db";

date_default_timezone_set('Asia/Jakarta');

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$koneksi->query("SET time_zone = '+07:00'");
?>
