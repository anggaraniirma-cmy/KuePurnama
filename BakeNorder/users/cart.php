<?php
session_start();
include "../config/koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Keranjang Belanja | BakeNOrder</title>
<link rel="icon" type="image/png" href="../assets/logo_kue.jpeg">
<link rel="stylesheet" href="../css/cart.css">
</head>
<body>
 
<?php
define('BAKENORDER', true); // ← tambah ini
include "../config/koneksi.php";
include "../footernav/navbar.php";
?>
 
<div class="container">
<div class="box">
    <h3>🛒 Keranjang Belanja</h3>
 
    <?php if(empty($_SESSION['cart'])): ?>
        <div class="empty">
            <p>Keranjang kamu masih kosong</p>
            <a href="../index.php" class="btn-back">← Kembali Belanja</a>
        </div>
 
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $total = 0;
            foreach($_SESSION['cart'] as $index => $item):
                $subtotal = $item['harga'] * $item['jumlah'];
                $total += $subtotal;
            ?>
            <tr>
                <td><?= htmlspecialchars($item['nama']) ?></td>
                <td>Rp <?= number_format($item['harga'],0,',','.') ?></td>
                <td><?= $item['jumlah'] ?></td>
                <td>Rp <?= number_format($subtotal,0,',','.') ?></td>
                <td>
                    <a href="../konfigurasi/hapuscart.php?index=<?= $index ?>"
                       class="btn-hapus"
                       onclick="return confirm('Hapus <?= htmlspecialchars($item['nama']) ?> dari keranjang?')">
                        🗑 Hapus
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="4">Total</td>
                    <td>Rp <?= number_format($total,0,',','.') ?></td>
                </tr>
            </tfoot>
        </table>
 
        <div class="actions">
            <a href="../index.php" class="btn-back">← Kembali Belanja</a>
 
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="../index.php" class="btn-checkout">Checkout</a>
            <?php else: ?>
                <a href="../users/login.php" class="btn-login">Login dulu untuk Checkout</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
</div>
 
<?php
include "../footernav/footer.php";
?>
 
</body>
</html>
