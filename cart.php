<?php
session_start();
require_once 'config.php';

// inisialisasi cart
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// aksi tambah / update / hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'tambah') {
        $pid = (int)($_POST['produk_id'] ?? 0);
        $qty = max(1, (int)($_POST['jumlah'] ?? 1));
        if (isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid] += $qty;
        } else {
            $_SESSION['cart'][$pid] = $qty;
        }
        header('Location: cart.php');
        exit;
    } elseif ($aksi === 'update') {
        foreach ($_POST['qty'] as $pid => $q) {
            $pid = (int)$pid;
            $q = (int)$q;
            if ($q <= 0) {
                unset($_SESSION['cart'][$pid]);
            } else {
                $_SESSION['cart'][$pid] = $q;
            }
        }
        header('Location: cart.php');
        exit;
    } elseif ($aksi === 'clear') {
        unset($_SESSION['cart']);
        header('Location: cart.php');
        exit;
    }
}

// ambil data produk
$items = [];
$total = 0.0;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $ids_list = implode(',', array_map('intval', $ids));
    if ($ids_list) {
        $res = mysqli_query($conn, "SELECT * FROM produk WHERE id IN ($ids_list)");
        while ($row = mysqli_fetch_assoc($res)) {
            $row['jumlah'] = $_SESSION['cart'][$row['id']];
            $row['subtotal'] = $row['harga'] * $row['jumlah'];
            $total += $row['subtotal'];
            $items[] = $row;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Keranjang - Aurora Craft</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
* { box-sizing:border-box; margin:0; padding:0; font-family:'Poppins', sans-serif; }
body { background:#f5f5f5; color:#333; }
a { text-decoration:none; color:inherit; }
.container { max-width:1200px; margin:0 auto; padding:20px; }

/* Header */
.site-header { background:#fff; box-shadow:0 3px 8px rgba(0,0,0,0.1); padding:15px 20px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:1000; }
.logo { height:50px; margin-right:10px; }
.main-nav a { margin-left:20px; font-weight:500; transition:0.3s; }
.main-nav a:hover { color:#FF5722; }

/* Keranjang */
h1 { text-align:center; margin-bottom:30px; color:#FF5722; }
.cart-grid { display:flex; flex-direction:column; gap:20px; }
.cart-item { display:flex; align-items:center; background:#fff; padding:15px; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1); gap:15px; }
.cart-item img { width:100px; height:100px; object-fit:cover; border-radius:8px; flex-shrink:0; }

.cart-details { flex:1; display:flex; flex-direction:column; justify-content:space-between; }
.cart-details h3 { font-size:16px; margin-bottom:5px; font-weight:600; }
.cart-details .price { font-weight:600; color:#FF5722; }
.cart-details .subtotal { font-weight:600; color:#FF5722; margin-top:5px; }
.qty-controls { display:flex; align-items:center; gap:5px; margin-top:5px; }
.qty-controls button { width:30px; height:30px; border:none; background:#FF5722; color:#fff; border-radius:6px; cursor:pointer; font-weight:600; }
.qty-controls input { width:50px; text-align:center; border:1px solid #ccc; border-radius:6px; padding:5px; }

/* Total & Actions */
.cart-total { text-align:right; font-size:18px; margin:20px 0; }
.cart-actions { display:flex; flex-wrap:wrap; gap:10px; justify-content:flex-end; }
.btn { padding:8px 15px; border-radius:8px; font-weight:600; cursor:pointer; transition:0.3s; border:none; text-decoration:none; display:inline-block; }
.btn.primary { background:#FF5722; color:#fff; }
.btn.primary:hover { background:#e64a19; }
.btn.outline { background:#fff; color:#FF5722; border:1px solid #FF5722; }
.btn.outline:hover { background:#FF5722; color:#fff; }

/* Footer */
.site-footer { text-align:center; padding:20px 0; margin-top:40px; background:#fff; font-size:14px; color:#555; }
.site-footer .socials a { margin:0 10px; color:#FF5722; font-weight:500; }

/* Responsive */
@media(max-width:768px){
    .cart-item { flex-direction:column; align-items:flex-start; }
    .cart-item img { margin-bottom:10px; width:100%; height:auto; }
    .cart-actions { justify-content:center; }
}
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
<h1>Keranjang Belanja</h1>

<?php if(empty($items)): ?>
    <p>Keranjang kosong. <a href="produk.php">Lanjut belanja</a></p>
<?php else: ?>
    <form method="post">
    <input type="hidden" name="aksi" value="update">
    <div class="cart-grid">
        <?php foreach($items as $it): ?>
        <div class="cart-item">

            <!-- PERBAIKAN GAMBAR -->
            <img src="img/<?= htmlspecialchars($it['gambar'] ?: 'placeholder.png') ?>" 
                 alt="<?= htmlspecialchars($it['nama']) ?>">

            <div class="cart-details">
                <h3><?= htmlspecialchars($it['nama']) ?></h3>
                <div class="price">Harga: Rp <?= number_format($it['harga'],0,',','.') ?></div>
                <div class="qty-controls">
                    <button type="button" onclick="this.nextElementSibling.stepDown();this.nextElementSibling.dispatchEvent(new Event('change'));">-</button>
                    <input type="number" name="qty[<?= $it['id'] ?>]" value="<?= $it['jumlah'] ?>" min="0">
                    <button type="button" onclick="this.previousElementSibling.stepUp();this.previousElementSibling.dispatchEvent(new Event('change'));">+</button>
                </div>
                <div class="subtotal">Subtotal: Rp <?= number_format($it['subtotal'],0,',','.') ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="cart-total">Total: <strong>Rp <?= number_format($total,0,',','.') ?></strong></div>
    <div class="cart-actions">
        <button type="submit" class="btn primary">Update Keranjang</button>
        <a href="checkout.php" class="btn outline">Lanjut ke Checkout</a>
        <form method="post" style="display:inline;">
            <input type="hidden" name="aksi" value="clear">
            <button type="submit" class="btn outline">Kosongkan Keranjang</button>
        </form>
    </div>
    </form>
<?php endif; ?>
</main>

<footer class="site-footer">
    <div>© <?= date('Y') ?> Aurora Craft</div>
    <div class="socials">
      <a href="https://instagram.com/auroracraft" target="_blank">Instagram</a> 
    </div>
</footer>

</body>
</html>



