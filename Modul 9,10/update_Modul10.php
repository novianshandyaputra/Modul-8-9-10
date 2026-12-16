<?php
include 'koneksi.php';
$npm    = $_POST['Npm'];
$nama   = $_POST['Nama'];
$alamat = $_POST['Alamat'];
$kelas  = $_POST['Kelas'];

mysqli_query($koneksi, "UPDATE mahasis SET Nama='$nama', Alamat='$alamat', Kelas='$kelas' WHERE Npm='$npm'");

header("location:index.php?pesan=update");
exit;
?>