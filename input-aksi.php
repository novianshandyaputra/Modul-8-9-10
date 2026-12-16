<?php
include 'koneksi.php';
$npm = $_POST['npm'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$kelas = $_POST['kelas'];

mysqli_query($koneksi, "INSERT INTO mahasis VALUES('$npm','$nama','$alamat','$kelas')");

header("location:index.php?pesan=input");
exit;
?>