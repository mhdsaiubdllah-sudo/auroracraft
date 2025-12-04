<?php
session_start();
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($res);

if (!$product) {
    echo "Produk tidak ditemukan.";
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title><?= htmlspecialchars($product['nama']) ?> - Aurora Craft</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
* { box-sizing:border-box; margin:0; padding:0; font-family:'Poppins', sans-serif; }
body { background:#f5f5f5; color:#333; min-height:100vh; display:flex; flex-direction:column; }
a { text-decoration:none; color:inherit; }

/* Header */
.site-header { background:#fff; box-shadow:0 3px 8px rgba(0,0,0,0.1); padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
.logo { height:50px; margin-right:10px; }
.main-nav a { margin-left:20px; font-weight:500; transition:0.3s; }
.main-nav a:hover { color:#FF5722; }

/* Main */
main.container { flex:1; display:flex; justify-content:center; align-items:flex-start; padding:40px 20px; }

/* Product Detail */
.product-detail { display:flex; gap:30px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1); max-width:900px; width:100%; }
.pd-image img { width:400px; max-width:100%; border-radius:12px; object-fit:cover; }
.pd-info { flex:1; display:flex; flex-direction:column; }
.pd-info h1 { font-size:26px; color:#FF5722; margin-bottom:10px; }
.pd-info .price { font-size:20px; color:#FF5722; font-weight:600; margin-bottom:15px; }
.pd-info p { margin-bottom:15px; line-height:1.6; }
.pd-info form { display:flex; align-items:center; gap:10px; margin-top:10px; }
.pd-info input[type="number"] { width:70px; padding:5px; border-radius:6px; border:1px solid #ccc; text-align:center; }
.pd-info button { padding:8px 15px; border:none; background:#FF5722; color:#fff; border-radius:8px; font-weight:600; cursor:pointer; transition:0.3s; }
.pd-info button:hover { background:#e64a19; }

/* Footer */
.site-footer { text-align:center; padding:20px 0; background:#fff; font-size:14px; color:#555; }
.site-footer .socials a { margin:0 10px; color:#FF5722; font-weight:500; }

/* Responsive */
@media(max-width:768px){
    .product-detail { flex-direction:column; align-items:center; text-align:center; }
    .pd-image img { margin-bottom:15px; }
    .pd-info form { flex-direction:column; gap:10px; }
}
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
  <div class="product-detail">
    <div class="pd-image">
      <img src="<?= htmlspecialchars($product['gambar'] ? 'img/'. $product['gambar'] : 'img/placeholder.png') ?>" alt="<?= htmlspecialchars($product['nama']) ?>">
    </div>
    <div class="pd-info">
      <h1><?= htmlspecialchars($product['nama']) ?></h1>
      <div class="price">Rp <?= number_format($product['harga'],0,',','.') ?></div>
      <p><?= nl2br(htmlspecialchars($product['deskripsi'])) ?></p>

      <form action="cart.php" method="post">
        <label>Jumlah:
          <input type="number" name="jumlah" value="1" min="1">
        </label>
        <input type="hidden" name="produk_id" value="<?= $product['id'] ?>">
        <input type="hidden" name="aksi" value="tambah">
        <button type="submit">Tambah ke Keranjang</button>
      </form>
    </div>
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
