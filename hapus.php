<?php

$id = $_GET['id'];

include 'konek.php';
mysqli_query($koneksi, "DELETE FROM siswa_baru WHERE id = '$id'");
header("location:daftar_siswa.php");
?>