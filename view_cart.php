<?php 
session_start();
include 'connection.php';

if(!isset($_SESSION["user_id"])){
    header("location:login.php");
} else {
    $user_id = $_SESSION["user_id"];
    $select = "SELECT * FROM CART WHERE user_id = $user_id";
    $result = mysqli_query($conn, $select);
}
?>

<?php
if (isset($_SESSION['cart_message'])) {
    echo "<div class='alert alert-success'>{$_SESSION['cart_message']}</div>";
    unset($_SESSION['cart_message']); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .quantity-controls button {
            width: 30px;
            height: 30px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            border-radius: 4px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: 0.3s;
        }

        .quantity-controls button:hover {
            background-color: #e0e0e0;
        }

        .table img {
            max-width: 80px;
            height: auto;
        }

        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 10px 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <ul class="list-inline list-unstyled">
                <li><a href="index.php">Back to home</a></li>
            </ul>
        </div>
    </div>
</div>

<div class="container">
    <div class="shopping-cart">
        <div class="col-md-12 col-sm-12 shopping-cart-table">
            <div class="table-responsive">
                <form id="cart-form" action="update_cart.php" method="POST">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Description</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total Amount</th>
                                <th>Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($product = mysqli_fetch_assoc($result)): ?>
                                <tr id="row-<?= $product['id'] ?>">
                                    <td>
                                        <img src="<?= $product['image'] ?>" alt="Product">
                                    </td>
                                    <td><?= $product['name'] ?></td>
                                    <td><?= $product['description'] ?></td>
                                    <td>
                                        <div class="quantity-controls">
                                            <button type="button" onclick="updateQuantity(<?= $product['id'] ?>, -1)">−</button>
                                            <span id="quantity-<?= $product['id'] ?>"><?= $product['quantity'] ?></span>
                                            <button type="button" onclick="updateQuantity(<?= $product['id'] ?>, 1)">+</button>
                                            
                                            <input type="hidden" name="quantity[<?= $product['id'] ?>]" id="input-quantity-<?= $product['id'] ?>" value="<?= $product['quantity'] ?>">
                                        </div>
                                    </td>
                                    <td><?= $product['price'] ?></td>
                                    <td id="total-<?= $product['id'] ?>"><?= $product['tot_amt'] ?></td>
                                    <td>
                                        <a href="javascript:void(0);" onclick="confirmRemoval(<?= $product['id'] ?>)" class="btn bg-danger text-light">Remove</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7">
                                    <a href="store.php" class="btn btn-primary">Continue Shopping</a>
                                    <button type="button" class="btn btn-primary pull-right" onclick="confirmUpdate()">Update Cart</button>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="7">
                                    <a href="buynow.php" class="btn btn-primary pull-right" onclick="showCODMessage()">Buy Now</a>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateQuantity(productId, change) {
        let quantityElement = document.getElementById('quantity-' + productId);
        let inputElement = document.getElementById('input-quantity-' + productId);
        let totalElement = document.getElementById('total-' + productId);

        let currentQuantity = parseInt(quantityElement.innerText);
        let price = parseFloat(totalElement.innerText) / currentQuantity;

        let newQuantity = currentQuantity + change;

        if (newQuantity > 0) {
            quantityElement.innerText = newQuantity;
            inputElement.value = newQuantity;
            totalElement.innerText = (price * newQuantity).toFixed(2);
        }
    }

    function confirmRemoval(productId) {
        if (confirm("Are you sure you want to remove this product from the cart?")) {
            window.location.href = `remove_cart.php?id=${productId}`;
        }
    }

    function confirmUpdate() {
        if (confirm("Are you sure you want to update the cart?")) {
            document.getElementById('cart-form').submit();
        }
    }

    function showCODMessage() {
         alert("Cash on Delivery");
    }
</script>

</body>
</html>
