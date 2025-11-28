<?php
session_start();
$conn = mysqli_connect("sql301.infinityfree.com", "if0_40530061", "otY8pkAnv6", "if0_40530061_shop2026");

if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit;
}
ini_set('display_errors', 1);
error_reporting(E_ALL);

// باقي الكود...
?>
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = mysqli_connect("localhost", "root", "", "shop2026");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $color = $_POST['color'];
    $size = $_POST['size'];

    $images = [];
    for($i=1;$i<=3;$i++){
        if(isset($_FILES["image$i"]) && $_FILES["image$i"]['name'] != ""){
            $imgName = $_FILES["image$i"]['name'];
            $tmpName = $_FILES["image$i"]['tmp_name'];
            $folder = "uploads/" . $imgName;
            move_uploaded_file($tmpName, $folder);
            $images[$i] = $folder;
        } else {
            $images[$i] = null;
        }
    }

    $sql = "INSERT INTO products(name, price, image1, image2, image3, color, size)
            VALUES('$name','$price','{$images[1]}','{$images[2]}','{$images[3]}','$color','$size')";
    mysqli_query($conn, $sql);
    echo "<script>alert('✔ Product Added Successfully');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Product - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<h2 class="text-center mb-4">Add New Shoe Product</h2>

<div class="card p-4 shadow">
<form method="POST" enctype="multipart/form-data">
    <label>Shoe Name:</label>
    <input class="form-control mb-3" type="text" name="name" required>

    <label>Price ($):</label>
    <input class="form-control mb-3" type="number" name="price" step="0.01" required>

    <label>Color:</label>
    <input class="form-control mb-3" type="text" name="color" required>

    <label>Size:</label>
    <input class="form-control mb-3" type="text" name="size" required>

    <label>Image 1:</label>
    <input class="form-control mb-3" type="file" name="image1" required>

    <label>Image 2:</label>
    <input class="form-control mb-3" type="file" name="image2">

    <label>Image 3:</label>
    <input class="form-control mb-3" type="file" name="image3">

    <button class="btn btn-primary w-100" name="add">Add Product</button>
</form>
</div>
</div>

</body>
</html>
