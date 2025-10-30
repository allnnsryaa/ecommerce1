<?php
$conn = mysqli_connect("localhost","root","","db_ecommerce");
if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
// Debug: tampilkan database yang sedang digunakan
if (isset($_GET['debugdb'])) {
    $db_selected = mysqli_query($conn, "SELECT DATABASE() as db");
    $row = mysqli_fetch_assoc($db_selected);
    echo "<div style='background:#ffe;border:1px solid #cc0;padding:8px;margin:8px;'>Database aktif: <b>" . htmlspecialchars($row['db']) . "</b></div>";
}
?>
