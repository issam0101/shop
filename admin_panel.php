<?php
session_start();
if(!isset($_SESSION['admin_logged'])) { header("Location: login.php"); exit; }

include ('config.php');

// عرض المنتجات
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");

// استقبال الطلبات من product.php
if(isset($_POST['product_id'])){
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $color = $_POST['product_color'];
    $size = $_POST['product_size'];
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];

    $stmt = $conn->prepare("INSERT INTO orders (product_id, product_name, price, color, size, fullname, phone, address) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("isssssss", $product_id, $product_name, $product_price, $color, $size, $fullname, $phone, $address);
    $stmt->execute();

    echo "<script>alert('تم إضافة الطلب بنجاح'); window.location='admin_panel.php';</script>";
}

// جلب الطلبات
$orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم - متجر الأحذية</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand">المسؤول - <?=htmlspecialchars($_SESSION['admin_user'])?></a>
        <div>
            <a href="admin_add.php" class="btn btn-success me-2">إضافة منتج</a>
            <a href="logout.php" class="btn btn-outline-secondary">تسجيل الخروج</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
<h4>المنتجات</h4>
<div class="table-responsive">
<table class="table table-striped table-bordered">
<thead>
<tr>
    <th>رقم المنتج</th>
    <th>الاسم</th>
    <th>السعر</th>
    <th>الصور</th>
    <th>إجراءات</th>
</tr>
</thead>
<tbody>
<?php while($p = $products->fetch_assoc()): ?>
<tr>
    <td><?=$p['id']?></td>
    <td><?=htmlspecialchars($p['name'])?></td>
    <td><?=$p['price']?> د.م</td>
    <td>
        <img src="<?=$p['image1']?>" width="50">
        <img src="<?=$p['image2']?>" width="50">
        <img src="<?=$p['image3']?>" width="50">
    </td>
    <td>
        <a class="btn btn-sm btn-primary" href="edit_product.php?id=<?=$p['id']?>">تعديل</a>
        <a class="btn btn-sm btn-danger" href="delete_product.php?id=<?=$p['id']?>" onclick="return confirm('هل أنت متأكد؟')">حذف</a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<h4 class="mt-5">الطلبات</h4>
<div class="table-responsive">
<table class="table table-striped table-bordered">
<thead>
<tr>
    <th>رقم الطلب</th>
    <th>اسم العميل</th>
    <th>رقم الهاتف</th>
    <th>العنوان</th>
    <th>اللون</th>
    <th>المقاس</th>
    <th>المنتج</th>
    <th>السعر</th>
    <th>تاريخ الطلب</th>
</tr>
</thead>
<tbody>
<?php while($o = $orders->fetch_assoc()): ?>
<tr>
    <td><?=$o['id']?></td>
    <td><?=htmlspecialchars($o['fullname'])?></td>
    <td><?=$o['phone']?></td>
    <td><?=htmlspecialchars($o['address'])?></td>
    <td><?=htmlspecialchars($o['color'])?></td>
    <td><?=htmlspecialchars($o['size'])?></td>
    <td><?=htmlspecialchars($o['product_name'])?></td>
    <td><?=$o['price']?> د.م</td>
    <td><?=$o['created_at']?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</body>
</html>
