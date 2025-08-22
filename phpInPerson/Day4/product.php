<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        .product_form {
            display: none;
        }
        .flex {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 30%;
        }
    </style>
</head>
<body>
    <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></p>
    <ul>
        <li>Product A</li>
        <li>Product B</li>
        <li>Product C</li>
    </ul>

    <button id="add_product_btn">Add Product</button>

    <form action="product.php" method="POST" class="product_form">
        Product Id: <input type="txt" name="product_id">
        Product name: <input type="text" name="product_name">
        Product details: <input type="text" name="product_details">
        <input type="submit" value="Add">
    </form>

    <!-- script -->
    <script>
        var productForm = document.querySelector(".product_form");
        var addProductBtn = document.querySelector("#add_product_btn");

        addProductBtn.addEventListener('click', show);

        function show() {
            productForm.classList.add('flex');
        }
    </script>
</body>
</html>
