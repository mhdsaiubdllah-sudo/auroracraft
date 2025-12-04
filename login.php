<?php
session_start();
require_once 'config.php';

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($conn)) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $pesan = "Lengkapi email dan password.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, nama, email, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = ['id'=>$user['id'], 'nama'=>$user['nama'], 'email'=>$user['email']];
            header('Location: index.php');
            exit;
        } else {
            $pesan = "Email atau password salah.";
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Aurora Craft</title>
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
.login-card {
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
h2 {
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
.btn-primary {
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
.btn-primary:hover {
    background-color: #e64a19;
}
.alert-danger {
    background-color: #f8d7da;
    color: #842029;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.form-footer, .register-info {
    margin-top: 15px;
}
.forgot-password-link, .register-link {
    color: #FF5722;
    text-decoration: none;
    font-weight: 500;
}
.forgot-password-link:hover, .register-link:hover {
    text-decoration: underline;
}
@media (max-width: 480px) {
    .login-card {
        padding: 30px 20px;
    }
}
</style>
</head>
<body>
<div class="login-card">
    <div class="logo-title">Aurora Craft</div>
    <h2>Masuk ke Akun Anda</h2>

    <?php if($pesan): ?>
        <div class="alert-danger"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="contoh@email.com" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Masukkan password Anda" required>
        </div>
        <button type="submit" class="btn-primary">MASUK</button>
    </form>

    <div class="form-footer">
        <a href="#" class="forgot-password-link">Lupa Password?</a>
    </div>
    <div class="register-info">
        <p>Belum punya akun? <a href="register.php" class="register-link">Daftar Sekarang</a></p>
    </div>
</div>
</body>
</html>
