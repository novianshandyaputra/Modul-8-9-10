<!DOCTYPE html>
<html>
<head>
  <title>Membuat Database dan Menampilkan data dari database dengan PHP</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
  <div class="judul">
      <h1>Membuat Koneksi Dengan PHP Dan MySQL</h1>
      <h2>Menampilkan data dari database</h2>
      <h3>www.unipma.ac.id</h3>
  </div>
  <br/>

  <?php
  if(isset($_GET['pesan'])){
      $pesan = $_GET['pesan'];
      if($pesan == "input"){
          echo "Data berhasil di input.";
      }else if($pesan == "update"){
          echo "Data berhasil di update.";
      }else if($pesan == "hapus"){
          echo "Data berhasil di hapus.";
      }
  }
  ?>
  <br/>
  <a class="tombol" href="input.php">+ Tambah Data Baru</a>

  <h3>Data user</h3>
  <table border="1" class="table">
      <tr>
          <th>NPM</th>
          <th>Nama</th>
          <th>Alamat</th>
          <th>Kelas</th>
          <th>Opsi</th>
      </tr>
      <?php
      include "koneksi.php";
      $query_mysql = mysqli_query($koneksi, "SELECT * FROM mahasis") or die(mysqli_error($koneksi));
      while($data = mysqli_fetch_array($query_mysql)){
      ?>
      <tr>
            <td><?php echo $data['Npm']; ?></td>
                <td><?php echo $data['Nama']; ?></td>
                <td><?php echo $data['Alamat']; ?></td>
                <td><?php echo $data['Kelas']; ?></td>
            <td>
                <a class="edit" href="edit.php?npm=<?php echo $data['Npm']; ?>">Edit</a> |
                <a class="hapus" href="hapus.php?npm=<?php echo $data['Npm']; ?>">Hapus</a>
        </td>
      </tr>
      <?php } ?>
  </table>
</body>
</html>