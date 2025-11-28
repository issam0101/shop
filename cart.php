<?php
session_start();
$conn = mysqli_connect("sql301.infinityfree.com", "if0_40530061", "otY8pkAnv6", "if0_40530061_shop2026");

// إضافة منتج للعربة
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $user_name = $_POST['user_name'];
    $user_phone = $_POST['user_phone'];
    $user_address = $_POST['user_address'];
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    $sql = "INSERT INTO orders(product_id, product_name, product_price, user_name, user_phone, user_address, quantity) 
            VALUES ('$product_id', '$product_name', '$product_price', '$user_name', '$user_phone', '$user_address', '$quantity')";
    mysqli_query($conn, $sql);

    $_SESSION['message'] = "✔ Product added to cart successfully!";
    header("Location: cart.php");
    exit;
}

// حذف منتج
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM orders WHERE id=$id");
    $_SESSION['message'] = "✔ Order removed!";
    header("Location: cart.php");
    exit;
}

// تحديث الكمية
if (isset($_POST['update_qty'])) {
    $id = $_POST['order_id'];
    $qty = intval($_POST['quantity']);
    if($qty < 1) $qty = 1;
    mysqli_query($conn, "UPDATE orders SET quantity=$qty WHERE id=$id");
    $_SESSION['message'] = "✔ Quantity updated!";
    header("Location: cart.php");
    exit;
}

// جلب جميع الطلبات
$orders = mysqli_query($conn, "SELECT * FROM orders");

// حساب المجموع
$total = 0;
while ($row = mysqli_fetch_assoc($orders)) {
    $total += $row['product_price'] * $row['quantity'];
}
$orders = mysqli_query($conn, "SELECT * FROM orders");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart - SHOES SHOP 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Your Cart</h2>

    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <?php if(mysqli_num_rows($orders) == 0): ?>
        <p class="text-center">Your cart is empty.</p>
    <?php else: ?>
        <table class="table table-bordered bg-white shadow-sm">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>User Name</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Price (DH)</th>
                    <th>Quantity</th>
                    <th>Subtotal (DH)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = mysqli_fetch_assoc($orders)): ?>
                <tr>
                    <td><?php echo $order['product_name']; ?></td>
                    <td><?php echo $order['user_name']; ?></td>
                    <td><?php echo $order['user_phone']; ?></td>
                    <td><?php echo $order['user_address']; ?></td>
                    <td><?php echo $order['product_price']; ?></td>
                    <td>
                        <!-- تحديث الكمية -->
                        <form method="POST" class="d-flex">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <input type="number" name="quantity" value="<?php echo $order['quantity']; ?>" class="form-control me-2" style="width:80px;">
                            <button type="submit" name="update_qty" class="btn btn-primary btn-sm">Update</button>
                        </form>
                    </td>
                    <td><?php echo $order['product_price'] * $order['quantity']; ?></td>
                    <td>
                        <a href="cart.php?delete=<?php echo $order['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h4 class="text-end">Total: <?php echo $total; ?> DH</h4>
    <?php endif; ?>
</div>

</body>
</html>
