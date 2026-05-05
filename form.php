<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Input</title>
</head>
<body>

<h2>Form Data</h2>

<form action="proses.php" method="POST">
    <label>Nama Lengkap:</label><br>
    <input type="text" name="Nama" placeholder="Masukkan nama..." required><br><br>

    <label>Email:</label><br>
    <input type="email" name="Email" placeholder="contoh@email.com" required><br><br>

    <button type="submit">Simpan Data</button>
</form>

<br>
<a href="beranda.php">Kembali ke Beranda</a>

</body>
</html>