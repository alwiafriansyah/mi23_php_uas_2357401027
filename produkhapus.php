<?php
include 'koneksi.php';
$id = $_GET['id'];

// Hapus gambar dulu
$data = mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
if ($row['gambar'] != '') {
  unlink("gambar/" . $row['gambar']);
}

$hapus = mysqli_query($koneksi, "DELETE FROM produk WHERE id='$id'");
if ($hapus) {
  header("Location: produk.php");
} else {
  echo "❌ Gagal menghapus data: " . mysqli_error($koneksi);
}
?>