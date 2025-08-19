<?php
require_once "session.php";
require_role("admin");

$message = "";

// Proses update stok
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int) $_POST['ProdukID'];
    $stok = (int) $_POST['Stok'];

    $stmt = $conn->prepare("UPDATE produk SET Stok = ? WHERE ProdukID = ?");
    $stmt->bind_param("ii", $stok, $id);
    $stmt->execute();

    $message = "Stok berhasil diperbarui.";
}

$produk = $conn->query("SELECT * FROM produk ORDER BY NamaProduk ASC");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Stok Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <div class="card">
        <h1>Stok Barang</h1>
        <a class="btn" href="admin_dashboard.php" style="margin-bottom:10px;display:inline-block;">⬅ Kembali ke Dashboard</a>
        <?php if ($message): ?>
            <div class="notice"><?= e($message) ?></div>
        <?php endif; ?>

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Update</th>
            </tr>
            <?php while ($row = $produk->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['ProdukID']) ?></td>
                    <td><?= e($row['NamaProduk']) ?></td>
                    <td><?= rupiah($row['Harga']) ?></td>
                    <td><?= e($row['Stok']) ?></td>
                    <td>
                        <form method="post" style="display:inline-flex; gap:5px;">
                            <input type="hidden" name="ProdukID" value="<?= $row['ProdukID'] ?>">
                            <input type="number" name="Stok" value="<?= $row['Stok'] ?>" min="0">
                            <button class="btn" type="submit">Simpan</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>
</body>
</html>
