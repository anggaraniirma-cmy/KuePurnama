<?php
session_start();
 
// Ambil index item yang akan dihapus
$index = isset($_GET['index']) ? (int)$_GET['index'] : -1;
 
// Hapus item dari session cart jika index valid
if($index >= 0 && isset($_SESSION['cart'][$index])){
    array_splice($_SESSION['cart'], $index, 1);
}
 
// Redirect kembali ke halaman keranjang
header("Location: ../users/cart.php");
exit;
 