
<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$id = (int) $_SESSION['id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($query);

if (!$user) {
    die("Data akun tidak ditemukan.");
}

$pesan = "";
$warna = "";

if (isset($_POST['simpan'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);

    $update = mysqli_query($conn, "UPDATE users
        SET username='$username', nama_lengkap='$nama'
        WHERE id='$id'");

    if ($update) {
        $pesan = "Data akun berhasil diperbarui!";
        $warna = "green";

        $query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
        $user = mysqli_fetch_assoc($query);
    } else {
        $pesan = "Data akun gagal diperbarui.";
        $warna = "red";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengaturan Akun</title>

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

.form-box {
    background: white;
    padding: 25px;
    border-radius: 10px;
    max-width: 550px;
    margin-top: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
}

label {
    display: block;
    margin-top: 15px;
}

input {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button {
    background: #173b67;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 20px;
}

.pesan {
    font-weight: bold;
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

<h1>Pengaturan Akun</h1>
<p>Kelola informasi akun administrator website arsip surat.</p>

<div class="form-box">

<h3>Informasi Akun Admin</h3>

<?php if ($pesan != "") { ?>
    <p class="pesan" style="color: <?php echo $warna; ?>">
        <?php echo $pesan; ?>
    </p>
<?php } ?>

<form method="POST">

    <label>Nama Lengkap</label>
    <input type="text" name="nama_lengkap"
    value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required>

    <label>Username</label>
    <input type="text" name="username"
    value="<?php echo htmlspecialchars($user['username']); ?>" required>

    <button type="submit" name="simpan">Simpan Perubahan</button>

</form>

</div>
</div>

</body>
</html>
