<?php
// الاتصال بقاعدة البيانات
$conn = mysqli_connect("localhost", "root", "", "shop2026");
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
$collections = ["Nike", "Adidas", "Puma", "Jordan"]; // مثال للأقسام
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>MS SHOES 2026</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f7f8fa; font-family: 'Poppins', sans-serif; }

/* Navbar */
.navbar { background: #fff; padding: 13px 0; border-bottom: 1px solid #eee; }
.navbar-brand { font-weight: 900; font-size: 26px; color: #000 !important; }
.nav-link { font-weight: 600; color: #000 !important; font-size: 16px; padding: 10px 18px; }
.nav-link:hover { opacity: 0.6; }

/* Hero Banner */
.hero-banner { width: 100%; height: 600px; position: relative; overflow: hidden; }
.hero-img { width: 100%; height: 100%; object-fit: cover; filter: brightness(60%); transition: transform 0.5s ease; }
.hero-banner:hover .hero-img { transform: scale(1.1); }
.hero-text { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: #fff; }
.hero-text h1 { font-size: 48px; font-weight: 900; text-transform: uppercase; letter-spacing: 2px; text-shadow: 2px 2px 8px rgba(0,0,0,0.6); }
.hero-text p { margin-top: 10px; font-size: 20px; font-weight: 500; text-shadow: 1px 1px 6px rgba(0,0,0,0.6); }
.hero-text .btn { border-radius: 12px; padding: 12px 25px; font-weight: 700; transition: 0.3s; }
.hero-text .btn:hover { background-color: #444; transform: translateY(-3px); }

/* Collections */
.collections-title { font-weight: 800; font-size: 24px; margin: 40px 0 15px; text-align: center; }
.collections { display: flex; justify-content: center; gap: 22px; overflow-x: auto; padding: 10px; }
.collection-item { text-align: center; flex-shrink: 0; cursor: pointer; transition: transform 0.3s; }
.collection-item img { width: 75px; height: 75px; background: #fff; border-radius: 50%; padding: 12px; object-fit: contain; box-shadow: 0 4px 10px rgba(0,0,0,0.15); transition: 0.3s; }
.collection-item img:hover { transform: scale(1.15) rotate(5deg); }
.collection-item span { display: block; margin-top: 8px; font-size: 13px; font-weight: 600; color: #333; }

/* Products */
.shoe-card { border-radius: 16px; overflow: hidden; background: #fff; transition: 0.3s ease; border: none; cursor: pointer; }
.shoe-card:hover { transform: translateY(-6px); box-shadow: 0 12px 20px rgba(0,0,0,0.2); }
.shoe-img { height: 220px; object-fit: cover; transition: 0.3s; }
.shoe-card:hover .shoe-img { transform: scale(1.08); }
.card-body h5 { font-weight: 700; }
.price { font-size: 20px; font-weight: 800; color: #000; }
.btn-dark { border-radius: 10px; background: #000; padding: 9px; font-weight: 600; transition: 0.3s; }
.btn-dark:hover { background-color: #333; transform: translateY(-2px); }

/* Responsive */
@media(max-width:576px){
    .hero-banner{ height: 300px; }
    .hero-text h1{ font-size: 28px; }
    .hero-text p{ font-size: 16px; }
    .collection-item img{ width: 60px; height: 60px; }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">SHOP-AYOUB45</a>
    <img src="vv.png" height="80px" alt="">
  </div>
</nav>

<!-- Hero Banner -->
<div class="container-fluid p-0">
    <div class="hero-banner">
        <img src="https://wallpapers.com/images/hd/jordan-shoes-4k-b2jdj8vbdz8s5fel.jpg" class="hero-img">
        <div class="hero-text">
            <h1>MANORE STORE 2026</h1>
            <p>أفضل الأحذية بجودة عالية</p>
            <a href="#products" class="btn btn-dark btn-lg mt-3">تسوق الآن</a>
        </div>
    </div>
</div>
<br><br>
<!-- Collections -->


<!-- Products -->
<div class="container mt-4" id="products">
    <h3 class="fw-bold mb-3">أحدث المنتجات</h3>
    <div class="row g-4">
        <?php while($p = mysqli_fetch_assoc($products)): ?>
<div class="col-6">
                <div class="card shoe-card shadow-sm">

                    <!-- Carousel -->
                    <div id="carousel<?= $p['id'] ?>" class="carousel slide">
                        <div class="carousel-inner">
                            <?php for($i=1;$i<=3;$i++):
                                $imgField = "image$i";
                                if(!empty($p[$imgField])): ?>
                                    <div class="carousel-item <?= $i==1?'active':'' ?>">
                                        <img src="<?= $p[$imgField] ?>" class="d-block w-100 shoe-img">
                                    </div>
                            <?php endif; endfor; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?= $p['id'] ?>" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carousel<?= $p['id'] ?>" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark"></span>
                        </button>
                    </div>

                    <div class="card-body text-center">
                        <h5><?= $p['name'] ?></h5>
                        <p class="price"><?= $p['price'] ?> DH</p>
                        <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-dark w-100">شراء</a>
                    </div>

                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-center text-white mt-5 p-3">
    © 2026 SHOES SHOP — جميع الحقوق محفوظة
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
