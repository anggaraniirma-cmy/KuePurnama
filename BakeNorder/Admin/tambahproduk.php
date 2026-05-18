<?php
include "../config/koneksi.php";

$nama_produk = $_POST['nama_produk'];
$harga       = $_POST['harga'];
$deskripsi   = $_POST['deskripsi'];

$foto = $_FILES['foto']['name'];
$tmp  = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp, "../assets/" . $foto);

mysqli_query($koneksi, "
INSERT INTO produk 
(nama_produk, harga, foto, deskripsi, created_at)
VALUES 
('$nama_produk', '$harga', '$foto', '$deskripsi', NOW())
");

header("Location: dashboard.php");
?>
