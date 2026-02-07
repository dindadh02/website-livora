<?php

require_once __DIR__ . '/../koneksi.php';



if (!isset($conn) || !($conn instanceof mysqli)) {

    
    if (isset($koneksi) && $koneksi instanceof mysqli) {
        $conn = $koneksi;

    
    } elseif (isset($db) && $db instanceof mysqli) {
        $conn = $db;
    }
}


if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Koneksi DB tidak valid. Cek file koneksi.php: pastikan ada salah satu variabel \$conn / \$koneksi / \$db yang berisi objek mysqli.");
}


function e($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}
