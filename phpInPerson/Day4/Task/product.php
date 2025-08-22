<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
 
<h2>Welcome, <?= $_SESSION['username']; ?>! Add a Product</h2>
<form action="ppp.php" method="POST">
    Product Name: <input type="text" name="name"><br><br>
    Price: <input type="text" name="price"><br><br>
    Description: <textarea name="description"></textarea><br><br>
    <input type="submit" value="Add Product">
</form>
 