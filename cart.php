<?php
session_start();
include "connect.php";

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Tambah produk ke keranjang
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (!in_array($id, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $id;
    }
    header("Location: cart.php");
    exit();
}

// Hapus produk dari keranjang
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    $_SESSION['cart'] = array_diff($_SESSION['cart'], [$remove_id]);
    header("Location: cart.php");
    exit();
}

// Ambil detail produk dari database
$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_map('intval', $_SESSION['cart']));
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
    while ($row = mysqli_fetch_assoc($result)) {
        $cart_items[] = $row;
        $total += $row['price'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Keranjang Belanja</h2>
    <?php if (empty($cart_items)) { ?>
        <div class="empty-cart-modern" style="text-align:center;">
            <span style="font-size:32px;display:block;margin-bottom:10px;">🛒</span>
            <span style="font-size:20px;display:block;margin-bottom:18px;">Keranjang kosong</span>
            <a href="index.php" class="btn-beli" style="display:inline-block;min-width:160px;">Belanja dulu</a>
        </div>
    <?php } else { ?>
        <table class="cart-table">
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($cart_items as $item) { ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>Rp <?php echo number_format($item['price']); ?></td>
                <td>
                    <a href="cart.php?remove=<?php echo $item['id']; ?>">Hapus</a>
                </td>
            </tr>
            <?php } ?>
            <tr>
                <td><b>Total</b></td>
                <td colspan="2"><b>Rp <?php echo number_format($total); ?></b></td>
            </tr>
        </table>
        <form action="checkout.php" method="get" style="max-width:400px;margin:30px auto;">
            <button type="submit" class="checkout-btn">Checkout</button>
        </form>
    <?php } ?>
    <a class="back-link" href="index.php">Kembali ke Daftar Produk</a>
</body>
</html>