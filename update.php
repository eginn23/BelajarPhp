<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $Id    = $_POST['Id'];
    $Nama  = htmlspecialchars(trim($_POST["Nama"]));
    $Email = htmlspecialchars(trim($_POST["Email"]));

    $sql = "UPDATE mahasiswa 
            SET Nama='$Nama', Email='$Email' 
            WHERE Id='$Id'";

    mysqli_query($koneksi, $sql);

    header("Location: proses.php");
}
?>