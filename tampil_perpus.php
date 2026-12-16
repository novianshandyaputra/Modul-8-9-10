<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman Perpustakaan Kota Madiun</title>
</head>
<body>
    <h2>DATA PEMINJAMAN BUKU - PERPUSTAKAAN KOTA MADIUN</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Judul Buku</th>
            <th>tgl pinjam</th>
        </tr>
        <?php
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM perpus ORDER BY id DESC");
            while ($data = mysqli_fetch_array($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data['nama']); ?></td>
            <td><?php echo htmlspecialchars($data['judul_buku']); ?></td>
            <td><?php echo htmlspecialchars($data['tgl_pinjam']); ?></td>
        </tr>
        <?php } ?>
    </table>
    <br/>
    <a href="Formulir_Perpuskotamadiun.html">Kembali ke Formulir</a>
</body>
</html>
