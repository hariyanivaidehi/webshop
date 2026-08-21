<?php
include("Connection.php");
include('Loading-screen.php');
session_start();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url("images/Background.jpg");
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            max-width: 400px;
            width: 100%;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.1);
            background: #ffffff;
        }
        .card-title {
            font-size: 22px;
            font-weight: bold;
            color: #4A4A4A;
            text-align: center;
        }
        .btn-custom {
            border-radius: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card mx-auto">
            <h2 class="card-title">Change Password</h2>
            <hr>
            <form action="" method="post">
                <div class="mb-3">
                    <label for="NewPassword" class="form-label">New Password</label>
                    <input type="password" name="New_Password" class="form-control" placeholder="Enter New Password" required>
                </div>
                <div class="mb-3">
                    <label for="ConfirmPassword" class="form-label">Confirm Password</label>
                    <input type="password" name="Confirm_Password" class="form-control" placeholder="Confirm Your Password" required>
                </div>
                <div class="d-flex gap-2 justify-content-end">
                    <input type="submit" value="Update" name="Update" class="btn btn-primary btn-custom">
                    <a href="user.php" class="btn btn-danger btn-custom">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    <script>
    // Show main content after 2 seconds and hide the loading screen
    window.onload = () => {
        setTimeout(() => {
            const loadingScreen = document.getElementById('loading-screen');
            const mainContent = document.getElementById('main-content');

            loadingScreen.style.display = 'none'; // Hide loading screen
            mainContent.style.display = 'block'; // Show main content
        }, 2000); // Delay of 2 seconds
    };
</script>
</body>
</html>


    <?php
    if(isset($_POST['Update'])){

        $New_Password =$_POST['New_Password'];
        $Confirm_Password =$_POST['Confirm_Password'];

        if($New_Password == $Confirm_Password){

            $Update = "update ragister set password='$New_Password',confirmpassword='$Confirm_Password' where phone='$_SESSION[phone]'";
            $Trigger = $conn->query($Update);

            if($Trigger){
                echo("<script> alert('Passwod Is Changed'); window.location.href='index.php'; </script>");
            }else{
                echo("<script> alert('Failed To Change Passwod');  </script>");
            }
        }else{
            echo("<script> alert('New Password & Confirm Password Both Are Not Same');</script>");
        }
    }
?>
