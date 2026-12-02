
<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$message = "";

// Add product to cart
if (isset($_GET['add']) && is_numeric($_GET['add'])) {

    $product_id = (int)$_GET['add'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT quantity FROM products WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $product_result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($product_result);

    if (!$product) {
        $message = "Product not found.";
    } elseif ($product['quantity'] < 1) {
        $message = "This product is out of stock.";
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
        mysqli_stmt_execute($stmt);
        $cart_result = mysqli_stmt_get_result($stmt);
        $cart_item = mysqli_fetch_assoc($cart_result);

        if ($cart_item) {

            if ($cart_item['quantity'] < $product['quantity']) {
                $new_quantity = $cart_item['quantity'] + 1;

                $stmt = mysqli_prepare(
                    $conn,
                    "UPDATE cart SET quantity = ?
                     WHERE user_id = ? AND product_id = ?"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "iii",
                    $new_quantity,
                    $user_id,
                    $product_id
                );

                mysqli_stmt_execute($stmt);
                $message = "Product quantity updated in your cart!";
            } else {
                $message = "You cannot add more than the available stock.";
            }

        } else {

            $quantity = 1;

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO cart (user_id, product_id, quantity)
                 VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "iii",
                $user_id,
                $product_id,
                $quantity
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Product added to your cart!";
            } else {
                $message = "Could not add product to cart.";
            }
        }
    }
}

// Update or remove cart items
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST['update'])) {

        $product_id = (int)$_POST['product_id'];
        $quantity = (int)$_POST['quantity'];

        $stmt = mysqli_prepare(
            $conn,
            "SELECT quantity FROM products WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $product_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $product = mysqli_fetch_assoc($result);

        if ($product && $quantity > 0 && $quantity <= $product['quantity']) {

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE cart SET quantity = ?
                 WHERE user_id = ? AND product_id = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "iii",
                $quantity,
                $user_id,
                $product_id
            );

            mysqli_stmt_execute($stmt);
            $message = "Cart updated successfully!";

        } else {
            $message = "Please enter a valid quantity within available stock.";
        }
    }

    if (isset($_POST['remove'])) {

        $product_id = (int)$_POST['product_id'];

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM cart WHERE user_id = ? AND product_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
        mysqli_stmt_execute($stmt);

        $message = "Product removed from cart.";
    }
}

// Get cart products
$stmt = mysqli_prepare(
    $conn,
    "SELECT cart.product_id, cart.quantity AS cart_quantity,
            products.product_name, products.price,
            products.image, products.quantity AS stock
     FROM cart
     INNER JOIN products ON cart.product_id = products.id
     WHERE cart.user_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$cart_items = [];
$total = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $total += $row['price'] * $row['cart_quantity'];
}

$page_title = "My Shopping Cart - Lily's Pet Shop";
include "includes/header.php";
include "includes/menu.php";
?>

<style>
.cart-container {
    width: 90%;
    max-width: 1100px;
    margin: 40px auto;
}

.cart-container h1 {
    color: #bd7890;
    margin-bottom: 25px;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.cart-table th,
.cart-table td {
    padding: 15px;
    border-bottom: 1px solid #eee0d8;
    text-align: center;
}

.cart-table th {
    background: #fce8ed;
}

.cart-image {
    width: 75px;
    height: 75px;
    object-fit: cover;
    border-radius: 8px;
}

.cart-table input[type="number"] {
    width: 70px;
    padding: 8px;
}

.cart-button {
    background: #bd7890;
    color: white;
    border: none;
    padding: 9px 13px;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
}

.remove-button {
    background: #c65e67;
}

.cart-total {
    text-align: right;
    background: #fce8ed;
    padding: 20px;
    margin-top: 20px;
    border-radius: 10px;
}

.cart-message {
    background: #e9f5e9;
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 7px;
}

.empty-cart {
    background: white;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
}

@media (max-width: 700px) {
    .cart-table {
        min-width: 650px;
    }

    .cart-container {
        overflow-x: auto;
    }
}
</style>

<div class="cart-container">

    <h1>🛒 My Shopping Cart</h1>

    <?php if ($message !== "") { ?>
        <p class="cart-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <?php if (count($cart_items) > 0) { ?>

        <table class="cart-table">

            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>

            <?php foreach ($cart_items as $item) { ?>

                <tr>
                    <td>
                        <?php if (!empty($item['image'])) { ?>
                            <img
                                class="cart-image"
                                src="uploads/<?php echo rawurlencode(basename($item['image'])); ?>"
                                alt="Product">
                        <?php } else { ?>
                            No image
                        <?php } ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($item['product_name']); ?>
                    </td>

                    <td>
                        Rs. <?php echo number_format($item['price'], 2); ?>
                    </td>

                    <td>
                        <form method="POST">
                            <input type="hidden" name="product_id"
                                   value="<?php echo $item['product_id']; ?>">

                            <input type="number" name="quantity"
                                   min="1"
                                   max="<?php echo $item['stock']; ?>"
                                   value="<?php echo $item['cart_quantity']; ?>"
                                   required>

                            <button type="submit" name="update"
                                    class="cart-button">
                                Update
                            </button>
                        </form>
                    </td>

                    <td>
                        Rs. <?php
                        echo number_format(
                            $item['price'] * $item['cart_quantity'],
                            2
                        );
                        ?>
                    </td>

                    <td>
                        <form method="POST">
                            <input type="hidden" name="product_id"
                                   value="<?php echo $item['product_id']; ?>">

                            <button type="submit" name="remove"
                                    class="cart-button remove-button">
                                Remove
                            </button>
                        </form>
                    </td>
                </tr>

            <?php } ?>

        </table>

        <div class="cart-total">
            <h2>
                Total: Rs. <?php echo number_format($total, 2); ?>
            </h2>

            <a href="checkout.php" class="cart-button">
                Proceed to Checkout
            </a>
        </div>

    <?php } else { ?>

        <div class="empty-cart">
            <h2>Your cart is empty!</h2>
            <p>Explore our shop and find something for your pet.</p>

            <a href="products.php" class="cart-button">
                Continue Shopping
            </a>
        </div>

    <?php } ?>

</div>

<?php include "includes/footer.php"; ?>
