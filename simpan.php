<?php
include "koneksi.php";

$nim    = htmlspecialchars($_POST['nim']);
$nama   = htmlspecialchars($_POST['nama']);
$prodi  = htmlspecialchars($_POST['prodi']);
$jk     = htmlspecialchars($_POST['jk']);
$alamat = htmlspecialchars($_POST['alamat']);

$query = "INSERT INTO mahasiswa (nim, nama, prodi, jk, alamat) 
          VALUES ('$nim', '$nama', '$prodi', '$jk', '$alamat')";


if (mysqli_query($koneksi, $query)) {
    header("Location: hasil.php");
    exit;
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>