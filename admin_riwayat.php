<?php
require_once "session.php";
require_role("admin");

$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to']   ?? date('Y-m-d');

$stmt = $conn->prepare("
    SELECT PenjualanID, TanggalPenjualan, TotalHarga
    FROM penjualan
    WHERE DATE(TanggalPenjualan) BETWEEN ? AND ?
    ORDER BY TanggalPenjualan DESC
");
$stmt->bind_param("ss", $from, $to);
$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <div class="card">
        <h1>Riwayat Transaksi</h1>
        <a class="btn" href="admin_dashboard.php" style="margin-bottom:10px;display:inline-block;">⬅ Kembali ke Dashboard</a>
        <form method="get" style="display:flex; gap:10px; align-items:center;">
            <input type="date" name="from" value="<?= e($from) ?>">
            <span>s.d</span>
            <input type="date" name="to" value="<?= e($to) ?>">
            <button class="btn" type="submit">Filter</button>
        </form>
    </div>

    <div class="card">
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Detail</th>
</tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['PenjualanID']) ?></td>
                    <td><?= e($row['TanggalPenjualan']) ?></td>
                    <td><?= rupiah($row['TotalHarga']) ?></td>
                    <td>
                        <a href="petugas_struk.php?id=<?= $row['PenjualanID'] ?>" target="_blank">Lihat Struk</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>
</body>
</html>
