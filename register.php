<?php
session_start();
require_once 'config.php';

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $pesan = "Lengkapi semua field.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Email tidak valid.";
    } elseif ($password !== $password2) {
        $pesan = "Password dan konfirmasi tidak cocok.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $pesan = "Email sudah terdaftar.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $hash);
            mysqli_stmt_execute($stmt);

            // login otomatis
            $user_id = mysqli_insert_id($conn);
            $_SESSION['user'] = ['id' => $user_id, 'nama' => $nama, 'email' => $email];
            header('Location: index.php'); // arahkan ke beranda
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar - Aurora Craft</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body {
    margin:0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(to bottom right, #FF5722, #FF8A50);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.register-card {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    width: 100%;
    max-width: 400px;
    padding: 40px;
    text-align: center;
}
.logo-title {
    color: #FF5722;
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 10px;
}
h1 {
    color: #333;
    margin-bottom: 25px;
}
.form-group {
    text-align: left;
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    margin-bottom: 5px;
    color: #555;
    font-weight: 500;
}
.form-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s;
}
.form-group input:focus {
    border-color: #FF5722;
    outline: none;
    box-shadow: 0 0 5px rgba(255,87,34,0.3);
}
.btn {
    width: 100%;
    padding: 12px;
    background-color: #FF5722;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}
.btn:hover {
    background-color: #e64a19;
}
.alert {
    background-color: #f8d7da;
    color: #842029;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.form-footer {
    margin-top: 15px;
}
a {
    color: #FF5722;
    text-decoration: none;
    font-weight: 500;
}
a:hover {
    text-decoration: underline;
}
@media (max-width: 480px) {
    .register-card {
        padding: 30px 20px;
    }
}
</style>
</head>
<body>
<div class="register-card">
    <div class="logo-title">Aurora Craft</div>
    <h1>Buat Akun</h1>

    <?php if($pesan): ?>
        <div class="alert"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password2" required>
        </div>
        <button type="submit" class="btn">Daftar</button>
    </form>

    <div class="form-footer">
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</div>
</body>
</html>
