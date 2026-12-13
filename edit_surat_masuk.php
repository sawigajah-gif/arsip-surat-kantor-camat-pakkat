
<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// Mengambil ID surat
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data surat masuk
$stmt = mysqli_prepare($conn,
    "SELECT * FROM surat_masuk WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data surat tidak ditemukan!");
}

$error = "";

// Proses memperbarui data
if (isset($_POST['update'])) {

    $nomor = $_POST['nomor_surat'];
    $tanggal = $_POST['tanggal_surat'];
    $diterima = $_POST['tanggal_diterima'];
    $pengirim = $_POST['pengirim'];
    $perihal = $_POST['perihal'];

    // Menggunakan file lama jika tidak mengganti file
    $file = $data['file_surat'];

    if (!empty($_FILES['file_surat']['name'])) {

        $folder = "uploads/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $ekstensi = strtolower(pathinfo(
            $_FILES['file_surat']['name'],
            PATHINFO_EXTENSION
        ));

        $izin = ['pdf', 'jpg', 'jpeg', 'png'];

        if (!in_array($ekstensi, $izin)) {
            $error = "Format file harus PDF, JPG, JPEG, atau PNG!";

        } elseif ($_FILES['file_surat']['size'] > 5 * 1024 * 1024) {
            $error = "Ukuran file maksimal 5 MB!";

        } else {

            $namaFile = uniqid("surat_") . "." . $ekstensi;

            if (move_uploaded_file(
                $_FILES['file_surat']['tmp_name'],
                $folder . $namaFile
            )) {

                // Menghapus file lama jika ada
                if (!empty($file)) {
                    $lokasiLama = $folder . basename($file);

                    if (is_file($lokasiLama)) {
                        unlink($lokasiLama);
                    }
                }

                $file = $namaFile;

            } else {
                $error = "Gagal mengunggah file!";
            }
        }
    }

    // Menyimpan perubahan ke database
    if ($error == "") {

        $stmt = mysqli_prepare($conn,
            "UPDATE surat_masuk
            SET nomor_surat = ?,
                tanggal_surat = ?,
                tanggal_diterima = ?,
                pengirim = ?,
                perihal = ?,
                file_surat = ?
            WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssssssi",
            $nomor,
            $tanggal,
            $diterima,
            $pengirim,
            $perihal,
            $file,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: surat_masuk.php");
            exit;
        } else {
            $error = "Gagal memperbarui data surat!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Surat Masuk</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px;
    font-family: Arial, sans-serif;
    background: #f1f4f8;
}

.container {
    max-width: 700px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

h2 {
    color: #173b67;
}

label {
    display: block;
    font-weight: bold;
    margin-top: 15px;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

textarea {
    min-height: 100px;
    resize: vertical;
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

button:hover {
    background: #285b8c;
}

.kembali {
    display: inline-block;
    background: #777;
    color: white;
    padding: 12px 20px;
    border-radius: 5px;
    text-decoration: none;
    margin-left: 5px;
}

.error {
    color: #b00020;
    background: #ffecec;
    padding: 12px;
    border-radius: 5px;
}

.file-lama {
    background: #f1f4f8;
    padding: 12px;
    border-radius: 5px;
}

</style>

</head>

<body>

<div class="container">

    <h2>Edit Data Surat Masuk</h2>

    <p>Silakan ubah data surat masuk Kantor Camat Pakkat.</p>

    <?php if ($error != ""): ?>

        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Nomor Surat</label>

        <input
            type="text"
            name="nomor_surat"
            value="<?= htmlspecialchars($data['nomor_surat']) ?>"
            required
        >

        <label>Tanggal Surat</label>

        <input
            type="date"
            name="tanggal_surat"
            value="<?= htmlspecialchars($data['tanggal_surat']) ?>"
            required
        >

        <label>Tanggal Diterima</label>

        <input
            type="date"
            name="tanggal_diterima"
            value="<?= htmlspecialchars($data['tanggal_diterima']) ?>"
            required
        >

        <label>Pengirim</label>

        <input
            type="text"
            name="pengirim"
            value="<?= htmlspecialchars($data['pengirim']) ?>"
            required
        >

        <label>Perihal</label>

        <textarea name="perihal" required><?= htmlspecialchars($data['perihal']) ?></textarea>

        <label>File Surat Saat Ini</label>

        <div class="file-lama">

            <?php if (!empty($data['file_surat'])): ?>

                <a href="uploads/<?= rawurlencode($data['file_surat']) ?>"
                   target="_blank">
                    Lihat File Surat
                </a>

            <?php else: ?>

                Belum ada file surat.

            <?php endif; ?>

        </div>

        <label>Ganti File Surat (Opsional)</label>

        <input
            type="file"
            name="file_surat"
            accept=".pdf,.jpg,.jpeg,.png"
        >

        <p>
            <small>Format PDF, JPG, JPEG, PNG. Maksimal 5 MB.</small>
        </p>

        <button type="submit" name="update">
            Simpan Perubahan
        </button>

        <a href="surat_masuk.php" class="kembali">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
