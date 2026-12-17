<?php
include 'koneksi.php';
$npm = $_POST['Npm'];
$nama = $_POST['Nama'];
$alamat = $_POST['Alamat'];
$kelas = $_POST['Kelas'];

mysqli_query($koneksi, "INSERT INTO mahasis VALUES('$npm','$nama','$alamat','$kelas')");

header("location:index.php?pesan=input");
exit;
?>