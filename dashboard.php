
<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$query_masuk = mysqli_query($conn, "SELECT COUNT(*) AS total FROM surat_masuk");
$data_masuk = mysqli_fetch_assoc($query_masuk);
$total_masuk = $data_masuk['total'];

$query_keluar = mysqli_query($conn, "SELECT COUNT(*) AS total FROM surat_keluar");
$data_keluar = mysqli_fetch_assoc($query_keluar);
$total_keluar = $data_keluar['total'];

$total_arsip = $total_masuk + $total_keluar;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Surat Kantor Kecamatan Pakkat</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
           background: linear-gradient(rgba(255,255,255,0.45), rgba(255,255,255,0.45)), url("background-kantor.jpg") center center / cover fixed no-repeat;
            color: #333;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #173b67;
            padding: 20px;
        }

        .sidebar h2 {
            color: white;
            font-size: 21px;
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
            padding: 35px;
        }

        .content h1 {
            color: #173b67;
        }

        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            flex: 1;
            min-width: 180px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #555;
        }

        .card h1 {
            font-size: 35px;
            color: #173b67;
        }

        .info {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <h1>Dashboard</h1>
    <p>Selamat datang di Sistem Informasi Pengelolaan Arsip Surat.</p>

    <div class="cards">

        <div class="card">
            <h3>Surat Masuk</h3>
            <h1><?php echo $total_masuk; ?></h1>
        </div>

        <div class="card">
            <h3>Surat Keluar</h3>
            <h1><?php echo $total_keluar; ?></h1>
        </div>

        <div class="card">
            <h3>Total Arsip</h3>
            <h1><?php echo $total_arsip; ?></h1>
        </div>

    </div>

    <div class="info">
        <h3>Informasi Sistem</h3>
        <p>
            Website ini digunakan untuk membantu pengelolaan,
            penyimpanan, pencarian, dan pelaporan arsip surat
            masuk maupun surat keluar pada Kantor Camat Pakkat.
        </p>
    </div>

</div>

</body>
</html>
