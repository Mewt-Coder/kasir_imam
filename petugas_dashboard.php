<?php
require_once "session.php";
require_role("petugas");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard Petugas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <div class="card">
        <h1>Dashboard Petugas</h1>
        <p>Selamat datang, <b><?= e($_SESSION['user']['username']) ?></b></p>
    </div>

    <div class="card">
        <a class="btn" href="petugas_jual.php">Jual Barang</a>
        <a class="btn del" href="logout.php">Logout</a>
    </div>

</div>
</body>
</html>
