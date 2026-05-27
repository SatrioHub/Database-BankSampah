<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM nasabah WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Nasabah</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="form-container">

    <div class="form-title">
        <h2>Edit Data Nasabah</h2>
    </div>

    <form name="formNasabah" method="post" action="proses_edit.php" onsubmit="return validasiForm()">

        <input type="hidden" name="id" value="<?php echo $d['id']; ?>">

        <input type="text" name="nama" value="<?php echo $d['nama']; ?>" placeholder="Nama Nasabah">

        <input type="number" step="0.01" name="berat" value="<?php echo $d['berat']; ?>" placeholder="Berat Sampah (kg)">

        <input type="number" step="0.01" name="saldo" value="<?php echo $d['saldo']; ?>" placeholder="Saldo">

        <button type="submit">UPDATE</button>

    </form>

</div>

<script>
function validasiForm() {
    let nama = document.forms["formNasabah"]["nama"].value;
    let berat = document.forms["formNasabah"]["berat"].value;
    let saldo = document.forms["formNasabah"]["saldo"].value;

    if (nama == "" || berat == "" || saldo == "") {
        alert("Semua kolom wajib diisi!");
        return false;
    }
}
</script>

</body>
</html>