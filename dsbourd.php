<?php
session_start();
if(empty($_SESSION['admin_logged'])) {
    header("Location:login.php"); exit;
}

$conn = mysqli_connect("localhost", "root", "", "shop2026");
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #111827;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 30px;
            color: white;
        }

        .sidebar a {
            display: block;
            padding: 14px 25px;
            color: #d1d5db;
            font-size: 16px;
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #1f2937;
            color: #fff;
            padding-left: 35px;
        }

        .content {
            margin-left: 260px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.08);
        }

        .table img {
            height: 55px;
            border-radius: 8px;
        }

        .btn-primary, .btn-danger {
            border-radius: 8px;
        }

        .card {
            border-radius: 16px;
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3 class="text-center mb-4">👑 Admin Panel</h3>

    <a href="admin_panel.php">📦 Products</a>
    <a href="admin_add.php">➕ Add Product</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<!-- CONTENT AREA -->
<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <h3 class="m-0">Welcome, <?php echo $_SESSION['admin_user']; ?></h3>
        <button class="btn btn-secondary" onclick="location.href='admin_add.php'">+ Add New</button>
    </div>

    <div class="card p-4 shadow-sm">
        <h4 class="mb-4">📦 Product List</h4>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Shoe Name</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Color</th>
                        <th>Size</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php while($p = mysqli_fetch_assoc($products)): ?>
                    <tr>
                        <td><?= $p['id']; ?></td>
                        <td><?= htmlspecialchars($p['name']); ?></td>
                        <td><?= $p['price']; ?> DH</td>
                        <td><img src="<?= $p['image1']; ?>"></td>
                        <td><?= $p['color']; ?></td>
                        <td><?= $p['size']; ?></td>

                        <td>
                            <a href="edit_product.php?id=<?= $p['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="delete_product.php?id=<?= $p['id']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this product?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>

            </table>
        </div>
    </div>

</div>

</body>
</html>
