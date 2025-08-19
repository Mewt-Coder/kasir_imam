<?php
require_once "session.php";
require_role("admin");

$message = "";
$success = false;

// Proses tambah barang
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['NamaProduk']);
    $harga = (float) $_POST['Harga'];
    $stok  = (int) $_POST['Stok'];

    if ($nama && $harga > 0) {
        $stmt = $conn->prepare("
            INSERT INTO produk (NamaProduk, Harga, Stok)
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("sdi", $nama, $harga, $stok);
        $stmt->execute();
        $message = "Barang berhasil ditambahkan.";
        $success = true; // tandai sudah sukses
    } else {
        $message = "Nama dan harga wajib diisi.";
    }
}

// Ambil daftar produk terbaru
$produk = $conn->query("SELECT * FROM produk ORDER BY ProdukID DESC");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <div class="card">
        <h1>Tambah Barang</h1>
        <a class="btn" href="admin_dashboard.php" style="margin-bottom:10px;display:inline-block;">⬅ Kembali ke Dashboard</a>

        <?php if ($message): ?>
            <div class="notice"><?= e($message) ?></div>
        <?php endif; ?>

        <?php if (!$success): ?>
            <form method="post">
                <label>Nama Produk</label><br>
                <input type="text" name="NamaProduk" required><br><br>

                <label>Harga</label><br>
                <input type="number" name="Harga" step="0.01" required><br><br>

                <label>Stok</label><br>
                <input type="number" name="Stok" value="0" min="0"><br><br>

                <button class="btn" type="submit">Simpan</button>
            </form>
        <?php else: ?>
            <a class="btn" href="admin_tambah_barang.php">Tambah Barang Lagi</a>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Daftar Produk</h2>
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
            <?php while ($row = $produk->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['ProdukID']) ?></td>
                    <td><?= e($row['NamaProduk']) ?></td>
                    <td><?= rupiah($row['Harga']) ?></td>
                    <td><?= e($row['Stok']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>
</body>
</html>
