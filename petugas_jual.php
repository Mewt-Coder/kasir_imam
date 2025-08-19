<?php
require_once "session.php";
require_role("petugas");

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Tambah ke keranjang
if (isset($_POST['add'])) {
    $id   = (int) $_POST['ProdukID'];
    $qty  = max(1, (int) $_POST['JumlahProduk']);

    $stmt = $conn->prepare("SELECT * FROM produk WHERE ProdukID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $produk = $stmt->get_result()->fetch_assoc();

    if ($produk && $produk['Stok'] >= $qty) {
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = $produk;
            $_SESSION['cart'][$id]['JumlahProduk'] = 0;
        }
        $_SESSION['cart'][$id]['JumlahProduk'] += $qty;
    }
}

// Hapus dari keranjang
if (isset($_GET['del'])) {
    unset($_SESSION['cart'][(int)$_GET['del']]);
}

// Checkout
if (isset($_POST['checkout']) && !empty($_SESSION['cart'])) {
    $conn->begin_transaction();

    try {
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['Harga'] * $item['JumlahProduk'];
        }

        $stmt = $conn->prepare("INSERT INTO penjualan (TanggalPenjualan, TotalHarga) VALUES (NOW(), ?)");
        $stmt->bind_param("d", $total);
        $stmt->execute();
        $penjualan_id = $stmt->insert_id;

        $stmt_detail = $conn->prepare("
            INSERT INTO detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal)
            VALUES (?, ?, ?, ?)
        ");
        $stmt_update = $conn->prepare("UPDATE produk SET Stok = Stok - ? WHERE ProdukID = ?");

        foreach ($_SESSION['cart'] as $item) {
            $subtotal = $item['Harga'] * $item['JumlahProduk'];

            $stmt_detail->bind_param("iiid", $penjualan_id, $item['ProdukID'], $item['JumlahProduk'], $subtotal);
            $stmt_detail->execute();

            $stmt_update->bind_param("ii", $item['JumlahProduk'], $item['ProdukID']);
            $stmt_update->execute();
        }

        $conn->commit();
        $_SESSION['cart'] = [];
        header("Location: petugas_struk.php?id=" . $penjualan_id);
        exit;
    } catch (Exception $e) {
        $conn->rollback();
    }
}

$produk_list = $conn->query("SELECT * FROM produk WHERE Stok > 0 ORDER BY NamaProduk ASC");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Jual Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <div class="card">
        <h1>Jual Barang</h1>
        <a class="btn back" href="petugas_dashboard.php" style="margin-bottom:10px;display:inline-block;">⬅ Kembali ke Dashboard</a>
        <form method="post">
            <select name="ProdukID" required>
                <option value="">Pilih Produk</option>
                <?php while ($p = $produk_list->fetch_assoc()): ?>
                    <option value="<?= $p['ProdukID'] ?>">
                        <?= e($p['NamaProduk']) ?> - <?= rupiah($p['Harga']) ?> (stok: <?= $p['Stok'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>
            <input type="number" name="JumlahProduk" value="1" min="1">
            <button class="btn green" type="submit" name="add">Tambah</button>
        </form>
    </div>

    <div class="card">
        <h2>Keranjang</h2>
        <table class="table">
            <tr>
                <th>Nama</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
            <?php $total = 0; ?>
            <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                <?php $sub = $item['Harga'] * $item['JumlahProduk']; $total += $sub; ?>
                <tr>
                    <td><?= e($item['NamaProduk']) ?></td>
                    <td><?= rupiah($item['Harga']) ?></td>
                    <td><?= $item['JumlahProduk'] ?></td>
                    <td><?= rupiah($sub) ?></td>
                    <td><a class="btn danger" href="?del=<?= $id ?>">Hapus</a></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <th colspan="3">Total</th>
                <th><?= rupiah($total) ?></th>
                <th></th>
            </tr>
        </table>
        <form method="post">
            <button class="btn primary" name="checkout" type="submit" <?= empty($_SESSION['cart']) ? 'disabled' : '' ?>>Bayar</button>
        </form>
    </div>

</div>
</body>
</html>
