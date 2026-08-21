<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST['quantity'] as $id => $quantity) {
        $id = intval($id);
        $quantity = intval($quantity);

        if ($quantity > 0) {
            $result = mysqli_query($conn, "SELECT price FROM CART WHERE id = $id");
            if ($row = mysqli_fetch_assoc($result)) {
                $price = $row['price'];
                $total = $price * $quantity;
                mysqli_query($conn, "UPDATE CART SET quantity = $quantity, tot_amt = $total WHERE id = $id");
            }
        }
    }
    $_SESSION['cart_message'] = "Your cart has been updated successfully!";
    header("Location: view_cart.php");
    exit();
}
?>