<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>

<head>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tambah</title>
</head>

<body>
    <h2>tambah data</h2>
    <form method="POST">
        <input type="text" name="nama_lengkap" placeholder="Nama" required>
        <input type="number" name="tahun_lulus" placeholder="tahun lulus" required>
        <input type="text" name="jurusan" placeholder="jurusan" required>
        <input type="text" name="pekerjaan_saat_ini" placeholder="pekerjaan" required>
        <input type="number" name="nomor_telepon" placeholder="Nomor telpon" required>
        <input type="text" name="email" placeholder="email" required>
        <input type="text" name="alamat" placeholder="alamat" required>
        <button type="submit" name="submit">simpan</button>
    </form>
    <?php
         if (isset($_POST['submit'])){
 $sql="INSERT INTO alumni (nama_lengkap,tahun_lulus,jurusan,pekerjaan_saat_ini,nomor_telepon,email,alamat)
        VALUES('$_POST[nama_lengkap]','$_POST[tahun_lulus]','$_POST[tahun_lulus]', $_POST[pekerjaan_saat_ini]','$_POST[nomor_telepon]','$_POST[email]','$_POST[alamat]')";
       
         mysqli_query($conn, $sql);
           echo "<p>Data berhasil disimpan! <a href='index.php'>Kembali</a></p>";
       
       
        }
         ?>
</body>

</html>