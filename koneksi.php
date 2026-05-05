<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "mahasiswa";

$koneksi = mysqli_connect($host, $username, $password, $dbname);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// set charset
mysqli_set_charset($koneksi, "utf8");
?>