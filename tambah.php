<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Asset</title>
</head>
<body>
    <h2>Tambah Asset Sekolah</h2>
    <form action="proses_tambah.php" method="post">
        <pre>
        nama siswa      : <input type="text" name="nama_siswa" required><br>
        NISN      : <input type="text" name="nisn" required><br>
        asal sekolah     : <input type="text" name="asal_sekolah" required><br>
        no telepon       : <input type="number" name="no_telp" required><br>
        alamat      : <input type="text" name="alamat" required><br>
        <button type="submit" name="submit">Tambah siswa</button>
        </pre>
    </form>
</body>
</html>