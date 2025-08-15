<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM produk WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

// Ambil semua kategori
$kategoriResult = mysqli_query($koneksi, "SELECT * FROM kategori");

if (isset($_POST['submit'])) {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];

    $update = mysqli_query($koneksi, "UPDATE produk SET 
        kode_produk = '$kode',
        nama_produk = '$nama',
        kategori = '$kategori',
        deskripsi = '$deskripsi'
        WHERE id = $id");

    if ($update) {
        header("Location: produk.php");
        exit();
    } else {
        echo "Gagal memperbarui data.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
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
            padding: 30px;
        }
        h2 {
            margin-top: 0;
        }
        input[type=text], select, textarea {
            width: 100%;
            padding: 10px;
            margin: 6px 0 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        textarea {
            resize: vertical;
        }
        input[type=submit] {
            background-color: blue;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        a.btn {
            display: inline-block;
            padding: 10px 18px;
            background-color: gray;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        input[type=submit]:hover, a.btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3 style="text-align: center;">ADMIN</h3>
    <a href="dashboard.php">Beranda</a>
    <a href="produk.php"><b>Produk</b></a>
    <a href="kategori.php">Kategori</a>
    <a href="logout.php">Keluar</a>
</div>

<div class="content">
    <h2>Edit Produk</h2>
    <form method="post">
        <label>Kode Produk:</label>
        <input type="text" name="kode" value="<?= htmlspecialchars($data['kode_produk']) ?>" required>

        <label>Nama Produk:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama_produk']) ?>" required>

        <label>Kategori:</label>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <?php while ($kat = mysqli_fetch_assoc($kategoriResult)) { ?>
                <option value="<?= $kat['id'] ?>" <?= $kat['id'] == $data['kategori'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                </option>
            <?php } ?>
        </select>

        <label>Deskripsi:</label>
        <textarea name="deskripsi" rows="4"><?= htmlspecialchars($data['deskripsi']) ?></textarea>

        <input type="submit" name="submit" value="Simpan">
        <a href="produk.php" class="btn">Kembali</a>
    </form>
</div>

</body>
</html>