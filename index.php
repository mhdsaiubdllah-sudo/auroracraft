<?php
session_start();
require_once 'config.php';

// Ambil produk terbaru
$res = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC LIMIT 5");
$products = mysqli_fetch_all($res, MYSQLI_ASSOC);

// Jika kosong pakai mock
if (empty($products)) {
    $products = [
        ['id'=>1,'nama'=>'Gelang Macrame','harga'=>35000,'gambar'=>'gelang.jpg'],
        ['id'=>2,'nama'=>'Tempat Pensil Rajut','harga'=>35000,'gambar'=>'pensil1.jpg'],
        ['id'=>3,'nama'=>'Tempat Pensil Rajut','harga'=>35000,'gambar'=>'pensil2.jpg'],
        ['id'=>4,'nama'=>'DIY Kit Dream Catcher','harga'=>35000,'gambar'=>'dc1.jpg'],
        ['id'=>5,'nama'=>'DIY Kit Dream Catcher','harga'=>35000,'gambar'=>'dc2.jpg'],
    ];
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aurora Craft - Home</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* === GLOBAL === */
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'Poppins', sans-serif; background:#f3f3f3; color:#333; }

/* === HEADER === */
header {
    background:white;
    padding:12px 30px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
    position:sticky;
    top:0;
    z-index:1000;
}
.navbar {
    display:flex;
    align-items:center;
    justify-content:space-between;
}
.logo { height:50px; margin-right:10px; }
.menu a {
    margin-left:25px;
    font-weight:500;
    color:#333;
}
.menu a:hover { color:#ff6a33; }
.btn-login {
    background:#cc5522;
    padding:7px 16px;
    color:white;
    border-radius:6px;
    font-weight:600;
    margin-left:15px;
}

/* === HERO SLIDER === */
.hero { margin:20px auto; width:100%; max-width:1200px; }
.slider { position:relative; width:100%; }
.slide {
    width:100%;
    height:260px;
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    border-radius:12px;
    display:none;
}
.slide.active { display:block; }
.dot-wrap { text-align:center; margin-top:10px; }
.dot {
    width:10px; height:10px;
    display:inline-block;
    background:#bbb;
    border-radius:50%;
    margin:0 4px;
}
.dot.active { background:#ff6a33; }

/* === SECTION TITLE === */
.section-title {
    font-size:22px;
    margin-bottom:20px;
    margin-top:25px;
    color:#cc5522;
    font-weight:600;
}

/* === PRODUK CARD === */
.product-grid {
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:22px;
}
.card {
    width:210px;
    background:white;
    padding:14px;
    border-radius:14px;
    text-align:center;
    box-shadow:0 4px 12px rgba(0,0,0,0.12);
}
.card img {
    width:100%;
    height:140px;
    object-fit:cover;
    border-radius:10px;
    margin-bottom:10px;
}
.card h3 { font-size:14px; font-weight:500; margin-bottom:6px; }
.price { color:#cc5522; font-weight:600; margin-bottom:10px; }
.btn {
    padding:6px 12px;
    font-size:14px;
    background:#cc5522;
    color:white;
    border-radius:8px;
}
.btn.outline {
    background:white;
    border:1px solid #cc5522;
    color:#cc5522;
}

/* === TESTIMONIAL === */
.testi-box {
    background:white;
    padding:18px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    margin-bottom:15px;
}

/* === FOOTER === */
footer {
    margin-top:40px;
    background:#222;
    color:white;
    padding:25px 0;
    text-align:center;
}

.footer-title {
    font-size:18px;
    margin-bottom:18px;
    font-weight:600;
}

/* === SOCIAL ICON BULAT SESUAI GAMBAR === */
.social-icons a {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:42px;
    height:42px;
    margin:0 8px;
    background:white;
    color:#222;
    border-radius:50%;
    font-size:20px;
    transition:0.3s;
}
.social-icons a:hover {
    background:#ff6a33;
    color:white;
}

footer p {
    margin-top:12px;
    font-size:14px;
    color:#ccc;
}
</style>

</head>
<body>

<!-- ================= HEADER ================= -->
<header>
    <div class="navbar">
        <div style="display:flex; align-items:center;">
            <img src="assets/logo.png" class="logo">
            <strong style="font-size:20px;">Aurora Craft</strong>
        </div>

        <div class="menu">
            <a href="index.php" style="color:#ff6a33;font-weight:600;">Home</a>
            <a href="produk.php">Produk</a>
            <a href="cart.php">Keranjang (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>)</a>

            <?php if(isset($_SESSION['user'])): ?>
                <a href="profil.php">Profil</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="register.php">Daftar</a>
                <a href="login.php" class="btn-login">Login</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- ================= HERO ================= -->
<div class="hero">
    <div class="slider">
        <div class="slide active" style="background-image:url('img/banner1.jpg')"></div>
        <div class="slide" style="background-image:url('img/banner2.jpg')"></div>
        <div class="slide" style="background-image:url('img/banner3.jpg')"></div>
    </div>

    <div class="dot-wrap">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
    </div>
</div>

<div class="container" style="max-width:1200px; margin:auto;">

    <!-- ================= PRODUK TERBARU ================= -->
    <h2 class="section-title">Produk Terbaru</h2>

    <div class="product-grid">
        <?php foreach($products as $p): ?>
        <div class="card">
            <img src="img/<?= htmlspecialchars($p['gambar']) ?>">

            <h3><?= htmlspecialchars($p['nama']) ?></h3>
            <p class="price">Rp <?= number_format($p['harga'],0,',','.') ?></p>

            <a href="detail.php?id=<?= $p['id'] ?>" class="btn">Detail</a>
            <form action="cart.php" method="post" style="display:inline;">
                <input type="hidden" name="produk_id" value="<?= $p['id'] ?>">
                <input type="hidden" name="aksi" value="tambah">
                <button class="btn outline">Tambah</button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ================= TESTIMONIAL ================= -->
    <h2 class="section-title" style="margin-top:40px;">Testimoni Pelanggan</h2>

    <div class="testi-box">
        "Gelang Macrame sangat bagus, finishing rapi dan pengiriman cepat!"
        <div style="margin-top:8px;color:#777;font-size:14px;">- Rina, Jakarta</div>
    </div>

    <div class="testi-box">
        "Produk rapih, cocok untuk hadiah. Recommended banget!"
        <div style="margin-top:8px;color:#777;font-size:14px;">- Ahmad, Surabaya</div>
    </div>

</div>

<!-- ================= FOOTER BARU (VERSI SESUAI GAMBAR) ================= -->
<footer style="margin-top:40px; background:#fff; color:#333; padding:25px 0; text-align:center;">

    <p style="font-size:15px; margin-bottom:10px; color:#444;">
        © 2025 Aurora Craft
    </p>

    <div style="font-size:18px; margin-top:5px; font-weight:500;">
        <a href="https://instagram.com" target="_blank" 
           style="color:#ff6a33; text-decoration:none; margin-right:18px;">Instagram</a>

    </div>

</footer>


<!-- ================= SLIDER SCRIPT ================= -->
<script>
let slides = document.querySelectorAll('.slide');
let dots = document.querySelectorAll('.dot');
let i = 0;

setInterval(() => {
    slides[i].classList.remove('active');
    dots[i].classList.remove('active');

    i = (i + 1) % slides.length;

    slides[i].classList.add('active');
    dots[i].classList.add('active');
}, 3500);
</script>

</body>
</html>
