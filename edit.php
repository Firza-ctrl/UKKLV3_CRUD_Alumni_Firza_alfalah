<?php 
include 'koneksi.php';
$id_alumni = $_GET['id_alumni'];
$data = ( mysql_fetch_assoc($conn, "SELECT * FROM alumni WHERE id_alumni=$id_alumni"));
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit</title>
</head>

<body>
    <h2>edit data alumni</h2>
    <form method="POST">
        <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap'] ?>" required>
        <input type="text" name="tahun_lulus" value="<?= $data['tahun_lulus'] ?>" required>
        <input type="text" name="jurusan" value="<?= $data['jurusan'] ?>" required>
        <input type="text" name="pekerjaan_saat_ini" value="<?= $data['pekerjaan_saat_ini'] ?>" required>
        <input type="text" name="nomor_telepon" value="<?= $data['nomor_telepon'] ?>" required>
        <input type="text" name="email" value="<?= $data['email'] ?>" required>
        <input type="text" name="alamat" value="<?= $data['alamat'] ?>" required>
        <button type="submit" name="update">update</button>
    </form>

    <?php
if (isset($_POST['update'])){
 $sql = "UPDATE alumni SET
 nama_lengkap='$_POST[nama_alumni]',tahun_lulus='$_POST[tahun_lulus]',jurusan='$_POST[jurusan]',pekerjaan_saat_ini='$_POST[pekerjaan_saat_ini]',nomor_telepon='$_POST[nomor_telepon]',email='$_POST[email]',alamat='$_POST[alamat]',
 WHERE id_alumni=$id";
 mysqli_query($conn,$sql);
 echo "<p>data berhasil diupdate! <a href='index.php'>kembali</a></p>";
 
    
} 
    
    ?>
</body>

</html>