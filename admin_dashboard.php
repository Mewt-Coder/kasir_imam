<?php
require_once "session.php";
require_role("admin");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <div class="card">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, <b><?= e($_SESSION['user']['username']) ?></b></p>
    </div>

    <div class="card">
        <a class="btn" href="admin_tambah_barang.php">Tambah Barang</a>
        <a class="btn" href="admin_stok.php">Stok Barang</a>
        <a class="btn" href="admin_riwayat.php">Riwayat Transaksi</a>
        <a class="btn del" href="logout.php">Logout</a>
    </div>

</div>
</body>
</html>
