
<?php
require_once "auth_check.php";
require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['product_name']);
    $description = trim($_POST['description']);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $price = (float)$_POST['price'];
    $quantity = (int)$_POST['quantity'];
    $image_name = "";

    if ($name === "" || $price < 0 || $quantity < 0) {
        $error = "Please enter valid product information.";
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $error = "Please select a product image.";
    } else {
        $upload_dir = "../uploads/";

        if (!is_dir($upload_dir)) {
            $error = "The uploads folder does not exist.";
        } else {
            $file_info = new finfo(FILEINFO_MIME_TYPE);
            $mime_type = $file_info->file($_FILES['image']['tmp_name']);

            $allowed_types = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowed_types[$mime_type])) {
                $error = "Only JPG, PNG and WEBP images are allowed.";
            } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
                $error = "Image size must be 2 MB or less.";
            } else {
                $image_name = uniqid("product_", true) . "." . $allowed_types[$mime_type];
                $target = $upload_dir . $image_name;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $stmt = mysqli_prepare(
                        $conn,
                        "INSERT INTO products (category_id, product_name, description, price, quantity, image)
                         VALUES (?, ?, ?, ?, ?, ?)"
                    );

                    mysqli_stmt_bind_param(
                        $stmt,
                        "issdis",
                        $category_id,
                        $name,
                        $description,
                        $price,
                        $quantity,
                        $image_name
                    );

                    if (mysqli_stmt_execute($stmt)) {
                        header("Location: products.php");
                        exit();
                    } else {
                        unlink($target);
                        $error = "Could not save the product. Please try again.";
                    }
                } else {
                    $error = "Image upload failed.";
                }
            }
        }
    }
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="../CSS/admin.css">
</head>
<body>

<div class="admin-container">
    <h1>Add New Product</h1>

    <nav class="admin-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Manage Products</a>
        <a href="../index.php">Visit Website</a>
    </nav>

    <?php if ($error !== "") { ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data" class="admin-form">

        <label>Product Name</label>
        <input type="text" name="product_name" required>

        <label>Description</label>
        <textarea name="description" rows="4"></textarea>

        <label>Category</label>
        <select name="category_id">
            <option value="">Select Category</option>
            <?php while ($category = mysqli_fetch_assoc($categories)) { ?>
                <option value="<?php echo $category['id']; ?>">
                    <?php echo htmlspecialchars($category['category_name']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Price (Rs.)</label>
        <input type="number" name="price" min="0" step="0.01" required>

        <label>Quantity</label>
        <input type="number" name="quantity" min="0" required>

        <label>Product Image (JPG, PNG or WEBP; max 2 MB)</label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required>

        <button type="submit" class="admin-button">Add Product</button>
    </form>

    <a href="products.php">Back to Products</a>
</div>

</body>
</html>
