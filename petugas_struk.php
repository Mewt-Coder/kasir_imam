<?php
require_once "session.php";
require_login();

$id = (int) $_GET['id'];

$stmt = $conn->prepare("
    SELECT * FROM penjualan
    WHERE PenjualanID = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$penjualan = $stmt->get_result()->fetch_assoc();

$stmt_detail = $conn->prepare("
    SELECT d.*, p.NamaProduk, p.Harga
    FROM detailpenjualan d
    JOIN produk p ON d.ProdukID = p.ProdukID
    WHERE d.PenjualanID = ?
");
$stmt_detail->bind_param("i", $id);
$stmt_detail->execute();
$detail = $stmt_detail->get_result();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Penjualan</title>
    <link rel="stylesheet" href="style.css">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
<div class="container">

    <div class="card">
        <h1>Struk Penjualan</h1>
        <p>ID Transaksi: <?= e($penjualan['PenjualanID']) ?></p>
        <p>Tanggal: <?= e($penjualan['TanggalPenjualan']) ?></p>

        <table class="table">
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
            <?php while ($row = $detail->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['NamaProduk']) ?></td>
                    <td><?= rupiah($row['Harga']) ?></td>
                    <td><?= $row['JumlahProduk'] ?></td>
                    <td><?= rupiah($row['Subtotal']) ?></td>
                </tr>
            <?php endwhile; ?>
            <tr>
                <th colspan="3">Total</th>
                <th><?= rupiah($penjualan['TotalHarga']) ?></th>
            </tr>
        </table>

        <div class="no-print" style="margin-top:15px;">
            <button class="btn" onclick="window.print()">Cetak</button>
            <a class="btn" href="<?= $_SESSION['user']['role'] == 'admin' ? 'admin_riwayat.php' : 'petugas_dashboard.php' ?>">Kembali</a>
        </div>
    </div>

</div>
</body>
</html>
