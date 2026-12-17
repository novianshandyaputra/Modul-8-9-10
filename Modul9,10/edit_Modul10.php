<!DOCTYPE html>
<html>
<head>
<title>Update Data di Database dengan PHP</title>
<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div class="judul">
    <h1>Update Data di Database dengan PHP</h1>
    <h2>Update data dari database</h2>
    <h3>www.unipma.ac.id</h3>
</div>
<br/>
<a href="index.php">Lihat Semua Data</a>
<br/>
<h3>Edit data</h3>

<?php
include "koneksi.php";
$npm = $_GET['Npm'];
$query_mysql = mysqli_query($koneksi, "SELECT * FROM mahasis WHERE Npm='$npm'") or die(mysqli_error($koneksi));
while($data = mysqli_fetch_array($query_mysql)){
?>
<form action="update_Modul10.php" method="post">
    <table>
        <tr>
            <td>NPM</td>
            <td><input type="text" name="Npm" value="<?php echo $data['Npm']; ?>"></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><input type="text" name="Nama" value="<?php echo $data['Nama']; ?>"></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><input type="text" name="Alamat" value="<?php echo $data['Alamat']; ?>"></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td><input type="text" name="Kelas" value="<?php echo $data['Kelas']; ?>"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Simpan"></td>
        </tr>
    </table>
</form>
<?php } ?>
</body>
</html>