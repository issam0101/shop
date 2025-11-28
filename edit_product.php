<?php
session_start();
if(empty($_SESSION['admin_logged'])) { header("Location: login.php"); exit; }

include ('config.php');

if(!isset($_GET['id'])) { die("المنتج غير موجود"); }

$id = intval($_GET['id']);
$p = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
if(!$p) die("المنتج غير موجود");

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $original_price = $_POST['original_price'];
    $price = $_POST['price'];
    $color = $_POST['color'];
    $size = $_POST['size'];

    $images = [];
    for($i=1;$i<=3;$i++){
        $imgField = "image$i";
        if(!empty($_FILES[$imgField]['name'])){
            if(!empty($p[$imgField]) && file_exists($p[$imgField])) unlink($p[$imgField]);
            $imgName = time()."_".$_FILES[$imgField]['name'];
            $tmp = $_FILES[$imgField]['tmp_name'];
            $path = "uploads/".$imgName;
            move_uploaded_file($tmp,$path);
            $images[$i] = $path;
        } else {
            $images[$i] = $p[$imgField];
        }
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, original_price=?, price=?, color=?, size=?, image1=?, image2=?, image3=? WHERE id=?");
    $stmt->bind_param("ssssssssi", $name, $original_price, $price, $color, $size, $images[1], $images[2], $images[3], $id);
    $stmt->execute();

    echo "<script>alert('تم تحديث المنتج بنجاح'); window.location='admin_panel.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تعديل المنتج</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<h3 class="text-center mb-4">تعديل المنتج</h3>
<form method="POST" enctype="multipart/form-data" class="card p-4 shadow">

    <div class="mb-3">
        <label class="form-label">اسم المنتج</label>
        <input type="text" name="name" value="<?= $p['name'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">السعر الأصلي</label>
        <input type="number" step="0.01" name="original_price" value="<?= $p['original_price'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">السعر الحالي</label>
        <input type="number" step="0.01" name="price" value="<?= $p['price'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">اللون</label>
        <input type="text" name="color" value="<?= $p['color'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">المقاس</label>
        <input type="text" name="size" value="<?= $p['size'] ?>" class="form-control" required>
    </div>

    <?php for($i=1;$i<=3;$i++): ?>
    <div class="mb-3">
        <label class="form-label">الصورة <?=$i?></label><br>
        <img src="<?= $p["image$i"] ?>" width="100" class="mb-2"><br>
        <input type="file" name="image<?=$i?>" class="form-control">
    </div>
    <?php endfor; ?>

    <button type="submit" name="update" class="btn btn-primary w-100">تحديث المنتج</button>
</form>
</div>

</body>
</html>
