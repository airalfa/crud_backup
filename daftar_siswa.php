<?php
include "konek.php";
$siswa = query("SELECT * FROM siswa_baru");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<a href="tambah.php">tambah data</a>

<body>
    <table border="1" cellspacing="0" cellpadding="10">
        <tr>
            <th>id</th>
            <th>Nama</th>
            <th>NISN</th>
            <th>asal sekolah</th>
            <th>no telepon</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

       <?php $i = 1; ?>
       <?php foreach ($siswa as $row): ?>
    <tr>
        <td><?= $i; ?></td>
        <td><?= $row['nama_siswa']; ?></td>
        <td><?= $row['nisn']; ?></td>
        <td><?= $row['asal_sekolah']; ?></td>
        <td><?= $row['no_telp']; ?></td>
        <td><?= $row['alamat']; ?></td>
                <td>
                    <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('yakin?')">Hapus</a>
                    <a href="edit.php?id=<?=$row['id']; ?>">Edit</a>
                </td>
            </tr>
            <?php $i++; ?>
        <?php endforeach; ?>
    </table>
</body>

</html>