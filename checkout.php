
<?php
session_start();
require_once "config/database.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$error = "";
$success_order_id = null;

// Display successful order after redirect
if (isset($_GET['success']) && isset($_SESSION['last_order_id'])) {
    $success_order_id = $_SESSION['last_order_id'];
    unset($_SESSION['last_order_id']);
}

// Place order
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['place_order'])) {

    $address = trim($_POST['delivery_address']);
    $phone = trim($_POST['phone']);

    if ($address === "" || $phone === "") {
        $error = "Please enter your delivery address and phone number.";
    } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $error = "Please enter a valid phone number.";
    } else {

        try {
            mysqli_begin_transaction($conn);

            // Get cart products and lock their rows during checkout
            $stmt = mysqli_prepare(
                $conn,
                "SELECT cart.product_id, cart.quantity,
                        products.product_name, products.price,
                        products.quantity AS stock
                 FROM cart
                 INNER JOIN products ON cart.product_id = products.id
                 WHERE cart.user_id = ?
                 FOR UPDATE"
            );

            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $items = [];

            while ($row = mysqli_fetch_assoc($result)) {
                $items[] = $row;
            }

            if (count($items) === 0) {
                throw new Exception("Your cart is empty.");
            }

            // Check stock and calculate total
            $total = 0;

            foreach ($items as $item) {
                if ($item['quantity'] > $item['stock']) {
                    throw new Exception(
                        "Not enough stock for " . $item['product_name']
                    );
                }

                $total += $item['price'] * $item['quantity'];
            }

            // Create order
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO orders
                 (user_id, total_amount, delivery_address, phone, status)
                 VALUES (?, ?, ?, ?, 'Pending')"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "idss",
                $user_id,
                $total,
                $address,
                $phone
            );

            mysqli_stmt_execute($stmt);

            $order_id = mysqli_insert_id($conn);

            // Save order items and reduce stock
            foreach ($items as $item) {

                $product_id = (int)$item['product_id'];
                $quantity = (int)$item['quantity'];
                $price = (float)$item['price'];

                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO order_items
                     (order_id, product_id, quantity, price)
                     VALUES (?, ?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "iiid",
                    $order_id,
                    $product_id,
                    $quantity,
                    $price
                );

                mysqli_stmt_execute($stmt);

                $stmt = mysqli_prepare(
                    $conn,
                    "UPDATE products
                     SET quantity = quantity - ?
                     WHERE id = ? AND quantity >= ?"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "iii",
                    $quantity,
                    $product_id,
                    $quantity
                );

                mysqli_stmt_execute($stmt);

                if (mysqli_stmt_affected_rows($stmt) !== 1) {
                    throw new Exception(
                        "Stock changed during checkout. Please try again."
                    );
                }
            }

            // Empty customer's cart
            $stmt = mysqli_prepare(
                $conn,
                "DELETE FROM cart WHERE user_id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);

            mysqli_commit($conn);

            $_SESSION['last_order_id'] = $order_id;

            header("Location: checkout.php?success=1");
            exit();

        } catch (Throwable $e) {

            mysqli_rollback($conn);
            $error = $e->getMessage();
        }
    }
}

// Get current cart
$stmt = mysqli_prepare(
    $conn,
    "SELECT products.product_name, products.price,
            products.image, cart.quantity
     FROM cart
     INNER JOIN products ON cart.product_id = products.id
     WHERE cart.user_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$items = [];
$total = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
    $total += $row['price'] * $row['quantity'];
}

$page_title = "Checkout - Lily's Pet Shop";
include "includes/header.php";
include "includes/menu.php";
?>

<style>
.checkout-container {
    width: 90%;
    max-width: 850px;
    margin: 40px auto;
}

.checkout-container h1 {
    color: #bd7890;
    margin-bottom: 25px;
}

.checkout-box {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
}

.checkout-form label {
    display: block;
    margin: 15px 0 7px;
    font-weight: bold;
}

.checkout-form input,
.checkout-form textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #dfc9bd;
    border-radius: 7px;
    font-family: inherit;
}

.checkout-item {
    padding: 12px 0;
    border-bottom: 1px solid #eee0d8;
}

.checkout-total {
    text-align: right;
    color: #bd7890;
    margin-top: 20px;
}

.checkout-button {
    display: inline-block;
    background: #bd7890;
    color: white;
    padding: 13px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    margin-top: 15px;
    font-size: 15px;
}

.checkout-button:hover {
    background: #a85f79;
}

.checkout-error {
    background: #ffe8e6;
    color: #b42318;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 20px;
}

.checkout-success {
    background: #e9f5e9;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
}

.checkout-success h2 {
    color: #56866a;
}
</style>

<div class="checkout-container">

    <h1>🐾 Checkout</h1>

    <?php if ($success_order_id !== null) { ?>

        <div class="checkout-success">
            <h2>Order Placed Successfully!</h2>

            <p>Thank you for shopping at Lily's Pet Shop.</p>

            <p>
                Your Order Number:
                <strong>#<?php echo (int)$success_order_id; ?></strong>
            </p>

            <p>Payment Method: Cash on Delivery</p>

            <a href="products.php" class="checkout-button">
                Continue Shopping
            </a>
        </div>

    <?php } elseif ($error !== "") { ?>

        <p class="checkout-error">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php } ?>

    <?php if ($success_order_id === null && count($items) > 0) { ?>

        <div class="checkout-box">
            <h2>Order Summary</h2>

            <?php foreach ($items as $item) { ?>

                <div class="checkout-item">
                    <strong>
                        <?php echo htmlspecialchars($item['product_name']); ?>
                    </strong>

                    <p>
                        Quantity: <?php echo (int)$item['quantity']; ?>
                    </p>

                    <p>
                        Subtotal: Rs.
                        <?php echo number_format(
                            $item['price'] * $item['quantity'],
                            2
                        ); ?>
                    </p>
                </div>

            <?php } ?>

            <div class="checkout-total">
                <h2>
                    Total: Rs. <?php echo number_format($total, 2); ?>
                </h2>
            </div>
        </div>

        <div class="checkout-box">
            <h2>Delivery Information</h2>

            <form method="POST" class="checkout-form">

                <label>Phone Number</label>
                <input
                    type="tel"
                    name="phone"
                    placeholder="03XXXXXXXXX"
                    required>

                <label>Delivery Address</label>
                <textarea
                    name="delivery_address"
                    rows="4"
                    placeholder="Enter your complete delivery address"
                    required></textarea>

                <h3>Payment Method</h3>
                <p>Cash on Delivery</p>

                <button
                    type="submit"
                    name="place_order"
                    class="checkout-button">
                    Confirm Order
                </button>

            </form>
        </div>

    <?php } elseif ($success_order_id === null && count($items) === 0) { ?>

        <div class="checkout-box">
            <h2>Your cart is empty!</h2>
            <a href="products.php" class="checkout-button">
                Go Shopping
            </a>
        </div>

    <?php } ?>

</div>

<?php include "includes/footer.php"; ?>
