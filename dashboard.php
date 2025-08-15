<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$jumlahProduk   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM produk"))['total'];
$jumlahKategori = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kategori"))['total'];
$jumlahUser     = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial;
        }
        body {
            margin: 0;
            display: flex;
        }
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
        .box {
            border: 1px solid #ccc;
            padding: 20px;
            width: 200px;
            text-align: center;
            margin: 10px;
            float: left;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3 style="text-align: center;">ADMIN</h3>
        <a href="dashboard.php">Beranda</a>
        <a href="produk.php">Produk</a>
        <a href="kategori.php">Kategori</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="content">
        <h2>Selamat Datang, <?php echo $username; ?></h2>

        <div class="box">
            <h3>Produk</h3>
            <p><?php echo $jumlahProduk; ?></p>
        </div>
        <div class="box">
            <h3>Kategori</h3>
            <p><?php echo $jumlahKategori; ?></p>
        </div>
        <div class="box">
            <h3>User</h3>
            <p><?php echo $jumlahUser; ?></p>
        </div>

        <div style="clear: both;"></div>
    </div>

</body>
</html>