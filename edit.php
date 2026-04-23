<?php 
include 'konek.php';
$id = $_GET['id'];
$siswa_raw = mysqli_query($koneksi, "SELECT * FROM siswa_baru WHERE id = $id");
$siswa = mysqli_fetch_array($siswa_raw);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="update_siswa.php?id=<?= $siswa['id'] ?>" method="post">
        <pre>
        nama siswa : <input type="text" name="nama_siswa" value="<?= $siswa['nama_siswa'] ?>"><br>
        nisn : <input type="text" name="nisn" value="<?= $siswa['nisn'] ?>"><br>
        asal sekolah : <input type="text" name="asal_sekolah" value="<?= $siswa['asal_sekolah'] ?>"><br>
        no telepon : <input type="number" name="no_telp" value="<?= $siswa['no_telp'] ?>"><br>
        alamat : <input type="text" name="alamat" value="<?= $siswa['alamat'] ?>"><br>
        <button type="submit" name="submit">Edit siswa</button>
        </pre>
    </form>
</body>
</html>

