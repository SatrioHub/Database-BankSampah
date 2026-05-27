<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Nasabah Bank Sampah</title>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="judul-utama">
    <h2>Data Nasabah Bank Sampah</h2>
</div>

<div class="btn-wrapper">
    <a href="tambah.php" class="btn-tambah">+ Tambah Nasabah</a>
</div>

<!-- SEARCH BAR (TAMBAHAN) -->
<form method="GET" class="search-form">
    <input type="text" name="search" placeholder="Cari nama nasabah..."
        value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
    <button type="submit">Search</button>
</form>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Berat Sampah (kg)</th>
        <th>Saldo</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;

/* SEARCH LOGIC (TAMBAHAN) */
$search = isset($_GET['search']) ? $_GET['search'] : '';

if ($search != "") {
    $query = mysqli_query($koneksi, "SELECT * FROM nasabah WHERE nama LIKE '%$search%'");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM nasabah");
}

while($d = mysqli_fetch_array($query)){
?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $d['nama']; ?></td>
        <td><?php echo $d['berat']; ?></td>
        <td><?php echo $d['saldo']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $d['id']; ?>">EDIT</a>
            <a href="hapus.php?id=<?php echo $d['id']; ?>" onclick="return confirm('Yakin mau hapus?')">HAPUS</a>
        </td>
    </tr>
<?php } ?>
</table>

<br><br>

<h2 style="text-align:center; color:white;">Statistik Bank Sampah</h2>

<?php
$total_nasabah = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM nasabah"))['total'];
$total_berat   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT IFNULL(SUM(berat),0) as total FROM nasabah"))['total'];

$top_saldo = mysqli_query($koneksi, "SELECT nama, saldo FROM nasabah ORDER BY saldo DESC LIMIT 3");
$top_berat = mysqli_query($koneksi, "SELECT nama, berat FROM nasabah ORDER BY berat DESC LIMIT 3");

$kapasitasKG = 300;
$targetNasabah = 75;

$sisaKG = $kapasitasKG - $total_berat;
$sisaNasabah = $targetNasabah - $total_nasabah;
?>

<h3 style="text-align:center; color:white;">Top 3 Saldo Tertinggi</h3>
<table>
<tr><th>Nama</th><th>Saldo</th></tr>
<?php while($d = mysqli_fetch_array($top_saldo)){ ?>
<tr>
    <td><?php echo $d['nama']; ?></td>
    <td><?php echo $d['saldo']; ?></td>
</tr>
<?php } ?>
</table>

<h3 style="text-align:center; color:white;">Top 3 Penyumbang Sampah Terbanyak</h3>
<table>
<tr><th>Nama</th><th>Berat (kg)</th></tr>
<?php while($d = mysqli_fetch_array($top_berat)){ ?>
<tr>
    <td><?php echo $d['nama']; ?></td>
    <td><?php echo $d['berat']; ?></td>
</tr>
<?php } ?>
</table>

<div class="stat-container">
    <div class="stat-box">
        <h3>Statistik Berat Sampah</h3>
        <canvas id="chartSampah"></canvas>
    </div>

    <div class="stat-box">
        <h3>Statistik Nasabah</h3>
        <canvas id="chartNasabah"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chartSampah'), {
    type: 'pie',
    data: {
        labels: ['Terkumpul', 'Sisa Kapasitas'],
        datasets: [{
            data: [<?= $total_berat ?>, <?= $sisaKG ?>],
            backgroundColor: ['#2ecc71', '#5e5e5e']
        }]
    }
});

new Chart(document.getElementById('chartNasabah'), {
    type: 'pie',
    data: {
        labels: ['Terdaftar', 'Slot Tersisa'],
        datasets: [{
            data: [<?= $total_nasabah ?>, <?= $sisaNasabah ?>],
            backgroundColor: ['#3498db', '#5e5e5e']
        }]
    }
});
</script>

</body>
</html>