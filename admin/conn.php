<?php 

$conn=new mysqli("localhost","root","","webshop");

if(!$conn)
{
    echo $conn->error;
}
else{
    // echo "conected...";
}
?>