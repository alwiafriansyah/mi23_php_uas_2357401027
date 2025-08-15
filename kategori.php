<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$query = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        .btn {
            padding: 6px 12px;
            background-color: blue;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn-danger {
            background-color: red;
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
        <h2>Data Kategori</h2>
        <a href="kategoritambah.php" class="btn">+ Tambah Kategori</a>
        <table>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
            <?php
            $no = 1;
            while ($data = mysqli_fetch_array($query)) {
                echo "<tr>
                        <td>$no</td>
                        <td>{$data['nama_kategori']}</td>
                        <td>
                            <a href='kategorihapus.php?id={$data['id']}' class='btn btn-danger' onclick='return confirm(\"Yakin ingin hapus?\")'>Hapus</a>
                        </td>
                    </tr>";
                $no++;
            }
            ?>
        </table>
    </div>

</body>
</html>