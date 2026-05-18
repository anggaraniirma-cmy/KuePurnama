<?php
session_start();
include "../config/koneksi.php";

$id = $_GET['id'];
$jumlah = isset($_GET['jumlah']) ? (int)$_GET['jumlah'] : 1;

// ambil data produk dari database
$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
$produk = mysqli_fetch_assoc($data);

// cek kalau produk ditemukan
if(!$produk){
    header("Location: ../index.php");
    exit;
}

// cek cart sudah ada atau belum
if(isset($_SESSION['cart'][$id])){
    $_SESSION['cart'][$id]['jumlah'] += $jumlah;
} else {
    $_SESSION['cart'][$id] = [
        'id' => $produk['id'],
        'nama' => $produk['nama_produk'],
        'harga' => $produk['harga'],
        'jumlah' => $jumlah
    ];
}

// balik ke halaman utama
header("Location: ../index.php?menu=all");
exit;
?>