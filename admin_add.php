<?php
session_start();
if(empty($_SESSION['admin_logged'])) { header("Location: login.php"); exit; }
include('config.php');

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $original_price = $_POST['original_price'];
    $price = $_POST['price'];

    // رفع الصور
    $images = [];
    for($i=1;$i<=3;$i++){
        $imgField = "image$i";
        if(!empty($_FILES[$imgField]['name'])){
            $imgName = time()."_".$_FILES[$imgField]['name'];
            $tmp = $_FILES[$imgField]['tmp_name'];
            $path = "uploads/".$imgName;
            move_uploaded_file($tmp,$path);
            $images[$i] = $path;
        } else {
            $images[$i] = "";
        }
    }

    // إدخال المنتج الأساسي
    $stmt = $conn->prepare("INSERT INTO products (name, original_price, price, image1, image2, image3) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssssss", $name, $original_price, $price, $images[1], $images[2], $images[3]);
    $stmt->execute();
    $product_id = $stmt->insert_id;

    // إدخال الألوان
    if(!empty($_POST['colors'])){
        foreach($_POST['colors'] as $color){
            $stmt2 = $conn->prepare("INSERT INTO product_colors (product_id, color) VALUES (?,?)");
            $stmt2->bind_param("is", $product_id, $color);
            $stmt2->execute();
        }
    }

    // إدخال المقاسات
    if(!empty($_POST['sizes'])){
        foreach($_POST['sizes'] as $size){
            $stmt3 = $conn->prepare("INSERT INTO product_sizes (product_id, size) VALUES (?,?)");
            $stmt3->bind_param("is", $product_id, $size);
            $stmt3->execute();
        }
    }

    echo "<script>alert('تم إضافة المنتج بنجاح'); window.location='admin_panel.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إضافة منتج جديد</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f2f4f8; font-family: 'Open Sans', sans-serif; direction: rtl; }
.card { max-width: 700px; margin: 30px auto; padding: 20px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
</style>
</head>
<body>

<div class="container">
<div class="card">
<h3 class="text-center mb-4">إضافة منتج جديد</h3>

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label class="form-label">اسم المنتج</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">السعر الأصلي</label>
        <input type="number" step="0.01" name="original_price" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">السعر الحالي</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
    </div>

    <!-- الصور -->
    <div class="mb-3">
        <label class="form-label">الصورة 1</label>
        <input type="file" name="image1" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">الصورة 2</label>
        <input type="file" name="image2" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">الصورة 3</label>
        <input type="file" name="image3" class="form-control">
    </div>

    <!-- الألوان -->
    <div class="mb-3">
        <label class="form-label">الألوان المتاحة</label>
        <input type="text" name="colors[]" class="form-control mb-2" placeholder="اللون 1">
        <input type="text" name="colors[]" class="form-control mb-2" placeholder="اللون 2">
        <input type="text" name="colors[]" class="form-control mb-2" placeholder="اللون 3">
        <input type="text" name="colors[]" class="form-control mb-2" placeholder="اللون 4">

        <small class="text-muted">يمكنك إضافة أكثر من لون بكتابة كل لون في خانة جديدة</small>
    </div>

    <!-- المقاسات -->
    <div class="mb-3">
        <label class="form-label">المقاسات المتاحة</label>
        <input type="text" name="sizes[]" class="form-control mb-2" placeholder="المقاس 1">
        <input type="text" name="sizes[]" class="form-control mb-2" placeholder="المقاس 2">
        <input type="text" name="sizes[]" class="form-control mb-2" placeholder="المقاس 3">
        <input type="text" name="sizes[]" class="form-control mb-2" placeholder="المقاس 4">

        <small class="text-muted">يمكنك إضافة أكثر من مقاس بكتابة كل مقاس في خانة جديدة</small>
    </div>

    <button type="submit" name="add" class="btn btn-success w-100">إضافة المنتج</button>

</form>
</div>
</div>

</body>
</html>
