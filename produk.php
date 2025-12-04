<?php
session_start();
require_once 'config.php';

$res = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
$products = mysqli_fetch_all($res, MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Produk - Aurora Craft</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin:0; padding:0; font-family: 'Poppins', sans-serif; }
    body { background:#f5f5f5; color:#333; }
    a { text-decoration:none; color:inherit; }
    .container { max-width:1200px; margin:0 auto; padding:20px; }

    /* Header */
    .site-header { background:#fff; box-shadow:0 3px 8px rgba(0,0,0,0.1); padding:15px 20px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:1000; }
    .logo { height:50px; margin-right:10px; }
    .main-nav a { margin-left:20px; font-weight:500; transition:0.3s; }
    .main-nav a:hover { color:#FF5722; }

    /* Judul */
    h1 { text-align:center; margin-bottom:30px; color:#FF5722; }

    /* Grid produk */
    .grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(220px,1fr)); gap:25px; }

    /* Card */
    .card { background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.1); transition:transform 0.3s, box-shadow 0.3s; }
    .card:hover { transform:translateY(-5px); box-shadow:0 10px 20px rgba(0,0,0,0.15); }
    .card img { width:100%; height:180px; object-fit:cover; }
    .card-body { padding:15px; }
    .card-body h3 { font-size:18px; margin-bottom:8px; font-weight:600; }
    .price { color:#FF5722; font-weight:600; margin-bottom:10px; }
    .desc { font-size:14px; color:#555; margin-bottom:10px; min-height:40px; }

    .actions { display:flex; justify-content:space-between; align-items:center; }
    .btn { display:inline-block; padding:6px 12px; border-radius:8px; font-size:13px; font-weight:600; text-align:center; cursor:pointer; transition:0.3s; }
    .btn.primary { background:#FF5722; color:#fff; }
    .btn.primary:hover { background:#e64a19; }
    .btn.outline { background:#fff; color:#FF5722; border:1px solid #FF5722; }
    .btn.outline:hover { background:#FF5722; color:#fff; }

    /* Footer */
    .site-footer { text-align:center; padding:20px 0; margin-top:40px; background:#fff; font-size:14px; color:#555; }
    .site-footer .socials a { margin:0 10px; color:#FF5722; font-weight:500; }
    
    /* Responsive */
    @media(max-width:768px){ .card img{ height:150px; } }
  </style>
</head>
<body>

<header class="site-header">
  <div style="display:flex; align-items:center;">
    <img src="assets/logo.png" alt="Aurora Craft" class="logo">
    <a href="index.php" style="font-weight:600; font-size:20px; color:#333;">Aurora Craft</a>
  </div>
  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="produk.php">Produk</a>
    <a href="cart.php">Keranjang (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>)</a>
    <?php if(isset($_SESSION['user'])): ?>
      <a href="profil.php">Profil</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="register.php">Daftar</a>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>
</header>

<main class="container">
  <h1>Katalog Produk</h1>
  <div class="grid">
    <?php foreach($products as $p): ?>
      <div class="card">

        <!-- PERBAIKAN FOTO PRODUK -->
        <img 
          src="img/<?= htmlspecialchars($p['gambar'] ?: 'placeholder.png') ?>" 
          alt="<?= htmlspecialchars($p['nama']) ?>"
        >

        <div class="card-body">
          <h3><?= htmlspecialchars($p['nama']) ?></h3>
          <p class="price">Rp <?= number_format($p['harga'],0,',','.') ?></p>
          <p class="desc"><?= nl2br(htmlspecialchars(substr($p['deskripsi'],0,100))) ?>...</p>
          
          <div class="actions">
            <a class="btn primary" href="detail.php?id=<?= $p['id'] ?>">Lihat Detail</a>

            <form action="cart.php" method="post" style="display:inline;">
              <input type="hidden" name="produk_id" value="<?= $p['id'] ?>">
              <input type="hidden" name="aksi" value="tambah">
              <button type="submit" class="btn outline">Tambah</button>
            </form>
          </div>

        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>

<footer class="site-footer">
  <div>© <?= date('Y') ?> Aurora Craft</div>
  <div class="socials">
    <a href="https://instagram.com/auroracraft" target="_blank">Instagram</a>
  </div>
</footer>

</body>
</html>
