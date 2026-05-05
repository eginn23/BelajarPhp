<?php
require_once "koneksi.php";

$Id = $_GET['Id'];
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE Id='$Id'");
$row = mysqli_fetch_assoc($data);
?>

<h2>Edit Data</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="Id" value="<?php echo $row['Id']; ?>">

    <label>Nama:</label><br>
    <input type="text" name="Nama" value="<?php echo $row['Nama']; ?>"><br><br>

    <label>Email:</label><br>
    <input type="Email" name="Email" value="<?php echo $row['Email']; ?>"><br><br>

    <button type="submit">Update</button>
</form>