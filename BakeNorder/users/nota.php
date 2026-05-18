<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$data = mysqli_query($koneksi, "
    SELECT 
        p.*,
        p.status AS status_pesanan,
        py.metode_pembayaran,
        py.bukti_transfer
    FROM pesanan p
    LEFT JOIN pembayaran py ON p.id = py.pesanan_id
    WHERE p.user_id = '$user_id'
    ORDER BY p.id DESC
");

if (!$data) {
    die("Query Error : " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Pesanan</title>
    <link rel="stylesheet" href="../css/nota.css">
    <link rel="icon" type="image/png" href="../assets/logo_kue.jpeg">
</head>
<body>

<?php
define('BAKENORDER', true);
include "../footernav/navbar.php";
?>

<div class="container">

    <?php while ($p = mysqli_fetch_assoc($data)): ?>
    <div class="nota">

        <h3>Pesanan</h3>

        <div class="row">Nama: <?= htmlspecialchars($p['nama']) ?></div>
        <div class="row">Tanggal Jadi: <?= $p['tanggal_jadi'] ?></div>
        <div class="row">Alamat: <?= htmlspecialchars($p['alamat']) ?></div>

        <div class="row">
            Metode Pembayaran:
            <?php if (!empty($p['metode_pembayaran'])): ?>
                <?= $p['metode_pembayaran'] ?>
            <?php else: ?>
                <span style="color:red;">COD</span>
            <?php endif; ?>
        </div>

        <div class="row">
            Status:
            <?= !empty($p['status_pesanan']) ? $p['status_pesanan'] : 'Menunggu' ?>
        </div>

        <?php if (!empty($p['bukti_transfer'])): ?>
        <div class="row">
            <img src="../assets/<?= htmlspecialchars($p['bukti_transfer']) ?>" width="120">
        </div>
        <?php endif; ?>

        <br>
        <strong>Daftar Pesanan:</strong>
        <ul style="padding-left:18px;">
        <?php
        $detail = mysqli_query($koneksi, "
            SELECT 
                dp.*,
                pr.nama_produk,
                pr.harga
            FROM detail_pesanan dp
            JOIN produk pr ON dp.produk_id = pr.id
            WHERE dp.pesanan_id = '" . $p['id'] . "'
        ");

        if ($detail && mysqli_num_rows($detail) > 0):
            while ($d = mysqli_fetch_assoc($detail)):
                $subtotal = $d['harga'] * $d['jumlah'];
        ?>
            <li>
                <?= htmlspecialchars($d['nama_produk']) ?>
                (<?= $d['jumlah'] ?>x)
                - Rp <?= number_format($subtotal, 0, ',', '.') ?>
            </li>
        <?php
            endwhile;
        else:
        ?>
            <li style="color:red;">Produk tidak ditemukan</li>
        <?php endif; ?>
        </ul>

        <br>
        <div class="row">
            <strong>Total Bayar: Rp <?= number_format($p['total'], 0, ',', '.') ?></strong>
        </div>

        <div class="status">
            <?php if (($p['status_pesanan'] ?? '') == 'Selesai'): ?>
                <span style="color:green;">✔ Pesanan Selesai</span>
            <?php elseif (($p['status_pesanan'] ?? '') == 'Ditolak'): ?>
                <span style="color:red;">❌ Pesanan Ditolak</span>
            <?php else: ?>
                <span style="color:orange;">⏳ Pesanan Menunggu</span>
            <?php endif; ?>
        </div>

    </div>
    <?php endwhile; ?>

</div>

<?php include "../footernav/footer.php"; ?>

</body>
</html>