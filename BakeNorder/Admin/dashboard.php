<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

include "../config/koneksi.php";

$produk = mysqli_query($koneksi, "
    SELECT * FROM produk 
    ORDER BY id DESC
");

$pesanan = mysqli_query($koneksi, "
    SELECT 
        p.*,
        py.metode_pembayaran
    FROM pesanan p
    LEFT JOIN pembayaran py ON p.id = py.pesanan_id
    ORDER BY p.id DESC
");

if (!$pesanan) {
    die("Query Pesanan Error: " . mysqli_error($koneksi));
}

$pembayaran = mysqli_query($koneksi, "
    SELECT 
        pembayaran.*,
        pesanan.nama,
        pesanan.status
    FROM pembayaran
    JOIN pesanan ON pembayaran.pesanan_id = pesanan.id
    ORDER BY pembayaran.id DESC
");

if (!$pembayaran) {
    die("Query Pembayaran Error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="icon" type="image/png" href="../assets/logo_kue.jpeg">
</head>
<body>

<?php
define('BAKENORDER', true);
include "../footernav/navbar.php";
?>

<!-- TAMBAH PRODUK -->
<div class="box">
    <h3>Tambah Produk</h3>
    <form action="tambahproduk.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="nama_produk" placeholder="Nama Produk" required>
        <input type="number" name="harga" placeholder="Harga" required>
        <input type="file" name="foto" required>
        <button type="submit">Tambah Produk</button>
    </form>
</div>

<!-- DATA PRODUK -->
<div class="box">
    <h3>Data Produk</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($p = mysqli_fetch_assoc($produk)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($p['nama_produk']) ?></td>
            <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
            <td><img src="../assets/<?= htmlspecialchars($p['foto']) ?>" width="60"></td>
            <td>
                <a href="editproduk.php?id=<?= $p['id'] ?>">Edit</a>
                |
                <a href="hapusproduk.php?id=<?= $p['id'] ?>" onclick="return confirm('Hapus produk ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- DATA PESANAN -->
<div class="box">
    <h3>Pesanan Masuk</h3>
    <table>
        <tr>
            <th>Nama</th>
            <th>Daftar Kue</th>
            <th>Total</th>
            <th>Tanggal Jadi</th>
            <th>Alamat</th>
            <th>Metode</th>
            <th>Status</th>
        </tr>
        <?php while ($ps = mysqli_fetch_assoc($pesanan)): ?>
        <tr>
            <td><?= htmlspecialchars($ps['nama']) ?></td>
            <td>
                <ul style="padding-left:15px;">
                <?php
                $detail = mysqli_query($koneksi, "
                    SELECT dp.*, pr.nama_produk
                    FROM detail_pesanan dp
                    JOIN produk pr ON dp.produk_id = pr.id
                    WHERE dp.pesanan_id = '" . $ps['id'] . "'
                ");
                while ($d = mysqli_fetch_assoc($detail)):
                ?>
                    <li><?= htmlspecialchars($d['nama_produk']) ?> (<?= $d['jumlah'] ?>x)</li>
                <?php endwhile; ?>
                </ul>
            </td>
            <td>Rp <?= number_format($ps['total'], 0, ',', '.') ?></td>
            <td><?= $ps['tanggal_jadi'] ?></td>
            <td><?= htmlspecialchars($ps['alamat']) ?></td>
            <td>
                <?php if (!empty($ps['metode_pembayaran'])): ?>
                    <?= $ps['metode_pembayaran'] ?>
                <?php else: ?>
                    <span style="color:red;">COD</span>
                <?php endif; ?>
            </td>
            <td>
                <form action="tambahstatus.php" method="POST">
                    <input type="hidden" name="id" value="<?= $ps['id'] ?>">
                    <select name="status">
                        <option value="Menunggu" <?= ($ps['status'] == 'Menunggu') ? 'selected' : '' ?>>Menunggu</option>
                        <option value="Selesai"  <?= ($ps['status'] == 'Selesai')  ? 'selected' : '' ?>>Selesai</option>
                        <option value="Ditolak"  <?= ($ps['status'] == 'Ditolak')  ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- DATA PEMBAYARAN -->
<div class="box">
    <h3>Data Pembayaran</h3>
    <table>
        <tr>
            <th>Nama</th>
            <th>Metode</th>
            <th>Status</th>
            <th>Bukti</th>
            <th>Tanggal</th>
        </tr>
        <?php while ($pb = mysqli_fetch_assoc($pembayaran)): ?>
        <tr>
            <td><?= htmlspecialchars($pb['nama']) ?></td>
            <td>
                <?php if (!empty($pb['metode_pembayaran'])): ?>
                    <?= $pb['metode_pembayaran'] ?>
                <?php else: ?>
                    <span style="color:red;">COD</span>
                <?php endif; ?>
            </td>
            <td><?= !empty($pb['status']) ? $pb['status'] : '-' ?></td>
            <td>
                <?php if (!empty($pb['bukti_transfer'])): ?>
                    <img src="../assets/<?= htmlspecialchars($pb['bukti_transfer']) ?>" width="80">
                <?php else: ?>
                    <span style="color:red;">COD</span>
                <?php endif; ?>
            </td>
            <td><?= $pb['tanggal_bayar'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "../footernav/footer.php"; ?>

</body>
</html>