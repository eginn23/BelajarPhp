<?php
include "koneksi.php";
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $Nama  = $_POST['Nama'];
    $Email = $_POST['Email'];

    $sql = "INSERT INTO mahasiswa (Nama, Email) 
            VALUES ('$Nama', '$Email')";

    if (mysqli_query($koneksi, $sql)) {
        echo "<h3>Data berhasil ditambahkan!</h3>";
    } else {
        echo "Gagal";
    }
}

$result = mysqli_query($koneksi,
          "SELECT * FROM mahasiswa ORDER BY Id DESC");

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {

    echo "<tr>";
    echo "<td>".$row['Id']."</td>";
    echo "<td>".$row['Nama']."</td>";
    echo "<td>".$row['Email']."</td>";

    echo "<td>
            <a href='edit.php?Id=".$row['Id']."'>Edit</a> |
            <a href='hapus.php?Id=".$row['Id']."'>Hapus</a>
          </td>";

    echo "</tr>";
}

echo "</table>";

echo "<br><a href='form.php'>Tambah Lagi</a>";
echo "<br><a href='beranda.php'>Kembali ke Beranda</a>";
?>