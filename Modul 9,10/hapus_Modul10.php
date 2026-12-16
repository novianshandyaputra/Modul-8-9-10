<?php
include 'koneksi.php';
$npm = $_GET['Npm'];
mysqli_query($koneksi, "DELETE FROM mahasis WHERE Npm='$npm'") or die(mysqli_error($koneksi));

header("location:index.php?pesan=hapus");
exit;
?>