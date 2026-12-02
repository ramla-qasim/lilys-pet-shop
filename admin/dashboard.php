
<?php
require_once "auth_check.php";
require_once "../config/database.php";

$product_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$product_count = mysqli_fetch_assoc($product_result)['total'];

$user_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$user_count = mysqli_fetch_assoc($user_result)['total'];

$order_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
$order_count = mysqli_fetch_assoc($order_result)['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../CSS/admin.css">
</head>
<body>

<div class="admin-container">
    <h1>🐾 Lily's Pet Shop - Admin Panel</h1>

    <nav class="admin-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Manage Products</a>
        <a href="add_product.php">Add Product</a>
        <a href="../index.php">Visit Website</a>
        <a href="../logout.php">Logout</a>
    </nav>

    <h2>Dashboard Overview</h2>

    <div class="stats">
        <div class="stat-card">
            <h3>Total Products</h3>
            <p><?php echo $product_count; ?></p>
        </div>

        <div class="stat-card">
            <h3>Registered Users</h3>
            <p><?php echo $user_count; ?></p>
        </div>

        <div class="stat-card">
            <h3>Total Orders</h3>
            <p><?php echo $order_count; ?></p>
        </div>
    </div>

    <h2>Welcome to the Admin Panel!</h2>
    <p>Manage your pet shop products from here.</p>

    <a class="admin-button" href="add_product.php">Add New Product</a>
</div>

</body>
</html>
