
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar">
    <div class="logo">
        Lily's Pet Shop 🐾
    </div>

    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Shop</a></li>
        <li><a href="about.php">About</a></li>

        <?php if (isset($_SESSION['user_id'])) { ?>

            <li><a href="cart.php">Cart</a></li>
            <li><a href="my_orders.php">My Orders</a></li>
            <li><a href="profile.php">My Profile</a></li>
            <li><a href="logout.php">Logout</a></li>

        <?php } else { ?>

            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>

        <?php } ?>
    </ul>
</nav>
