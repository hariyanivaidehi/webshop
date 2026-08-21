<?php 
    include 'connection.php';
    $id=$_GET["id"];
    $delete = "DELETE FROM wishlist WHERE pid = $id";
    $result = mysqli_query($conn, $delete);
    header("location:view_wishlist.php");
?>