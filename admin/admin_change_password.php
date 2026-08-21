<?php
include("conn.php");
session_start();
$select = "select password from admin where username='$_SESSION[username]'";
$result = $conn->query($select);
   //$row=mysql_fetch_assoc($select);

//$row=mysqli_fetch_assoc($result);

//foreach($result as $row){}
   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>change password</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body>
<div class="container mt-5 bg-white RoundedCorners shadow">
            <form action="" method="post">
                <div class="row p-3">
                    <div class="col-10 text-center h5 Web-Titles"> Change Password </div>
                    <!-- <div class="col-2 text-end"> <a href="Admin-Profile.php"> <img src="../Images/Back.png" alt="" width="30px"> </a> </div> -->
                </div>

                <div class="row p-3">
                    <div class="col">
                        <label for="CurrentPassword"> Current Password </label>
                        <input type="password" name="Current_Password" required class="form-control" placeholder="Enter Your Current Password Here" required>
                    </div>
                </div>

                <div class="row p-3">
                    <div class="col-6 text-end">
                        <input type="submit" value="Check" name="check" class="btn bg-primary text-white">
                    </div>

                    <div class="col-6">
                        <a href="#" class="btn bg-danger text-white"> Cancel</a>
                    </div>
                </div>
            </form>
        </div>
</body>
</html>
<?php
if(isset($_POST['check']))
{
    
   $Current_Password = md5($_POST['Current_Password']);

   $select="select username,password,phone from admin where username='$_SESSION[username]'";
   $result=$conn->query($select);
  foreach($result as $row)
  {
              $username=$row['username'];
              $password=md5($row['password']);
              $phone=$row['phone'];
  }
 
    if($Current_Password ==$row['password']){
       // $_SESSION['Change-Password'] = 1;
       header("location:new_password.php");
    }
    else{
        $conn->error;
        //echo("<script> alert('Passwod Is Incorrect');</script>");
        echo "password incuurnt";
    }

   
}

?>