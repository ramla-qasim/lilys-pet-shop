
<?php
include 'config/database.php';

$page_title = "Home | Lily's Pet Shop";

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY id ASC LIMIT 5");

$products = mysqli_query($conn, "
    SELECT products.*, categories.category_name
    FROM products
    LEFT JOIN categories ON products.category_id = categories.id
    ORDER BY products.id DESC
    LIMIT 8
");

include 'includes/header.php';
include 'includes/menu.php';
?>

<style>

/* GENERAL */
.home-section {
    padding: 55px 7%;
}

.section-heading {
    text-align: center;
    margin-bottom: 35px;
}

.section-heading span,
.hero-tag,
.home-about span {
    color: #bd7890;
    font-weight: 700;
    letter-spacing: 2px;
    font-size: 13px;
}

.section-heading h2 {
    color: #624b45;
    font-size: 30px;
    margin: 10px 0;
}

.section-heading p {
    color: #88766f;
}

/* HERO */
.hero {
    background: #fce8ed;
    padding: 45px 8%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 35px;
}

.hero-content {
    flex: 1;
}

.hero-content h1 {
    font-size: 40px;
    color: #624b45;
    line-height: 1.2;
    margin: 18px 0;
}

.hero-content p {
    color: #79645d;
    line-height: 1.8;
    max-width: 480px;
    margin-bottom: 22px;
}

.hero-image {
    flex: 1;
    display: flex;
    justify-content: center;
}

.hero-image img {
    width: 100%;
    max-width: 330px;
    height: 230px;
    object-fit: cover;
    border-radius: 20px;
}

.primary-btn {
    display: inline-block;
    background: #bd7890;
    color: white;
    padding: 12px 24px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.primary-btn:hover {
    background: #9f5d76;
}

/* CATEGORIES */
.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 190px));
    justify-content: center;
    gap: 20px;
}

.category-card {
    text-align: center;
    background: #fff8f3;
    padding: 25px 15px;
    border-radius: 16px;
    text-decoration: none;
    color: #624b45;
    transition: 0.3s;
    border: 1px solid #f4e7df;
}

.category-card:hover {
    transform: translateY(-5px);
    background: #fce8ed;
}

.category-icon {
    font-size: 32px;
    margin-bottom: 10px;
}

.category-card h3 {
    margin-bottom: 10px;
    font-size: 16px;
}

.category-card span {
    color: #bd7890;
    font-size: 13px;
    font-weight: 600;
}

/* PRODUCTS */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 220px));
    justify-content: center;
    gap: 22px;
}

.product-card {
    background: white;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #f0e5df;
    box-shadow: 0 4px 12px rgba(100, 65, 65, 0.06);
    transition: 0.3s;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(100, 65, 65, 0.12);
}

.product-card > img {
    width: 100%;
    height: 150px;
    object-fit: cover;
}

.product-placeholder {
    height: 150px;
    background: #fff1f3;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 35px;
}

.product-info {
    padding: 16px;
}

.product-category {
    color: #bd7890;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.product-info h3 {
    color: #624b45;
    margin: 9px 0;
    font-size: 16px;
}

.product-info p {
    color: #a85f79;
    font-weight: 700;
    font-size: 15px;
    margin-bottom: 13px;
}

.product-btn {
    display: block;
    text-align: center;
    background: #fce8ed;
    color: #a85f79;
    padding: 9px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: 0.3s;
}

.product-btn:hover {
    background: #bd7890;
    color: white;
}

.empty-products {
    grid-column: 1 / -1;
    text-align: center;
    padding: 25px;
    background: #fff8f3;
    border-radius: 15px;
}

.center-btn {
    text-align: center;
    margin-top: 35px;
}

/* ABOUT */
.home-about {
    background: #e9eee3;
    padding: 55px 10%;
    text-align: center;
}

.home-about h2 {
    color: #61775b;
    font-size: 29px;
    margin: 15px 0;
}

.home-about p {
    max-width: 680px;
    margin: 0 auto 22px;
    color: #687460;
    line-height: 1.8;
}

/* FINAL SECTION */
.newsletter {
    background: #fff8f3;
    text-align: center;
    padding: 45px 20px;
}

.newsletter h2 {
    color: #624b45;
    font-size: 27px;
    margin-bottom: 12px;
}

.newsletter p {
    color: #88766f;
    margin-bottom: 20px;
}

/* MOBILE */
@media(max-width: 768px) {

    .hero {
        flex-direction: column;
        text-align: center;
        padding: 35px 6%;
    }

    .hero-content h1 {
        font-size: 30px;
    }

    .hero-content p {
        margin-left: auto;
        margin-right: auto;
    }

    .hero-image img {
        max-width: 280px;
        height: 190px;
    }

    .home-section {
        padding: 40px 5%;
    }

    .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}

@media(max-width: 400px) {
    .product-grid {
        grid-template-columns: 1fr;
    }
}

</style>


<!-- HERO SECTION -->
<section class="hero">

    <div class="hero-content">

        <span class="hero-tag">
            WELCOME TO LILY'S PET SHOP 🐾
        </span>

        <h1>Everything Your Pet Needs, With Love!</h1>

        <p>
            Discover adorable pets, delicious food, fun toys
            and accessories for your beloved furry friends.
            Because they deserve a little extra love!
        </p>

        <a href="products.php" class="primary-btn">
            Explore Shop →
        </a>

    </div>

    <div class="hero-image">

        <img
            src="https://images.unsplash.com/photo-1573865526739-10659fec78a5?w=700"
            alt="Cute adorable cats"
        >

    </div>

</section>


<!-- CATEGORIES -->
<section class="home-section">

    <div class="section-heading">

        <span>EXPLORE OUR COLLECTION</span>

        <h2>Shop By Category</h2>

        <p>Everything your little companions could wish for.</p>

    </div>

    <div class="category-grid">

        <?php if ($categories && mysqli_num_rows($categories) > 0): ?>

            <?php while ($category = mysqli_fetch_assoc($categories)): ?>

                <a
                    class="category-card"
                    href="products.php?category=<?php echo (int)$category['id']; ?>"
                >

                    <div class="category-icon">🐾</div>

                    <h3>
                        <?php echo htmlspecialchars($category['category_name']); ?>
                    </h3>

                    <span>Explore →</span>

                </a>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No categories available yet.</p>

        <?php endif; ?>

    </div>

</section>


<!-- FEATURED PRODUCTS -->
<section class="home-section" style="background:#fffaf7;">

    <div class="section-heading">

        <span>OUR BEST PICKS</span>

        <h2>Featured Products</h2>

        <p>Find something special for your furry friend.</p>

    </div>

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

                        <div class="product-placeholder">
                            🐶 🐱
                        </div>

                    <?php endif; ?>

                    <div class="product-info">

                        <span class="product-category">
                            <?php echo htmlspecialchars($product['category_name'] ?? 'Pet Product'); ?>
                        </span>

                        <h3>
                            <?php echo htmlspecialchars($product['product_name']); ?>
                        </h3>

                        <p>
                            Rs. <?php echo number_format((float)$product['price'], 2); ?>
                        </p>

                        <a
                            href="product_details.php?id=<?php echo (int)$product['id']; ?>"
                            class="product-btn"
                        >
                            View Details
                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty-products">
                <h3>🐾 Products coming soon!</h3>
                <p>We're preparing something special for your pets.</p>
            </div>

        <?php endif; ?>

    </div>

    <div class="center-btn">

        <a href="products.php" class="primary-btn">
            View All Products →
        </a>

    </div>

</section>


<!-- ABOUT SECTION -->
<section class="home-about">

    <span>MADE WITH LOVE ❤️</span>

    <h2>Because Every Pet Deserves The Best!</h2>

    <p>
        At Lily's Pet Shop, we believe pets are family.
        That's why we bring you adorable pets and quality
        products to keep your companions happy and healthy.
        Your pet's happiness is our inspiration!
    </p>

    <a href="about.php" class="primary-btn">
        Learn More
    </a>

</section>


<!-- FINAL SECTION -->
<section class="newsletter">

    <h2>Stay Connected With Us! 💗</h2>

    <p>
        Your furry friend's next favourite thing is waiting.
    </p>

    <a href="products.php" class="primary-btn">
        Explore Products →
    </a>

</section>


<?php include 'includes/footer.php'; ?>
