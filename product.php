<?php

$conn = mysqli_connect("localhost", "root", "", "shop2026");

// التأكد من وجود id المنتج
if(!isset($_GET['id'])){
    echo "المنتج غير موجود"; exit;
}

$id = intval($_GET['id']);

// معالجة الفورم قبل عرض الصفحة
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $color = $_POST['product_color'];
    $size = $_POST['product_size'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];

    $stmt = $conn->prepare("INSERT INTO orders (product_id, product_name, product_price, fullname, phone, address, color, size) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("isssssss", $id, $product_name, $product_price, $fullname, $phone, $address, $color, $size);
    $stmt->execute();

    $success = "تمت عملية الشراء بنجاح!";
}

// جلب بيانات المنتج
$sql = "SELECT * FROM products WHERE id=$id";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result) == 0){ echo "المنتج غير موجود"; exit; }
$p = mysqli_fetch_assoc($result);

// جلب الألوان المتاحة
$colors = [];
$colorRes = mysqli_query($conn, "SELECT color FROM product_colors WHERE product_id=$id");
while($row = mysqli_fetch_assoc($colorRes)){
    $colors[] = $row['color'];
}

// جلب المقاسات المتاحة
$sizes = [];
$sizeRes = mysqli_query($conn, "SELECT size FROM product_sizes WHERE product_id=$id");
while($row = mysqli_fetch_assoc($sizeRes)){
    $sizes[] = $row['size'];
}
?>


<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title><?= $p['name'] ?> - متجر الأحذية</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f2f4f8; direction: rtl; font-family: 'Open Sans', sans-serif; }
.container { display: flex; justify-content: center; flex-direction: column; padding: 15px; }
.card { border-radius: 18px; max-width: 600px; width: 100%; margin-bottom: 20px; background: #fff; padding: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.card:hover { transform: translateY(-5px); box-shadow: 0 12px 25px rgba(0,0,0,0.15); }
.carousel-item img { width: 100%; height: 400px; object-fit: cover; border-radius: 12px; transition: transform 0.3s ease; }
.carousel-item img:hover { transform: scale(1.05); }
h2 { text-align: center; font-weight: 700; margin-bottom: 10px; }
.price { color: #28a745; font-size: 1.3rem; font-weight: 700; text-align: center; margin-bottom: 20px; }
.btn-dark { display: block; margin-top: 15px; width: 100%; border-radius: 10px; padding: 10px; font-weight: 600; }
</style>
</head>
<body>

<div class="container mt-2">
<div class="card p-2">

    <!-- Carousel -->
    <div id="carouselProduct" class="carousel slide mb-4">
        <div class="carousel-inner">
            <?php for($i=1;$i<=3;$i++):
                $imgField = "image$i";
                if(!empty($p[$imgField])): ?>
                <div class="carousel-item <?= $i==1?'active':'' ?>">
                    <img src="<?= $p[$imgField] ?>" class="d-block w-100" alt="صورة المنتج">
                </div>
            <?php endif; endfor; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselProduct" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselProduct" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle"></span>
        </button>
    </div>

    <h2><?= $p['name'] ?></h2>
    <p class="price">السعر: <?= $p['price'] ?> د.م</p>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">الاسم الكامل</label>
            <input type="text" name="fullname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">رقم الهاتف</label>
            <input type="tel" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">العنوان</label>
            <textarea name="address" class="form-control" rows="3" required></textarea>
        </div>

        <!-- اللون Dropdown -->
        <div class="mb-3">
            <label class="form-label">اللون</label>
            <select name="product_color" class="form-control" required>
                <option value="">اختر اللون</option>
                <?php foreach($colors as $color): ?>
                    <option value="<?= $color ?>"><?= $color ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- المقاس Dropdown -->
        <div class="mb-3">
            <label class="form-label">المقاس</label>
            <select name="product_size" class="form-control" required>
                <option value="">اختر المقاس</option>
                <?php foreach($sizes as $size): ?>
                    <option value="<?= $size ?>"><?= $size ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Hidden inputs -->
        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
        <input type="hidden" name="product_name" value="<?= $p['name'] ?>">
        <input type="hidden" name="product_price" value="<?= $p['price'] ?>">

        <button type="submit" class="btn btn-dark">اشتري</button>
    </form>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
