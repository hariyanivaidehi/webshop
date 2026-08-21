<?php 
    session_start();
    include "connection.php";    
    $user_id = $_SESSION["user_id"];
    $query = "INSERT INTO ORDERS(user_id, status) VALUES($user_id, 1)";
    $result = mysqli_query($conn, $query);
    echo "<script>";
    if($result) {
        echo "<script>  alert('order placed successfully');</script>";
    } else  {
        echo "alert('unknown error occured');";
    }
    echo "</script>";
    header("location:index.php")
?>