<?php
include 'koneksi.php';

$nama  = $_POST['nama'];
$berat = $_POST['berat'];
$saldo = $_POST['saldo'];

mysqli_query($koneksi, "INSERT INTO nasabah (nama, berat, saldo) 
VALUES ('$nama', '$berat', '$saldo')");

header("location:index.php");
?>