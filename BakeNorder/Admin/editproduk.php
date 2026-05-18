<?php
session_start();
include "../config/koneksi.php";

// =====================
// PROTECT ADMIN
// =====================
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

// =====================
// VALIDASI ID
// =====================
if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "ID tidak ditemukan!";
    exit;
}

$id = intval($_GET['id']); // biar lebih aman

// =====================
// AMBIL DATA PRODUK
// =====================
$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");

if(!$data || mysqli_num_rows($data) == 0){
    echo "Data produk tidak ditemukan!";
    exit;
}

$p = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>
</head>
<body>

<h2>Edit Produk</h2>

<form action="updateproduk.php" method="POST" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $p['id'] ?>">

<input name="nama_produk" value="<?= htmlspecialchars($p['nama_produk']) ?>" required>
<br><br>

<input name="harga" type="number" value="<?= $p['harga'] ?>" required>
<br><br>

<img src="../assets/<?= $p['foto'] ?>" width="100">
<br><br>

<input type="file" name="foto">
<br><small>Kosongkan jika tidak ingin ganti gambar</small>
<br><br>

<button type="submit">Update</button>
</form>

</body>
</html>