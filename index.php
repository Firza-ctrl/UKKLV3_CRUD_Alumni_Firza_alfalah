<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="style.css">

<head>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>data alumni sekolah</h2>
    <a href="tambah.php">+ tambah data</a>
    <table>
        <tr>
            <th>nama </th>
            <th>tahun lulus </th>
            <th>jurusan </th>
            <th>pekerjaan saat ini </th>
            <th>nomor telepon </th>
            <th>email</th>
            <th>alamat </th>
            <th>ubah </th>


        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM alumni");
        while ($row = mysqli_fetch_assoc($result)){
            echo "<tr>
            <td>{$row['nama']}</td>
            <td>{$row['tahun lulus']}</td>
            <td>{$row['jurusan']}</td>
            <td>{$row['pekerjaan saat ini']}</td>
            <td>{$row['nomor telepon']}</td>
            <td>{$row['email']}</td>
            <td>{$row['alamat']}</td>
            <td>
            <a href='edit.php?id_alumni={$row[id_alumni]}'>Edit</a>
            <a href='hapus.php?id_alumni={$row[id_alumni]}' onclick\return confirm('yakin ingin hapus?')\">hapus</a>
            </td>
            </tr>";
        }
        ?>
    </table>
</body>
PC KONTOL

</html>