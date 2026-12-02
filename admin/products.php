
<?php
require_once "auth_check.php";
require_once "../config/database.php";

$sql = "SELECT products.*, categories.category_name
        FROM products
        LEFT JOIN categories ON products.category_id = categories.id
        ORDER BY products.id DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link rel="stylesheet" href="../CSS/admin.css">
</head>
<body>

<div class="admin-container">
    <h1>Manage Products</h1>

    <nav class="admin-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Manage Products</a>
        <a href="add_product.php">Add Product</a>
        <a href="../index.php">Visit Website</a>
        <a href="../logout.php">Logout</a>
    </nav>

    <a class="admin-button" href="add_product.php">+ Add New Product</a>

    <div class="table-container">
        <table>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>

                <td>
                    <?php if (!empty($row['image'])) { ?>
                        <img class="product-image"
                             src="../uploads/<?php echo rawurlencode(basename($row['image'])); ?>"
                             alt="Product">
                    <?php } else { ?>
                        No image
                    <?php } ?>
                </td>

                <td><?php echo htmlspecialchars($row['product_name']); ?></td>

                <td><?php echo htmlspecialchars($row['category_name'] ?? 'Uncategorized'); ?></td>

                <td>Rs. <?php echo number_format((float)$row['price'], 2); ?></td>

                <td><?php echo (int)$row['quantity']; ?></td>

                <td>
                    <a class="edit-link" href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a>

                    <form action="delete_product.php" method="POST" class="inline-form"
                          onsubmit="return confirm('Are you sure you want to delete this product?');">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="delete-button">Delete</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <a href="dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
