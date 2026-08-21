<?php
 session_start();
   include('Connection.php');
?>
<?php
$user_id = $_SESSION['user_id'];
    $pid = $_GET["pid"];
    
    echo $user_id;
    $check = "SELECT * FROM wishlist WHERE pid=$pid AND user_id=$user_id";
    $r = mysqli_query($conn, $check);
    if(mysqli_num_rows($r) > 0) {
        echo "<script> alert('product already exist');</script>";
        header("location:view_wishlist.php");
    } 
    $select = "SELECT * FROM store where pid=$pid";
    $result = mysqli_query($conn,$select);

    print_r($result);
    
    foreach ($result as $product) {}
        
    $pid = $product["pid"];
    $name = $product["name"];
    $image= $product["image"];
    $price = $product["price"];
    $qty = $product["qty"];
    $description = $product["description"];
   
    
    $result = null;
    
    $insert = "INSERT INTO wishlist(pid,user_id, name, price, image,description, qty) VALUES ($pid,$user_id, '$name', '$price', '$image', '$description', $qty)";
    
    try {
        $result = mysqli_query($conn, $insert);
        echo "<script>added to wishlist successfully !<script>";
        echo "<script> alert('success');</script>";
        header("location:view_wishlist.php");
    } catch (\Throwable $th) {
        echo "<script> alert('error');</script>";
        echo $th->getMessage();
    }

?>

