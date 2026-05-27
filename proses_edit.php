<?php
include 'koneksi.php';

$id    = $_POST['id']; 
$nama  = $_POST['nama']; 
$berat = $_POST['berat']; 
$saldo = $_POST['saldo']; 

mysqli_query($koneksi, "UPDATE nasabah SET 
nama='$nama',
berat='$berat',
saldo='$saldo'
WHERE id='$id'");

header("location:index.php");
?>