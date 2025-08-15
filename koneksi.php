<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "uas_php_2357401027";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>