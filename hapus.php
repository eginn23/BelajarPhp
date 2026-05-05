<?php
require_once "koneksi.php";

$Id = $_GET['Id'];

mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE Id='$Id'");

header("Location: proses.php");
?>