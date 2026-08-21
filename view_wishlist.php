<?php 
session_start();
include 'connection.php';

if(!isset($_SESSION["user_id"])){
    header("location:login.php");
    exit(); // Exit after redirect
}

$user_id = $_SESSION["user_id"];
$select = "SELECT * FROM wishlist WHERE user_id = $user_id";
$result = mysqli_query($conn, $select);
?>

<?php
if (isset($_SESSION['wish_message'])) {
    echo "<div class='alert alert-success'>{$_SESSION['wish_message']}</div>";
    unset($_SESSION['wish_message']); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist</title>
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
                                <th>Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($product = mysqli_fetch_assoc($result)): ?>
                                <tr id="row-<?= $product['pid'] ?>"> <!-- Fixed 'id' reference -->
                                    <td>
                                        <img src="<?= $product['image'] ?>" alt="Product">
                                    </td>
                                    <td><?= $product['name'] ?></td>
                                    <td><?= $product['description'] ?></td>
                                    <td><?= $product['qty'] ?></td>
                                    <td><?= $product['price'] ?></td>
                                    <td>
                                        <a href="javascript:void(0);" onclick="confirmRemoval(<?= $product['pid'] ?>)" class="btn bg-danger text-light">Remove</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="6">
                                    <a href="store.php" class="btn btn-primary">Continue Shopping</a>
                                    <a href="buynow.php" class="btn btn-primary float-end" onclick="showCODMessage()">Buy Now</a>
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
    function confirmRemoval(productId) {
        if (confirm("Are you sure you want to remove this product from the wishlist?")) {
            window.location.href = `remove_wishlist.php?id=${encodeURIComponent(productId)}`;
        }
    }

    function showCODMessage() {
         alert("Cash on Delivery");
    }
</script>

</body>
</html>
