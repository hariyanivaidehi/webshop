l<?php

    include('conn.php');
    session_start();

        $x=$_REQUEST['pid'];
        $delete="delete from store where pid=$x";
        $result=$conn->query($delete);
        header('location:show_product.php');
    
?>