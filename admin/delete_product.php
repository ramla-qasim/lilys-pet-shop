
<?php
require_once "auth_check.php";
require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" ||
    !isset($_POST['id']) ||
    !is_numeric($_POST['id'])) {
    header("Location: products.php");
    exit();
}

$id = (int)$_POST['id'];

$stmt = mysqli_prepare($conn, "SELECT image FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    header("Location: products.php");
    exit();
}

$delete_cart = mysqli_prepare($conn, "DELETE FROM cart WHERE product_id = ?");
mysqli_stmt_bind_param($delete_cart, "i", $id);
mysqli_stmt_execute($delete_cart);

$delete_product = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
mysqli_stmt_bind_param($delete_product, "i", $id);

if (mysqli_stmt_execute($delete_product)) {
    if (!empty($product['image'])) {
        $image_path = "../uploads/" . basename($product['image']);

        if (is_file($image_path)) {
            unlink($image_path);
        }
    }

    header("Location: products.php");
    exit();
}

die("This product cannot be deleted because it is linked to an existing order.");
?>
