<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}


$query = "SELECT produk.*, kategori.nama_kategori 
          FROM produk 
          LEFT JOIN kategori ON produk.kategori_id = kategori.id 
          ORDER BY produk.created_at DESC";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }
        a.btn {
            padding: 6px 12px;
            background-color: blue;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a.btn-danger {
            background-color: red;
        }
        a.btn-edit {
            background-color: orange;
        }
        .top-action {
            margin-bottom: 15px;
        }
        img {
            height: 60px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3 style="text-align: center;">ADMIN</h3>
    <a href="dashboard.php">Beranda</a>
    <a href="produk.php"><b>Produk</b></a>
    <a href="kategori.php">Kategori</a>
    <a href="logout.php">logout</a>
</div>

<div class="content">
    <h2>Data Produk</h2>

    <div class="top-action">
        <a href="produktambah.php" class="btn">+ Tambah Produk</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Kode</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Deskripsi</th>
            <th>Created At</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= htmlspecialchars($row['kode_produk']); ?></td>
            <td><?= htmlspecialchars($row['nama_produk']); ?></td>
            <td><?= htmlspecialchars($row['nama_kategori'] ?? '-'); ?></td>
            <td><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></td>
            <td>
                <?php if (!empty($row['gambar'])): ?>
                    <img src="uploads/<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['nama_produk']); ?>">
                <?php else: ?>
                    (Tidak ada gambar)
                <?php endif; ?>
            </td>
            <td><?= date('d-m-Y H:i', strtotime($row['created_at'])); ?></td>
            <td>
                <a href="produkedit.php?id=<?= $row['id']; ?>" class="btn btn-edit">✏</a>
                <a href="produkhapus.php?id=<?= $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin hapus produk ini?')">❌</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
