
<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$message = "";
$error = "";

// Update profile
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email.";
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE users SET name = ?, email = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $user_id);

        try {
            mysqli_stmt_execute($stmt);

            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;

            $message = "Profile updated successfully!";

        } catch (mysqli_sql_exception $e) {
            $error = "This email is already registered.";
        }
    }
}

// Get current user information
$stmt = mysqli_prepare(
    $conn,
    "SELECT name, email FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$page_title = "My Profile - Lily's Pet Shop";

include "includes/header.php";
include "includes/menu.php";
?>

<style>
.profile-container {
    max-width: 550px;
    margin: 50px auto;
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.profile-container h1 {
    text-align: center;
    color: #bd7890;
    margin-bottom: 25px;
}

.profile-container label {
    display: block;
    margin: 15px 0 7px;
    font-weight: bold;
}

.profile-container input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
    box-sizing: border-box;
}

.profile-container button {
    width: 100%;
    margin-top: 22px;
    padding: 13px;
    border: none;
    border-radius: 7px;
    background: #bd7890;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

.profile-container button:hover {
    background: #a85f79;
}

.success-message {
    background: #e5f6e9;
    color: #26723b;
    padding: 12px;
    border-radius: 7px;
}

.error-message {
    background: #ffe8e6;
    color: #b42318;
    padding: 12px;
    border-radius: 7px;
}
</style>

<div class="profile-container">

    <h1>👤 My Profile</h1>

    <?php if ($message !== "") { ?>
        <p class="success-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <?php if ($error !== "") { ?>
        <p class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Your Name</label>
        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($user['name']); ?>"
            required
        >

        <label>Your Email</label>
        <input
            type="email"
            name="email"
            value="<?php echo htmlspecialchars($user['email']); ?>"
            required
        >

        <button type="submit">Update Profile</button>

    </form>

</div>

<?php include "includes/footer.php"; ?>
