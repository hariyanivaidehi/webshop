<?php 
    include 'connection.php';
    $id=$_GET["id"];
    $delete = "DELETE FROM cart WHERE id = $id";
    $result = mysqli_query($conn, $delete);
    header("location:view_cart.php");
?>