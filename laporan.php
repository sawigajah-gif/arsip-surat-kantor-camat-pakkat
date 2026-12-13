
<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// Menghitung jumlah surat
$query_masuk = mysqli_query($conn, "SELECT COUNT(*) AS total FROM surat_masuk");
$jumlah_masuk = mysqli_fetch_assoc($query_masuk)['total'];

$query_keluar = mysqli_query($conn, "SELECT COUNT(*) AS total FROM surat_keluar");
$jumlah_keluar = mysqli_fetch_assoc($query_keluar)['total'];

$total_arsip = $jumlah_masuk + $jumlah_keluar;

// Mengambil seluruh data surat
$surat_masuk = mysqli_query($conn, "SELECT * FROM surat_masuk ORDER BY tanggal_surat DESC");
$surat_keluar = mysqli_query($conn, "SELECT * FROM surat_keluar ORDER BY tanggal_surat DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Arsip Surat</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    color: #333;
}

.sidebar {
    width: 230px;
    height: 100vh;
    position: fixed;
    background: #173b67;
    padding: 20px;
}

.sidebar h2 {
    color: white;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 13px;
    margin-bottom: 8px;
    border-radius: 5px;
}

.sidebar a:hover {
    background: #315d8e;
}

.content {
    margin-left: 230px;
    padding: 30px;
}

.cards {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-top: 25px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    flex: 1;
    min-width: 160px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
}

.card h2 {
    color: #173b67;
    font-size: 30px;
}

.table-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-top: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: left;
}

th {
    background: #173b67;
    color: white;
}

.tabel-scroll {
    overflow-x: auto;
}

button {
    background: #173b67;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 15px;
}

button:hover {
    background: #315d8e;
}

@media print {
    .sidebar, button {
        display: none;
    }

    .content {
        margin: 0;
        padding: 0;
    }

    body {
        background: white;
    }

    .card, .table-box {
        box-shadow: none;
    }
}

@media(max-width:700px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .content {
        margin-left: 0;
        padding: 15px;
    }
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

<h1>Laporan Arsip Surat</h1>
<p>Laporan data surat masuk dan surat keluar Kantor Camat Pakkat.</p>

<div class="cards">

    <div class="card">
        <h3>Surat Masuk</h3>
        <h2><?php echo $jumlah_masuk; ?></h2>
    </div>

    <div class="card">
        <h3>Surat Keluar</h3>
        <h2><?php echo $jumlah_keluar; ?></h2>
    </div>

    <div class="card">
        <h3>Total Arsip</h3>
        <h2><?php echo $total_arsip; ?></h2>
    </div>

</div>

<div class="table-box">
<h2>Laporan Surat Masuk</h2>

<div class="tabel-scroll">
<table>
<tr>
    <th>No</th>
    <th>Nomor Surat</th>
    <th>Tanggal Surat</th>
    <th>Tanggal Diterima</th>
    <th>Pengirim</th>
    <th>Perihal</th>
</tr>

<?php
$no = 1;
while ($row = mysqli_fetch_assoc($surat_masuk)) {
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($row['nomor_surat']); ?></td>
    <td><?php echo htmlspecialchars($row['tanggal_surat']); ?></td>
    <td><?php echo htmlspecialchars($row['tanggal_diterima']); ?></td>
    <td><?php echo htmlspecialchars($row['pengirim']); ?></td>
    <td><?php echo htmlspecialchars($row['perihal']); ?></td>
</tr>
<?php } ?>

<?php if ($no == 1) { ?>
<tr>
    <td colspan="6" style="text-align:center;">Belum ada data surat masuk.</td>
</tr>
<?php } ?>

</table>
</div>
</div>

<div class="table-box">
<h2>Laporan Surat Keluar</h2>

<div class="tabel-scroll">
<table>
<tr>
    <th>No</th>
    <th>Nomor Surat</th>
    <th>Tanggal Surat</th>
    <th>Tujuan</th>
    <th>Perihal</th>
</tr>

<?php
$no = 1;
while ($row = mysqli_fetch_assoc($surat_keluar)) {
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($row['nomor_surat']); ?></td>
    <td><?php echo htmlspecialchars($row['tanggal_surat']); ?></td>
    <td><?php echo htmlspecialchars($row['tujuan']); ?></td>
    <td><?php echo htmlspecialchars($row['perihal']); ?></td>
</tr>
<?php } ?>

<?php if ($no == 1) { ?>
<tr>
    <td colspan="5" style="text-align:center;">Belum ada data surat keluar.</td>
</tr>
<?php } ?>

</table>
</div>
</div>

<button onclick="window.print()">Cetak Laporan</button>

</div>

</body>
</html>
