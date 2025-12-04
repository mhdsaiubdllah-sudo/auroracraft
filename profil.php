<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Profil - Aurora Craft</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing:border-box; margin:0; padding:0; font-family:'Poppins', sans-serif; }
    body { background:#f5f5f5; color:#333; }
    a { text-decoration:none; color:inherit; }
    .container { max-width:800px; margin:0 auto; padding:20px; }

    /* Header */
    .site-header { background:#fff; box-shadow:0 3px 8px rgba(0,0,0,0.1); padding:15px 20px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:1000; }
    .logo { height:50px; margin-right:10px; }
    .main-nav a { margin-left:20px; font-weight:500; transition:0.3s; }
    .main-nav a:hover { color:#FF5722; }

    /* Profil Card */
    h1 { text-align:center; color:#FF5722; margin-bottom:30px; }
    .profil-card { background:#fff; padding:30px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.1); max-width:500px; margin:0 auto; text-align:center; }
    .profil-card p { margin-bottom:15px; font-size:16px; }
    .profil-card .btn { display:inline-block; padding:10px 20px; border-radius:8px; background:#FF5722; color:#fff; font-weight:600; transition:0.3s; }
    .profil-card .btn:hover { background:#e64a19; }

    /* Footer */
    .site-footer { text-align:center; padding:20px 0; margin-top:40px; background:#fff; font-size:14px; color:#555; }
  </style>
</head>
<body>
  <header class="site-header">
    <div style="display:flex; align-items:center;">
      <img src="assets/logo.png" class="logo" alt="Aurora Craft">
      <a href="index.php" style="font-weight:600; font-size:20px; color:#333;">Aurora Craft</a>
    </div>
    <nav class="main-nav">
      <a href="index.php">Home</a>
      <a href="produk.php">Produk</a>
      <a href="cart.php">Keranjang (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>)</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <main class="container">
    <h1>Profil Saya</h1>
    <div class="profil-card">
      <p><strong>Nama:</strong> <?= htmlspecialchars($user['nama']) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
      <p><a class="btn" href="index.php">Kembali ke Beranda</a></p>
    </div>
  </main>

  <footer class="site-footer">
    <div>© <?= date('Y') ?> Aurora Craft</div>
  </footer>
</body>
</html>
