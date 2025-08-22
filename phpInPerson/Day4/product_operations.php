<?php
session_start();
require 'database.php';
 
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
 
$name = $_POST['name'];
$price = $_POST['price'];
$description = $_POST['description'];
$user_id = $_SESSION['user_id'];
 
// Insert the product
$stmt = $pdo->prepare("INSERT INTO product (name, price, description, id) VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $price, $description, $user_id]);
 
echo "<h3>Product added successfully!</h3>";
 
// Fetch and display products
$stmt = $pdo->prepare("SELECT id, name, price, description FROM product WHERE id = ?");
$stmt->execute([$user_id]);
$products = $stmt->fetchAll();
 
echo "<h4>Your Products:</h4>";
echo "<table border='1' cellpadding='10' cellspacing='0'>";
echo "<tr><th>Name</th><th>Price</th><th>Description</th><th>Actions</th></tr>";
 
foreach ($products as $product) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($product['name']) . "</td>";
    echo "<td>\$" . htmlspecialchars($product['price']) . "</td>";
    echo "<td>" . htmlspecialchars($product['description']) . "</td>";
    echo "<td>
        <form action='edit_product.php' method='post' style='display:inline;'>
            <input type='hidden' name='id' value='" . $product['id'] . "'>
            <input type='submit' value='Edit'>
        </form>
        <form action='delete_product.php' method='post' style='display:inline;' onsubmit=\"return confirm('Are you sure you want to delete this product?');\">
            <input type='hidden' name='id' value='" . $product['id'] . "'>
            <input type='submit' value='Delete'>
        </form>
    </td>";
    echo "</tr>";
}
 
echo "</table>";
?>
 