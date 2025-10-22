<?php
// File: datasheet.php - Koneksi database pusat
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "user20236033";

// Buat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $dbname);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($koneksi, "utf8");

// Fungsi untuk keamanan
function bersihkan_input($data) {
    global $koneksi;
    return mysqli_real_escape_string($koneksi, htmlspecialchars(strip_tags(trim($data))));
}
?>