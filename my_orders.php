
<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$page_title = "My Orders - Lily's Pet Shop";

// Get all orders belonging to the logged-in customer
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM orders
     WHERE user_id = ?
     ORDER BY order_date DESC"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$orders_result = mysqli_stmt_get_result($stmt);

// Check whether a customer wants to view order details
$selected_order = null;
$order_items = [];
$error = "";

if (isset($_GET['view']) && is_numeric($_GET['view'])) {

    $order_id = (int)$_GET['view'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM orders
         WHERE id = ? AND user_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $selected_order = mysqli_fetch_assoc($result);

    if ($selected_order) {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT order_items.*, products.product_name
             FROM order_items
             LEFT JOIN products
             ON order_items.product_id = products.id
             WHERE order_items.order_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $order_id);
        mysqli_stmt_execute($stmt);

        $items_result = mysqli_stmt_get_result($stmt);

        while ($item = mysqli_fetch_assoc($items_result)) {
            $order_items[] = $item;
        }

    } else {
        $error = "Order not found.";
    }
}

include "includes/header.php";
include "includes/menu.php";
?>

<style>
.orders-container {
    width: 90%;
    max-width: 1100px;
    margin: 40px auto;
}

.orders-container h1 {
    color: #bd7890;
    margin-bottom: 25px;
}

.order-card {
    background: white;
    padding: 22px;
    margin-bottom: 20px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
}

.order-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    margin: 15px 0;
}

.order-info div {
    background: #fff8f3;
    padding: 12px;
    border-radius: 8px;
}

.order-info strong {
    display: block;
    color: #bd7890;
    margin-bottom: 5px;
}

.order-button {
    display: inline-block;
    background: #bd7890;
    color: white;
    padding: 10px 16px;
    border-radius: 7px;
    text-decoration: none;
    margin-top: 10px;
}

.order-button:hover {
    background: #a85f79;
}

.order-status {
    display: inline-block;
    background: #fce8ed;
    color: #8b5267;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: bold;
}

.order-details {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
}

.order-details table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.order-details th,
.order-details td {
    padding: 13px;
    border-bottom: 1px solid #eee0d8;
    text-align: left;
}

.order-details th {
    background: #fce8ed;
}

.empty-orders {
    background: white;
    padding: 30px;
    text-align: center;
    border-radius: 12px;
}

.error-message {
    color: #b42318;
    background: #ffe8e6;
    padding: 12px;
    border-radius: 7px;
}

@media(max-width: 650px) {
    .order-details {
        overflow-x: auto;
    }

    .order-details table {
        min-width: 500px;
    }
}
</style>

<div class="orders-container">

    <h1>📦 My Orders</h1>

    <?php if ($error !== "") { ?>

        <p class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php } ?>

    <?php if ($selected_order) { ?>

        <div class="order-details">

            <h2>Order Details #<?php echo $selected_order['id']; ?></h2>

            <p>
                <strong>Order Date:</strong>
                <?php echo htmlspecialchars($selected_order['order_date']); ?>
            </p>

            <p>
                <strong>Status:</strong>
                <span class="order-status">
                    <?php echo htmlspecialchars($selected_order['status']); ?>
                </span>
            </p>

            <p>
                <strong>Phone:</strong>
                <?php echo htmlspecialchars($selected_order['phone']); ?>
            </p>

            <p>
                <strong>Delivery Address:</strong>
                <?php echo nl2br(htmlspecialchars($selected_order['delivery_address'])); ?>
            </p>

            <h3>Purchased Products</h3>

            <table>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>

                <?php foreach ($order_items as $item) { ?>

                    <tr>
                        <td>
                            <?php
                            echo htmlspecialchars(
                                $item['product_name'] ?? 'Product no longer available'
                            );
                            ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format($item['price'], 2); ?>
                        </td>

                        <td>
                            <?php echo (int)$item['quantity']; ?>
                        </td>

                        <td>
                            Rs. <?php
                            echo number_format(
                                $item['price'] * $item['quantity'],
                                2
                            );
                            ?>
                        </td>
                    </tr>

                <?php } ?>

            </table>

            <h3 style="text-align:right; margin-top:20px;">
                Total: Rs.
                <?php echo number_format($selected_order['total_amount'], 2); ?>
            </h3>

            <a href="my_orders.php" class="order-button">
                Back to My Orders
            </a>

        </div>

    <?php } else { ?>

        <?php if (mysqli_num_rows($orders_result) > 0) { ?>

            <?php while ($order = mysqli_fetch_assoc($orders_result)) { ?>

                <div class="order-card">

                    <h2>
                        Order #<?php echo $order['id']; ?>
                    </h2>

                    <div class="order-info">

                        <div>
                            <strong>Order Date</strong>
                            <?php echo htmlspecialchars($order['order_date']); ?>
                        </div>

                        <div>
                            <strong>Total Amount</strong>
                            Rs. <?php echo number_format($order['total_amount'], 2); ?>
                        </div>

                        <div>
                            <strong>Status</strong>
                            <span class="order-status">
                                <?php echo htmlspecialchars($order['status']); ?>
                            </span>
                        </div>

                    </div>

                    <a
                        href="my_orders.php?view=<?php echo $order['id']; ?>"
                        class="order-button">
                        View Order Details
                    </a>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="empty-orders">
                <h2>No Orders Yet 🐾</h2>
                <p>You haven't placed any orders yet.</p>

                <a href="products.php" class="order-button">
                    Start Shopping
                </a>
            </div>

        <?php } ?>

    <?php } ?>

</div>

<?php include "includes/footer.php"; ?>
