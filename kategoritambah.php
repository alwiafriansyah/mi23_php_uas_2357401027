<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_kategori'];
    mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
    header("Location: kategori.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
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
        h2 {
            margin-bottom: 20px;
        }
        form {
            background-color: #f9f9f9;
            padding: 20px;
            width: 100%;
            max-width: 400px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            padding: 8px 16px;
            background-color: blue;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        a.back {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #333;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3 style="text-align: center;">ADMIN</h3>
    <a href="dashboard.php">Beranda</a>
    <a href="produk.php">Produk</a>
    <a href="kategori.php"><b>Kategori</b></a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">
    <h2>Tambah Kategori</h2>

    <form method="POST">
        <label>Nama Kategori:</label>
        <input type="text" name="nama_kategori" required>
        <button type="submit">Simpan</button>
    </form>

    <a href="kategori.php" class="back">← Kembali ke Kategori</a>
</div>

</body>
</html>