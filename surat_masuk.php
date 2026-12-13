
<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {
    $nomor = mysqli_real_escape_string($conn, $_POST['nomor_surat']);
    $tanggal = $_POST['tanggal_surat'];
    $diterima = $_POST['tanggal_diterima'];
    $pengirim = mysqli_real_escape_string($conn, $_POST['pengirim']);
    $perihal = mysqli_real_escape_string($conn, $_POST['perihal']);

    $nama_file = "";

    if (!empty($_FILES['file_surat']['name'])) {
        $ekstensi = strtolower(pathinfo($_FILES['file_surat']['name'], PATHINFO_EXTENSION));
        $boleh = ['pdf', 'jpg', 'jpeg', 'png'];

        if (!in_array($ekstensi, $boleh) || $_FILES['file_surat']['size'] > 5 * 1024 * 1024) {
            $pesan = "File harus PDF/JPG/PNG dan maksimal 5 MB.";
        } else {
            if (!is_dir("uploads")) {
                mkdir("uploads", 0777, true);
            }

            $nama_file = uniqid() . "." . $ekstensi;
            move_uploaded_file($_FILES['file_surat']['tmp_name'], "uploads/" . $nama_file);
        }
    }

    if ($pesan == "") {
        $query = mysqli_query($conn, "INSERT INTO surat_masuk
        (nomor_surat, tanggal_surat, tanggal_diterima, pengirim, perihal, file_surat)
        VALUES ('$nomor', '$tanggal', '$diterima', '$pengirim', '$perihal', '$nama_file')");

        if ($query) {
            header("Location: surat_masuk.php");
            exit;
        } else {
            $pesan = "Data gagal disimpan.";
        }
    }
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $ambil = mysqli_query($conn, "SELECT file_surat FROM surat_masuk WHERE id='$id'");
    $data_file = mysqli_fetch_assoc($ambil);

    if ($data_file && !empty($data_file['file_surat'])) {
        $lokasi = "uploads/" . $data_file['file_surat'];
        if (file_exists($lokasi)) {
            unlink($lokasi);
        }
    }

    mysqli_query($conn, "DELETE FROM surat_masuk WHERE id='$id'");
    header("Location: surat_masuk.php");
    exit;
}

$cari = "";
if (isset($_GET['cari'])) {
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
}

$data = mysqli_query($conn, "SELECT * FROM surat_masuk
WHERE nomor_surat LIKE '%$cari%'
OR pengirim LIKE '%$cari%'
OR perihal LIKE '%$cari%'
ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Surat Masuk</title>

<style>
* { box-sizing: border-box; }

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

.form-box, .table-box {
    background: white;
    padding: 22px;
    border-radius: 10px;
    margin-top: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
}

input, textarea {
    width: 100%;
    padding: 11px;
    margin: 7px 0 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button {
    background: #173b67;
    color: white;
    border: none;
    padding: 11px 18px;
    border-radius: 5px;
    cursor: pointer;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    min-width: 750px;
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

.cari {
    display: flex;
    gap: 10px;
    max-width: 450px;
}

.cari input {
    flex: 1;
}

.tabel-scroll {
    overflow-x: auto;
}

a.aksi {
    color: #173b67;
    margin-right: 8px;
}

.pesan {
    color: red;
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

<h1>Data Surat Masuk</h1>
<p>Kelola data surat masuk Kantor Camat Pakkat.</p>

<div class="form-box">
<h3>Tambah Surat Masuk</h3>

<?php if ($pesan != "") { ?>
<p class="pesan"><?php echo $pesan; ?></p>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<label>Nomor Surat</label>
<input type="text" name="nomor_surat" required>

<label>Tanggal Surat</label>
<input type="date" name="tanggal_surat" required>

<label>Tanggal Diterima</label>
<input type="date" name="tanggal_diterima" required>

<label>Pengirim</label>
<input type="text" name="pengirim" required>

<label>Perihal</label>
<textarea name="perihal" required></textarea>

<label>File Surat (PDF/JPG/PNG, maksimal 5 MB)</label>
<input type="file" name="file_surat" accept=".pdf,.jpg,.jpeg,.png">

<button type="submit" name="simpan">Simpan Surat</button>

</form>
</div>

<div class="table-box">
<h3>Daftar Surat Masuk</h3>

<form method="GET" class="cari">
<input type="text" name="cari" placeholder="Cari nomor, pengirim, atau perihal..."
value="<?php echo htmlspecialchars($cari); ?>">
<button type="submit">Cari</button>
</form>

<div class="tabel-scroll">
<table>
<tr>
<th>No</th>
<th>Nomor Surat</th>
<th>Tanggal Surat</th>
<th>Tanggal Diterima</th>
<th>Pengirim</th>
<th>Perihal</th>
<th>File</th>
<th>Aksi</th>
</tr>

<?php
$no = 1;
while ($row = mysqli_fetch_assoc($data)) {
?>

<tr>
<td><?php echo $no++; ?></td>
<td><?php echo htmlspecialchars($row['nomor_surat']); ?></td>
<td><?php echo htmlspecialchars($row['tanggal_surat']); ?></td>
<td><?php echo htmlspecialchars($row['tanggal_diterima']); ?></td>
<td><?php echo htmlspecialchars($row['pengirim']); ?></td>
<td><?php echo htmlspecialchars($row['perihal']); ?></td>

<td>
<?php if (!empty($row['file_surat'])) { ?>
<a href="uploads/<?php echo rawurlencode($row['file_surat']); ?>" target="_blank">Lihat File</a>
<?php } else { ?>
Tidak ada
<?php } ?>
</td>

<td>
<a class="aksi" href="edit_surat_masuk.php?id=<?php echo $row['id']; ?>">Edit</a>
<a class="aksi" href="surat_masuk.php?hapus=<?php echo $row['id']; ?>"
onclick="return confirm('Yakin ingin menghapus surat ini?')">Hapus</a>
</td>
</tr>

<?php } ?>

</table>
</div>
</div>

</div>
</body>
</html>
