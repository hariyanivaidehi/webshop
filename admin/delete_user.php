l<?php

    include('conn.php');
    session_start();

        $x=$_REQUEST['id'];
        $delete="delete from ragister where id=$x";
        $result=$conn->query($delete);
        header('location:show_user.php');
    
?>