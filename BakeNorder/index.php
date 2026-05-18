<?php
session_start();
include "config/koneksi.php";

$produk = mysqli_query($koneksi,"SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BakeNOrder</title>
<link rel="stylesheet" href="css/index.css">
<link rel="icon" type="image/png" href="assets/logo_kue.jpeg">
</head>

<body>

<?php
define('BAKENORDER', true); // ← tambah ini
include "footernav/navbar.php";
?>


<!-- ================== CONTAINER ================== -->
<div class="container">

    <!-- ===== LEFT ===== -->
    <div class="left">

        <!-- TERLARIS -->
        <div class="box">
            <h3>Terlaris</h3>
            <div class="menu-grid">
            <?php 
            $terlaris = mysqli_query($koneksi,"SELECT * FROM produk LIMIT 4");
            while($t = mysqli_fetch_assoc($terlaris)):
            ?>
                <div class="card">
                    <img src="assets/<?= $t['foto'] ?>">
                    <strong><?= $t['nama_produk'] ?></strong>
                    <p>Rp <?= number_format($t['harga'],0,',','.') ?></p>

                    <form action="konfigurasi/tambahcart.php" method="GET">
                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                        <input type="number" name="jumlah" value="1" min="1" style="width:60px;">
                        <button type="submit">+ Keranjang</button>
                    </form>
                </div>
            <?php endwhile; ?>
            </div>
        </div>

        <!-- MENU -->
        <div class="box">
             <h3>
                Menu 
                <?php if (isset($_GET['menu']) && $_GET['menu'] == 'all'): ?>
                <a href="index.php"class="lihatsemuanya">Sembunyikan</a>
                <?php else: ?>
                <a href="?menu=all" class="lihatsemuanya">Lihat semuanya ></a>
                <?php endif; ?>
             </h3>

            <div id="semuaProduk" style="<?= isset($_GET['menu']) ? 'display:block' : 'display:none' ?>">
                <div class="menu-grid">
                <?php while($m = mysqli_fetch_assoc($produk)): ?>
                    <div class="card">
                        <img src="assets/<?= $m['foto'] ?>">
                        <strong><?= $m['nama_produk'] ?></strong>
                        <p>Rp <?= number_format($m['harga'],0,',','.') ?></p>

                        <form action="konfigurasi/tambahcart.php" method="GET">
                            <input type="hidden" name="id" value="<?= $m['id'] ?>">
                            <input type="number" name="jumlah" value="1" min="1" style="width:60px;">
                            <button type="submit">+ Keranjang</button>
                        </form>
                    </div>
                <?php endwhile; ?>
                </div>
            </div>
        </div>

</div>
    <!-- ===== END LEFT ===== -->


    <!-- ===== RIGHT (FORM) ===== -->
    <div class="right">
        <div class="box form">
            <h3>Formulir Pesanan</h3>

            <form action="konfigurasi/simpan_pesanan.php" method="POST" enctype="multipart/form-data">

                <input name="nama" placeholder="Nama" required>

                <?php if(!empty($_SESSION['cart'])): ?>
                    <h4>Pesanan Kamu:</h4>
                    <ul style="padding-left:18px;">
                    <?php 
                    $total = 0;
                    foreach($_SESSION['cart'] as $item): 
                        $subtotal = $item['harga'] * $item['jumlah'];
                        $total += $subtotal;
                    ?>
                        <li>
                            <?= htmlspecialchars($item['nama']) ?> 
                            (<?= $item['jumlah'] ?>x) 
                            - Rp <?= number_format($subtotal,0,',','.') ?>
                        </li>
                    <?php endforeach; ?>
                    </ul>

                    <p><strong>Total: Rp <?= number_format($total,0,',','.') ?></strong></p>
                    <input type="hidden" name="total" value="<?= $total ?>">
                <?php else: ?>
                    <p style="color:red;">Keranjang kosong, silakan pilih produk dulu</p>
                <?php endif; ?>

                <label>Pilih Tanggal Jadi</label>
                <input type="date" name="tanggal_jadi" required>

                <textarea name="alamat" placeholder="Masukkan Alamat lengkap" required></textarea>

                <select name="metode_pembayaran" required>
                    <option value="">Metode pembayaran</option>
                    <option>COD</option>
                    <option>Transfer</option>
                </select>

                <label>Upload Bukti Transfer jika transfer</label>
                <input type="file" name="bukti" accept="image/*">

                <button>Kirim</button>

            </form>
        </div>
    </div>
    <!-- ===== END RIGHT ===== -->

</div>
<!-- ================= END CONTAINER ================= -->

<?php
include "footernav/footer.php";
?>
</body>
</html>