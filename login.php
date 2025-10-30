<?php
session_start();
include "connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        // Asumsi password disimpan dalam bentuk hash
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            // Set session role jika ada kolom role
            if (isset($user['role'])) {
                $_SESSION['role'] = $user['role'];
            } else {
                $_SESSION['role'] = 'user';
            }
            header("Location: index.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Login</h2>
    <?php if ($error) { echo "<p style='color:red;'>$error</p>"; } ?>
    <form method="POST" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
        <div style="margin-top:18px; text-align:center;">
            <span style="display:block; margin-bottom:8px; color:#232526;">Belum punya akun?</span>
            <a href="register.php" class="btn-register-modern" style="display:block; margin:0 auto;">Register</a>
        </div>
    </form>
        <style>
        .btn-register-modern {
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
        .btn-register-modern:hover {
            background: #fff;
            color: #232526;
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 4px 16px rgba(44, 62, 80, 0.12);
        }
        </style>
</body>
</html>