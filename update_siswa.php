<?php

$id = $_GET ['id'];
include "konek.php";

$nama_siswa = $_POST['nama_siswa'];
$nisn = $_POST['nisn'];
$asal_sekolah = $_POST['asal_sekolah'];
$no_telp = $_POST['no_telp'];
$alamat = $_POST['alamat'];

$update_siswa = mysqli_query($koneksi, "UPDATE `siswa_baru` SET `nama_siswa`='$nama_siswa', `nisn`='$nisn', `asal_sekolah`='$asal_sekolah', `no_telp`='$no_telp', `alamat`='$alamat' WHERE `id`=$id");

header("location:daftar_siswa.php");
