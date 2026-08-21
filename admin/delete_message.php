l<?php

    include('conn.php');
    session_start();

        $x=$_REQUEST['id'];
        $delete="delete from usermessage where id=$x";
        $result=$conn->query($delete);
        header('location:user_message.php');
    
?>