<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Ambil data kategori
$kategori_result = mysqli_query($koneksi, "SELECT * FROM kategori");

// Handle form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode_produk'];
    $nama = $_POST['nama_produk'];
    $kategori_id = $_POST['id'];
    $deskripsi = $_POST['deskripsi'];

    // Handle upload gambar
    $gambar = '';
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = basename($_FILES['gambar']['name']);
        $target_path = 'gambar/' . $gambar;

        if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $target_path)) {
            echo "Gagal upload gambar!";
            exit();
        }
    }

    // Simpan ke database
    $query = "INSERT INTO produk (kode_produk, nama_produk, id, deskripsi, gambar)
              VALUES ('$kode', '$nama', '$id', '$deskripsi', '$gambar')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: produk.php");
        exit();
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <style>
        * { box-sizing: border-box; font-family: Arial; }
        body { margin: 0; display: flex; }
        .sidebar {
            width: 200px;
            background-color: #333;
            height: 100vh;
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #575757;
        }
        .content {
            flex: 1;
            padding: 20px;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
        }
        button {
            padding: 10px 20px;
            background-color: green;
            color: white;
            border: none;
            cursor: pointer;
        }
        h2 {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3 style="text-align: center;">ADMIN</h3>
    <a href="dashboard.php">Beranda</a>
    <a href="produk.php"><b>Produk</b></a>
    <a href="kategori.php">Kategori</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">
    <h2>Tambah Produk</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Kode Produk</label>
        <input type="text" name="kode_produk" required>

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" required>

        <label>Kategori</label>
        <select name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            <?php while ($row = mysqli_fetch_assoc($kategori_result)) { ?>
                <option value="<?= $row['id']; ?>"><?= $row['nama_kategori']; ?></option>
            <?php } ?>
        </select>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4"></textarea>

        <label>Upload Gambar (Opsional)</label>
        <input type="file" name="gambar">

        <button type="submit">Simpan</button>
    </form>
</div>

</body>
</html>