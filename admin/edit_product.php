
<?php
require_once "auth_check.php";
require_once "../config/database.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product ID.");
}

$id = (int)$_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['product_name']);
    $description = trim($_POST['description']);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $price = (float)$_POST['price'];
    $quantity = (int)$_POST['quantity'];
    $image_name = $product['image'];

    if ($name === "" || $price < 0 || $quantity < 0) {
        $error = "Please enter valid product information.";
    } else {
        $upload_new_image = isset($_FILES['image']) &&
                            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE;

        if ($upload_new_image) {
            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $error = "Image upload failed.";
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
                    $upload_dir = "../uploads/";

                    if (!is_dir($upload_dir)) {
                        $error = "The uploads folder does not exist.";
                    } else {
                        $image_name = uniqid("product_", true) . "." . $allowed_types[$mime_type];

                        if (!move_uploaded_file(
                            $_FILES['image']['tmp_name'],
                            $upload_dir . $image_name
                        )) {
                            $error = "Image upload failed.";
                        }
                    }
                }
            }
        }

        if ($error === "") {
            $update = mysqli_prepare(
                $conn,
                "UPDATE products
                 SET category_id = ?, product_name = ?, description = ?,
                     price = ?, quantity = ?, image = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "issdisi",
                $category_id,
                $name,
                $description,
                $price,
                $quantity,
                $image_name,
                $id
            );

            if (mysqli_stmt_execute($update)) {
                if ($upload_new_image && !empty($product['image'])) {
                    $old_image = "../uploads/" . basename($product['image']);

                    if (is_file($old_image)) {
                        unlink($old_image);
                    }
                }

                header("Location: products.php");
                exit();
            } else {
                if ($upload_new_image && $image_name !== $product['image']) {
                    $new_image = "../uploads/" . basename($image_name);
                    if (is_file($new_image)) {
                        unlink($new_image);
                    }
                }

                $error = "Could not update the product.";
            }
        }
    }
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="../CSS/admin.css">
</head>
<body>

<div class="admin-container">
    <h1>Edit Product</h1>

    <?php if ($error !== "") { ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data" class="admin-form">

        <label>Product Name</label>
        <input type="text" name="product_name"
               value="<?php echo htmlspecialchars($product['product_name']); ?>" required>

        <label>Description</label>
        <textarea name="description" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>

        <label>Category</label>
        <select name="category_id">
            <option value="">Select Category</option>
            <?php while ($category = mysqli_fetch_assoc($categories)) { ?>
                <option value="<?php echo $category['id']; ?>"
                    <?php echo ($product['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['category_name']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Price (Rs.)</label>
        <input type="number" name="price" min="0" step="0.01"
               value="<?php echo htmlspecialchars($product['price']); ?>" required>

        <label>Quantity</label>
        <input type="number" name="quantity" min="0"
               value="<?php echo htmlspecialchars($product['quantity']); ?>" required>

        <label>Current Image</label>
        <?php if (!empty($product['image'])) { ?>
            <img class="product-image"
                 src="../uploads/<?php echo rawurlencode(basename($product['image'])); ?>"
                 alt="Current product image">
        <?php } else { ?>
            <p>No image uploaded.</p>
        <?php } ?>

        <label>Choose a New Image (optional, max 2 MB)</label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">

        <button type="submit" class="admin-button">Update Product</button>
    </form>

    <a href="products.php">Back to Products</a>
</div>

</body>
</html>
