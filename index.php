<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "connect.php";
// Jika belum login, redirect ke login.php
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

if (!isset($conn) || !$conn) {
    die("Koneksi ke database gagal. Pastikan file connect.php benar dan MySQL berjalan.");
}

$products = mysqli_query($conn, "SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="navbar">
    <div class="nav-title">CONVERSE</div>
    <div class="nav-links">
        <?php if(isset($_SESSION['username'])) { ?>
            <span style="color:#fff;">Halo, <?php echo $_SESSION['username']; ?></span>
            <?php if(isset($_SESSION['role']) && $_SESSION['role']==='admin') { ?>
                <a href="admin.php">Admin</a>
            <?php } ?>
            <a href="logout.php">Logout</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php } ?>
        <a href="cart.php">Keranjang</a>
    </div>
</div>

<h2>Daftar Produk</h2>

<div class="product-list">
    <?php if($products && mysqli_num_rows($products) > 0) {
        while($row = mysqli_fetch_assoc($products)) { ?>
        <div class="product">
            <img src="<?php echo $row['image_url']; ?>" alt="<?php echo $row['name']; ?>" width="100"><br>
            <b><?php echo $row['name']; ?></b><br>
            Rp <?php echo number_format($row['price']); ?><br>
            <div style="display:flex;gap:10px;margin-top:10px;">
                <a href="checkout.php?id=<?php echo $row['id']; ?>" class="btn-beli">Beli</a>
                <a href="cart.php?id=<?php echo $row['id']; ?>" class="btn-cart-produk">Tambah ke Keranjang</a>
            </div>
</body>
</html>
        </div>
    <?php } 
    } else {
        echo '<p>Tidak ada produk.</p>';
    }
    ?>
</div>

</body>
</html>
