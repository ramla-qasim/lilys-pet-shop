
<?php
$conn = mysqli_connect(
    "localhost",
    "YOUR_DB_USERNAME",
    "YOUR_DB_PASSWORD",
    "lilys_pet_shop"
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
