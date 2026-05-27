<!DOCTYPE html>
<html>
<head>
    <title>Tambah Nasabah</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="form-container">
    <h2>Tambah Nasabah</h2>

    <form method="post" action="proses_tambah.php">

        <input type="text" name="nama" placeholder="Nama Nasabah">

        <input type="number" step="0.01" name="berat" placeholder="Berat Sampah (kg)">

        <input type="number" step="0.01" name="saldo" placeholder="Saldo">

        <button type="submit">SIMPAN</button>

    </form>
</div>

</body>
</html>