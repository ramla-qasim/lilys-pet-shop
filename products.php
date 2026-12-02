
<?php
include 'config/database.php';

$page_title = "Shop | Lily's Pet Shop";

$search = trim($_GET['search'] ?? '');
$category_id = (int)($_GET['category'] ?? 0);

$sql = "SELECT products.*, categories.category_name
        FROM products
        LEFT JOIN categories ON products.category_id = categories.id
        WHERE 1=1";

if ($search !== '') {
    $sql .= " AND products.product_name LIKE ?";
}

if ($category_id > 0) {
    $sql .= " AND products.category_id = ?";
}

$sql .= " ORDER BY products.id DESC";

$stmt = mysqli_prepare($conn, $sql);

if ($search !== '' && $category_id > 0) {
    $term = "%$search%";
    mysqli_stmt_bind_param($stmt, "si", $term, $category_id);
} elseif ($search !== '') {
    $term = "%$search%";
    mysqli_stmt_bind_param($stmt, "s", $term);
} elseif ($category_id > 0) {
    mysqli_stmt_bind_param($stmt, "i", $category_id);
}

mysqli_stmt_execute($stmt);
$products = mysqli_stmt_get_result($stmt);

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name");

include 'includes/header.php';
include 'includes/menu.php';
?>

<section class="section">
    <div class="section-heading">
        <span>WELCOME TO OUR SHOP</span>
        <h2>Our Lovely Collection 🐾</h2>
        <p>Find everything your furry friends need.</p>
    </div>

    <form method="GET" class="shop-search">
        <input
            type="text"
            name="search"
            placeholder="Search products..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="category">
            <option value="0">All Categories</option>

            <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                <option value="<?php echo (int)$cat['id']; ?>"
                    <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['category_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" class="primary-btn">Search</button>
        <a href="products.php" class="clear-btn">Clear</a>
    </form>

    <div class="product-grid">
        <?php if ($products && mysqli_num_rows($products) > 0): ?>

            <?php while ($product = mysqli_fetch_assoc($products)): ?>
                <div class="product-card">

                    <?php if (!empty($product['image'])): ?>
                        <img
                            src="uploads/<?php echo rawurlencode(basename($product['image'])); ?>"
                            alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                        >
                    <?php else: ?>
                        <div class="product-placeholder">🐶 🐱</div>
                    <?php endif; ?>

                    <div class="product-info">
                        <span class="product-category">
                            <?php echo htmlspecialchars($product['category_name'] ?? 'Pet Product'); ?>
                        </span>

                        <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>

                        <p>Rs. <?php echo number_format((float)$product['price'], 2); ?></p>

                        <a class="product-btn"
                           href="product_details.php?id=<?php echo (int)$product['id']; ?>">
                            View Details
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>

        <?php else: ?>
            <div class="empty-products">
                <h3>No products found 🐾</h3>
                <p>Try another search or category.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.shop-search {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
    margin: 0 auto 40px;
}

.shop-search input,
.shop-search select {
    padding: 13px 16px;
    border: 1px solid #ead5d8;
    border-radius: 25px;
    font-family: inherit;
    background: white;
}

.shop-search input {
    min-width: 230px;
}

.clear-btn {
    padding: 13px 20px;
    background: #eaf0e3;
    border-radius: 25px;
    font-size: 14px;
}
</style>

<?php
mysqli_stmt_close($stmt);
include 'includes/footer.php';
?>
