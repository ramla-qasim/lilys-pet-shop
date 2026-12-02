
<?php
include 'config/database.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, "
    SELECT products.*, categories.category_name
    FROM products
    LEFT JOIN categories ON products.category_id = categories.id
    WHERE products.id = ?
");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

$page_title = "Product Details | Lily's Pet Shop";

include 'includes/header.php';
include 'includes/menu.php';
?>

<section class="section">

    <?php if ($product): ?>

        <div class="detail-card">

            <div>
                <?php if (!empty($product['image'])): ?>
                    <img
                        src="uploads/<?php echo rawurlencode(basename($product['image'])); ?>"
                        alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                    >
                <?php else: ?>
                    <div class="product-placeholder">🐶 🐱</div>
                <?php endif; ?>
            </div>

            <div class="detail-info">

                <span class="product-category">
                    <?php echo htmlspecialchars($product['category_name'] ?? 'Pet Product'); ?>
                </span>

                <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>

                <h2>Rs. <?php echo number_format((float)$product['price'], 2); ?></h2>

                <p>
                    <?php echo nl2br(htmlspecialchars($product['description'] ?? '')); ?>
                </p>

                <p>
                    <strong>Available Quantity:</strong>
                    <?php echo (int)$product['quantity']; ?>
                </p>

                <a href="cart.php?add=<?php echo (int)$product['id']; ?>"
                   class="primary-btn">
                    Add to Cart 🛒
                </a>

                <a href="products.php" class="back-link">← Back to Shop</a>

            </div>
        </div>

    <?php else: ?>

        <div class="empty-products">
            <h2>Product not found!</h2>
            <a href="products.php" class="primary-btn">Return to Shop</a>
        </div>

    <?php endif; ?>

</section>

<style>
.detail-card {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: center;
    background: white;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.detail-card img {
    width: 100%;
    max-height: 420px;
    object-fit: cover;
    border-radius: 15px;
}

.detail-info h1 {
    margin: 15px 0;
}

.detail-info h2 {
    color: #73916d;
    margin-bottom: 20px;
}

.detail-info p {
    margin: 15px 0;
    line-height: 1.8;
}

.back-link {
    display: block;
    margin-top: 20px;
    color: #c56f83;
}

@media(max-width: 650px) {
    .detail-card {
        grid-template-columns: 1fr;
        padding: 20px;
    }
}
</style>

<?php
mysqli_stmt_close($stmt);
include 'includes/footer.php';
?>
