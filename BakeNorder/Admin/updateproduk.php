<?php
include "../config/koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama_produk'];
$harga = $_POST['harga'];

// cek apakah upload gambar baru
if($_FILES['foto']['name'] != ""){
    
    $nama_file = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $nama_baru = time() . "_" . $nama_file;
    move_uploaded_file($tmp, "../assets/" . $nama_baru);

    mysqli_query($koneksi,"UPDATE produk SET
    nama_produk='$nama',
    harga='$harga',
    foto='$nama_baru'
    WHERE id='$id'");

} else {

    mysqli_query($koneksi,"UPDATE produk SET
    nama_produk='$nama',
    harga='$harga'
    WHERE id='$id'");
}

// balik ke dashboard
header("Location: dashboard.php");
exit;
?>