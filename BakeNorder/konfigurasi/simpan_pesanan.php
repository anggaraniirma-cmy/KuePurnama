<?php
session_start();
include "../config/koneksi.php";

// CEK LOGIN
if(!isset($_SESSION['user_id'])){
    header("Location: ../users/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$nama = $_POST['nama'];
$tanggal_jadi = $_POST['tanggal_jadi'];
$alamat = $_POST['alamat'];
$metode = $_POST['metode_pembayaran']; // tetap diambil dari form
$total = $_POST['total'];

// ============================
// 1. SIMPAN PESANAN 
// ============================
mysqli_query($koneksi,"INSERT INTO pesanan 
(user_id,nama,tanggal_jadi,alamat,total)
VALUES
('$user_id','$nama','$tanggal_jadi','$alamat','$total')");

// ambil id pesanan
$pesanan_id = mysqli_insert_id($koneksi);

// ============================
// 2. SIMPAN DETAIL PRODUK
// ============================
if(!empty($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $item){

        $produk_id = $item['id'];
        $jumlah = $item['jumlah'];
        $subtotal = $item['harga'] * $item['jumlah'];

        mysqli_query($koneksi,"INSERT INTO detail_pesanan
        (pesanan_id,produk_id,jumlah,subtotal)
        VALUES
        ('$pesanan_id','$produk_id','$jumlah','$subtotal')");
    }
}

// ============================
// 3. UPLOAD BUKTI TRANSFER
// ============================
$nama_baru = NULL;

if(!empty($_FILES['bukti']['name'])){
    $nama_file = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];

    $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png'];

    if(in_array($ext, $allowed)){
        $nama_baru = time() . "_" . $nama_file;
        move_uploaded_file($tmp, "../assets/" . $nama_baru);
    }
}

// ============================
// 4. SIMPAN PEMBAYARAN 
// ============================
mysqli_query($koneksi,"INSERT INTO pembayaran
(pesanan_id,metode_pembayaran,status,bukti_transfer,tanggal_bayar)
VALUES
('$pesanan_id','$metode','Menunggu','$nama_baru',NOW())");

// ============================
// 5. KOSONGKAN CART
// ============================
unset($_SESSION['cart']);

// ============================
// 6. REDIRECT
// ============================
header("Location: ../users/nota.php");
exit;
?>