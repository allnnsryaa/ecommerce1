<?php
session_start();
include "connect.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // Validasi sederhana
    if (empty($email) || empty($username) || empty($password) || empty($confirm)) {
        $error = "Semua field harus diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif ($password !== $confirm) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        // Cek apakah username atau email sudah ada
        $query = "SELECT * FROM users WHERE username='$username' OR email='$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $error = "Username atau email sudah digunakan!";
        } else {
            // Simpan user baru
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = "INSERT INTO users (email, username, password) VALUES ('$email', '$username', '$hash')";
            if (mysqli_query($conn, $insert)) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Registrasi gagal. Silakan coba lagi.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Register</h2>
    <?php if ($error) { echo "<p style='color:red;'>$error</p>"; } ?>
    <?php if ($success) { echo "<p style='color:green;'>$success</p>"; } ?>
    <form method="POST" action="">
        <label>Email:</label><br>
        <input type="email" name="email" required><br>
        <label>Username:</label><br>
        <input type="text" name="username" required><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br>
        <label>Konfirmasi Password:</label><br>
        <input type="password" name="confirm" required><br><br>
        <button type="submit">Register</button>
        <div style="margin-top:18px; text-align:center;">
            <span style="display:block; margin-bottom:8px; color:#232526;">Sudah punya akun?</span>
            <a href="login.php" class="btn-login-modern" style="display:block; margin:0 auto;">Login</a>
        </div>
    </form>
        <style>
        .btn-login-modern {
            display: block;
            margin: 18px auto 0 auto;
            padding: 10px 0;
            width: 100%;
            background: #232526;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(44, 62, 80, 0.08);
            transition: background 0.2s, color 0.2s, transform 0.2s;
            text-align: center;
        }
        .btn-login-modern:hover {
            background: #fff;
            color: #232526;
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 4px 16px rgba(44, 62, 80, 0.12);
        }
        </style>
</body>
</html>