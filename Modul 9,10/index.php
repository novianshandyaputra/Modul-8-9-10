<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Menampilkan Data dari Database</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Membuat Koneksi Dengan PHP Dan MySQL</h1>
        <h2>Menampilkan data dari database</h2>
        <h3>www.unipma.ac.id</h3>
    </div>
    <br/>

    <!-- Link Tambah Data -->
    <a href="input_Modul9.php">+ Tambah Data</a>
    <br/><br/>

    <h3>Data Mahasiswa</h3>
    <table border="1">
        <tr>
            <th>NPM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kelas</th>
            <th>Aksi</th>   <!-- kolom baru -->
        </tr>
        <?php
        $query_mysql = mysqli_query($koneksi, "SELECT * FROM mahasis") or die(mysqli_error($koneksi));
        while ($data = mysqli_fetch_array($query_mysql)) {
        ?>
        <tr>
            <td><?php echo $data['Npm']; ?></td>
            <td><?php echo $data['Nama']; ?></td>
            <td><?php echo $data['Alamat']; ?></td>
            <td><?php echo $data['Kelas']; ?></td>
            <td>
                <a href="edit_Modul10.php?Npm=<?php echo $data['Npm']; ?>">Edit</a> |
                <a href="hapus_Modul10.php?Npm=<?php echo $data['Npm']; ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>