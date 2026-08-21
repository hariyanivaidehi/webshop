<?php 
    include "../connection.php";    
    $id = $_GET["order_id"];
    $query = "DELETE FROM ORDERS WHERE id=$id";
    $result = mysqli_query($conn, $query);

    header("location:view_orders.php");
?>