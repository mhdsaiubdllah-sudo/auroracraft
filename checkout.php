<?php
session_start();
require_once 'config.php';

/* ===============================
   WAJIB LOGIN UNTUK CHECKOUT
   =============================== */
if (!isset($_SESSION['user'])) {
    $_SESSION['msg'] = "Silakan login terlebih dahulu untuk melanjutkan checkout.";
    header("Location: login.php");
    exit;
}

/* ===============================
   CEK KERANJANG KOSONG / HILANG
   =============================== */
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    header("Location: cart.php");
    exit;
}

/* ===============================
   AMBIL ITEM DARI SESSION
   =============================== */
$items = [];
$total = 0.0;

$ids = array_keys($_SESSION['cart']);
$ids_list = implode(',', array_map('intval', $ids));

$res = mysqli_query($conn, "SELECT * FROM produk WHERE id IN ($ids_list)");
while ($row = mysqli_fetch_assoc($res)) {
    $qty = $_SESSION['cart'][$row['id']];
    $row['jumlah'] = $qty;
    $row['subtotal'] = $row['harga'] * $qty;
    $total += $row['subtotal'];
    $items[] = $row;
}

$errors = [];
$success = "";

/* ===============================
   PROSES CHECKOUT
   =============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $metode = trim($_POST['metode'] ?? '');

    if ($nama === '' || $alamat === '') {
        $errors[] = "Lengkapi nama dan alamat pengiriman.";
    }

    if (empty($errors)) {
        $user_id = (int)$_SESSION['user']['id'];

        $stmt = mysqli_prepare($conn,
            "INSERT INTO orders (user_id, total, nama_penerima, alamat, metode_pembayaran)
             VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, 'idsss', $user_id, $total, $nama, $alamat, $metode);
        mysqli_stmt_execute($stmt);

        $order_id = mysqli_insert_id($conn);

        // Hapus keranjang setelah checkout
        $_SESSION['cart'] = [];

        $success = "Terima kasih — pesanan Anda telah diterima. Order ID: #$order_id";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Checkout - Aurora Craft</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* { box-sizing:border-box; margin:0; padding:0; font-family:'Poppins', sans-serif; }
body { background:#f5f5f5; color:#333; }
.container { max-width:800px; margin:0 auto; padding:20px; }

/* Header */
.site-header { background:#fff; box-shadow:0 3px 8px rgba(0,0,0,0.1); padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
.logo { height:50px; margin-right:10px; }
.main-nav a { margin-left:20px; font-weight:500; transition:0.3s; }
.main-nav a:hover { color:#FF5722; }

/* Checkout Card */
.checkout-card { background:#fff; padding:30px; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1); width:100%; max-width:600px; margin:auto; }
.checkout-card h1 { text-align:center; color:#FF5722; margin-bottom:20px; }
.checkout-card h3 { color:#FF5722; margin-bottom:10px; }
.checkout-card ul li { margin-bottom:8px; }
.checkout-card input, .checkout-card textarea, .checkout-card select {
    width:100%; padding:10px; border-radius:6px; border:1px solid #ccc; font-size:14px;
}
.checkout-card button { padding:10px; background:#FF5722; color:#fff; border:none; border-radius:8px; font-weight:600; cursor:pointer; }
.checkout-card button:hover { background:#e64a19; }

/* Alerts */
.alert { background:#ffcccc; color:#900; padding:10px; border-radius:8px; margin-bottom:15px; }
.success { background:#ccffcc; color:#060; padding:10px; border-radius:8px; margin-bottom:15px; text-align:center; }

.site-footer { text-align:center; padding:20px 0; background:#fff; margin-top:40px; color:#555; }
</style>
</head>
<body>

<header class="site-header">
  <div style="display:flex; align-items:center;">
    <img src="assets/logo.png" class="logo">
    <a href="index.php" style="font-weight:600; font-size:20px; color:#333;">Aurora Craft</a>
  </div>

  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="produk.php">Produk</a>

    <!-- AMAN: Tidak error meski cart kosong -->
    <a href="cart.php">
        Keranjang (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>)
    </a>

    <a href="profil.php">Profil</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<main class="container">
  <div class="checkout-card">
    <h1>Checkout</h1>

    <!-- Error -->
    <?php if($errors): foreach($errors as $e): ?>
      <div class="alert"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; endif; ?>

    <!-- Sukses -->
    <?php if($success): ?>
      <div class="success"><?= htmlspecialchars($success) ?></div>
      <p style="text-align:center;"><a href="index.php">Kembali ke Beranda</a></p>

    <?php else: ?>

      <h3>Ringkasan Pesanan</h3>
      <ul>
        <?php foreach($items as $it): ?>
          <li><?= htmlspecialchars($it['nama']) ?> x <?= $it['jumlah'] ?> — Rp <?= number_format($it['subtotal'],0,',','.') ?></li>
        <?php endforeach; ?>
      </ul>

      <p><strong>Total: Rp <?= number_format($total,0,',','.') ?></strong></p>

      <form method="post">
        <label>Nama Penerima
          <input type="text" name="nama" required value="<?= htmlspecialchars($_SESSION['user']['nama']) ?>">
        </label>

        <label>Alamat Pengiriman
          <textarea name="alamat" required></textarea>
        </label>

        <label>Metode Pembayaran
          <select name="metode" id="metode">
            <option value="Transfer Bank - BNI">Transfer Bank - BNI</option>
            <option value="Transfer Bank - BCA">Transfer Bank - BCA</option>
            <option value="Transfer Bank - Mandiri">Transfer Bank - Mandiri</option>
            <option value="COD">COD</option>
            <option value="E-Wallet - OVO">E-Wallet - OVO</option>
            <option value="E-Wallet - GoPay">E-Wallet - GoPay</option>
            <option value="E-Wallet - Dana">E-Wallet - Dana</option>
            <option value="Virtual Account">Virtual Account</option>
          </select>
        </label>

        <div id="instruksi" style="background:#f2f2f2; padding:10px; border-radius:6px;">
            Instruksi pembayaran akan muncul di sini.
        </div>

        <button type="submit">Konfirmasi & Checkout</button>
      </form>

    <?php endif; ?>
  </div>
</main>

<footer class="site-footer">
  <div>© <?= date('Y') ?> Aurora Craft</div>
</footer>

<script>
const metode = document.getElementById('metode');
const instruksi = document.getElementById('instruksi');

function updateInstruksi() {
  const val = metode.value;
  let text = '';

  switch(val){
    case 'Transfer Bank - BNI': text = 'Transfer ke BNI 123456789 a/n Aurora Craft'; break;
    case 'Transfer Bank - BCA': text = 'Transfer ke BCA 987654321 a/n Aurora Craft'; break;
    case 'Transfer Bank - Mandiri': text = 'Transfer ke Mandiri 1122334455 a/n Aurora Craft'; break;
    case 'COD': text = 'Bayar di tempat saat kurir datang.'; break;
    case 'E-Wallet - OVO': text = 'Pembayaran melalui OVO: 0812-xxxx-xxxx'; break;
    case 'E-Wallet - GoPay': text = 'Pembayaran melalui GoPay: 0812-xxxx-xxxx'; break;
    case 'E-Wallet - Dana': text = 'Pembayaran melalui Dana: 0812-xxxx-xxxx'; break;
    case 'Virtual Account': text = 'Virtual Account akan dikirim via email.'; break;
  }

  instruksi.textContent = text;
}

metode.addEventListener('change', updateInstruksi);
updateInstruksi();
</script>

</body>
</html>
