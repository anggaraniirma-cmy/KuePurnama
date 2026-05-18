<?php
if (!defined('BAKENORDER')) {
    header("Location: ../index.php");
    exit;
}
?>
<style>
    /* ===== HEADER ===== */
header{
    background:#fff;
    padding:10px 40px;
}
.navbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
}
.logo{
    display:flex;
    align-items:center;
    gap:10px;
}
.logo img{width:45px}
nav a{
    margin-left:25px;
    text-decoration:none;
    color:#8B5A2B;
    font-weight:600;
}
/* ===== LOGO TEXT ===== */
.logo strong{
    font-size:14px;
    font-weight:800;
    color:#000;
    line-height:1.1;
    letter-spacing:0.5px;
}

.logo strong small{
    display:block;
    font-size:10px;
    font-weight:700;
    color:#000;
    letter-spacing:1px;
}
</style>

<header>
<div class="navbar">

    <div class="logo">
        <img src="/BakeNOrder/assets/logo_kue-removebg-preview.png">
        <strong>
            BakeNOrder<br>
            <small>CAKE AND COOKIES</small>
        </strong>
    </div>

    <nav>

    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>

        <!-- NAVBAR ADMIN -->
        <a href="#">Dashboard Admin</a>
        <a href="/BakeNOrder/konfigurasi/logout.php">Logout</a>

    <?php else: ?>

        <!-- NAVBAR USER -->
        <a href="/BakeNOrder/index.php">Home</a>
        <a href="/BakeNOrder/users/nota.php">Pesanan</a>
        <a href="/BakeNOrder/users/cart.php">🛒</a>

        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="/BakeNOrder/konfigurasi/logout.php" class="kontak">
                Logout
            </a>
        <?php else: ?>
            <a href="/BakeNOrder/users/login.php" class="kontak">
                Login
            </a>
        <?php endif; ?>

    <?php endif; ?>

    </nav>

</div>
</header>