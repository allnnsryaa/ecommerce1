<?php
session_start();
include "connect.php";

// Jika ada parameter id produk (beli satu produk langsung)
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    $username = mysqli_real_escape_string($conn, $_SESSION['username']);
    $order_date = date('Y-m-d H:i:s');
    // Ambil user_id
    $user_query = mysqli_query($conn, "SELECT id FROM users WHERE username='$username' LIMIT 1");
    $user_row = mysqli_fetch_assoc($user_query);
    $user_id = $user_row ? intval($user_row['id']) : NULL;

    // 2. Ambil data produk
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id LIMIT 1");
    $item = mysqli_fetch_assoc($result);
    if ($item) {
        $quantity = 1;
        $price = $item['price'];
        $total_price = $price * $quantity;
        $items_summary = mysqli_real_escape_string($conn, $item['name'] . ' x' . $quantity);
        // 1. Simpan order ke tabel orders
        $user_id_sql = is_null($user_id) ? 'NULL' : $user_id;
        $insert_order = "INSERT INTO orders (user_id, username, total_price, order_date, items) VALUES ($user_id_sql, '$username', $total_price, '$order_date', '$items_summary')";
        if (mysqli_query($conn, $insert_order)) {
            $order_id = mysqli_insert_id($conn);
            $insert_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$order_id', '$product_id', '$quantity', '$price')";
            if (mysqli_query($conn, $insert_item)) {
                echo "<div class='alert-success' style='"
                               ."background: linear-gradient(135deg, #f5f5f5 60%, #e3e3e3 100%);"
                               ."box-shadow: 0 8px 32px rgba(44,62,80,0.18);"
                               ."border: 2.5px solid #232526;"
                             ."padding: 38px 28px;"
                             ."max-width: 380px;"
                             ."border-radius: 22px;"
                             ."margin: 60px auto 0 auto;"
                             ."text-align: center;"
                             ."font-family: 'Segoe UI', 'Montserrat', Arial, sans-serif;"
                             ."animation: popIn 0.7s cubic-bezier(.4,0,.2,1);"
                             ."'>"
                             ."<span style='display:inline-block;margin-bottom:18px;'>"
                               ."<svg width='56' height='56' viewBox='0 0 56 56' fill='none' xmlns='http://www.w3.org/2000/svg'>"
                               ."<circle cx='28' cy='28' r='28' fill='#232526' fill-opacity='0.13'/>"
                               ."<path d='M18 29.5L25 36.5L38 22.5' stroke='#232526' stroke-width='4' stroke-linecap='round' stroke-linejoin='round'/>"
                             ."</svg>"
                             ."</span>"
                               ."<div style='font-size:1.7rem;font-weight:700;color:#232526;margin-bottom:6px;'>Pembelian berhasil!</div>"
                               ."<div style='font-size:1.05rem;color:#232526;opacity:0.85;'>Terima kasih telah berbelanja.<br>Pesanan Anda akan segera diproses.</div>"
                             ."<style>@keyframes popIn{0%{opacity:0;transform:scale(0.85);}100%{opacity:1;transform:scale(1);}}</style>"
                               ."</div>"
                               ."<script>setTimeout(function(){window.location='index.php';},2000);</script>";
                die();
            } else {
                $err = mysqli_error($conn);
                echo "<div style='color:red'>Gagal menyimpan item: $err<br>Query: $insert_item</div>";
                die();
            }
        } else {
            $err = mysqli_error($conn);
            echo "<div style='color:red'>Gagal membuat order: $err<br>Query: $insert_order</div>";
            die();
        }
    } else {
        echo "<div style='color:red'>Produk tidak ditemukan.</div>";
        die();
    }
}
// --- LANJUTAN KODE PHP ---
// Pastikan user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Pastikan keranjang tidak kosong
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p style='text-align:center;margin-top:40px;'>Keranjang kosong. <a href='index.php'>Belanja dulu</a></p>";
    exit();
}

// Ambil data produk dari keranjang
$cart_items = [];
$total = 0;
$ids = implode(',', array_map('intval', $_SESSION['cart']));
$result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $total += $row['price'];
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_SESSION['username']);
    $order_date = date('Y-m-d H:i:s');
    // Ambil user_id
    $user_query = mysqli_query($conn, "SELECT id FROM users WHERE username='$username' LIMIT 1");
    $user_row = mysqli_fetch_assoc($user_query);
    $user_id = $user_row ? intval($user_row['id']) : NULL;
    $user_id_sql = is_null($user_id) ? 'NULL' : $user_id;
    // Hitung total harga
    $total_price = 0;
    foreach ($cart_items as $item) {
        $total_price += $item['price'];
    }
    // Buat ringkasan items
    $items_summary = [];
    foreach ($cart_items as $item) {
        $items_summary[] = $item['name'] . ' x1';
    }
    $items_summary_str = mysqli_real_escape_string($conn, implode(', ', $items_summary));
    // 1. Simpan order ke tabel orders
    $insert_order = "INSERT INTO orders (user_id, username, total_price, order_date, items) VALUES ($user_id_sql, '$username', $total_price, '$order_date', '$items_summary_str')";
    if (mysqli_query($conn, $insert_order)) {
        // 2. Ambil order_id terakhir
        $order_id = mysqli_insert_id($conn);

        // 3. Simpan setiap produk ke order_items
        $all_inserted = true;
        foreach ($cart_items as $item) {
            $product_id = intval($item['id']);
            $quantity = 1; // Jika ada fitur jumlah, ganti sesuai jumlah
            $price = $item['price'];
            $insert_item = "INSERT INTO order_items (order_id, product_id, quantity, price)
                            VALUES ('$order_id', '$product_id', '$quantity', '$price')";
            if (!mysqli_query($conn, $insert_item)) {
                $all_inserted = false;
                $error = "Checkout gagal saat menyimpan item: " . mysqli_error($conn) . "<br>Query: $insert_item";
                break;
            }
        }

        if ($all_inserted) {
            $_SESSION['cart'] = []; // Kosongkan keranjang
            $success = "Checkout berhasil! Pesanan Anda telah diterima.";
        } else {
            if (!$error) $error = "Checkout gagal saat menyimpan item. Silakan coba lagi.";
            echo "<div style='color:red'>$error</div>";
            die();
        }
    } else {
        $error = "Checkout gagal saat menyimpan order: " . mysqli_error($conn) . "<br>Query: $insert_order";
        echo "<div style='color:red'>$error</div>";
        die();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Checkout</h2>
    <?php if ($success) { ?>
        <p style="color:green;text-align:center;"><?php echo $success; ?></p>
        <div style="text-align:center;"><a href="index.php">Kembali ke Beranda</a></div>
    <?php } else { ?>
        <?php if ($error) { ?>
            <p style="color:red;text-align:center;"><?php echo $error; ?></p>
        <?php } ?>
        <table class="cart-table">
            <tr>
                <th>Produk</th>
                <th>Harga</th>
            </tr>
            <?php foreach ($cart_items as $item) { ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>Rp <?php echo number_format($item['price']); ?></td>
            </tr>
            <?php } ?>
            <tr>
                <td><b>Total</b></td>
                <td><b>Rp <?php echo number_format($total); ?></b></td>
            </tr>
        </table>
        <form method="POST" style="max-width:400px;margin:30px auto;">
            <button type="submit" class="checkout-btn">Konfirmasi & Checkout</button>
        </form>
        <a class="back-link" href="cart.php">Kembali ke Keranjang</a>
    <?php } ?>
</body>
</html>