<?php

$id = $_GET ['id'];
include "konek.php";

$nama_siswa = $_POST['nama_siswa'];
$nisn = $_POST['nisn'];
$asal_sekolah = $_POST['asal_sekolah'];
$no_telp = $_POST['no_telp'];
$alamat = $_POST['alamat'];

$update_siswa = mysqli_query($koneksi, "INSERT INTO `siswa_baru` (`nama_siswa`, `nisn`, `asal_sekolah`, `no_telp`, `alamat`) VALUES ('$nama_siswa', '$nisn', '$asal_sekolah', '$no_telp', '$alamat')");

header("location:daftar_siswa.php");
