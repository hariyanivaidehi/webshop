<?php
include("conn.php");
session_start();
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
<div class="container bg-white RoundedCorners shadow">
            <form action="" method="post">
                <div class="row p-3">
                    <div class="col text-center h5 Web-Titles"> Change Password </div>
                </div>

                <div class="row p-3">
                    <div class="col">
                        <label for="NewPassword"> New Password </label>
                        <input type="password" name="New_Password" required class="form-control" placeholder="Enter New Password Here" required>
                    </div>
                </div>

                <div class="row p-3">
                    <div class="col">
                        <label for="ConfirmPassword"> Confirm Password </label>
                        <input type="password" name="Confirm_Password" required class="form-control" placeholder="Confirm Your Password" required>
                    </div>
                </div>
                
                <div class="row p-3">
                    <div class="col-6 text-end">
                        <input type="submit" value="Update" name="Update" class="btn bg-primary text-white">
                    </div>
                    <div class="col-6">
                        <a href="Admin-Profile.php" class="btn bg-danger text-white"> Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </body>
    </html>

    <?php
    if(isset($_POST['Update'])){

        $New_Password = md5($_POST['New_Password']);
        $Confirm_Password =md5($_POST['Confirm_Password']);

        if($New_Password == $Confirm_Password){

            $Update = "update admin set password='$New_Password',confirmpassword='$Confirm_Password' where username='$_SESSION[username]'";
            $Trigger = $conn->query($Update);

            if($Trigger){
               // $_SESSION['Change-Password'] = 0;
                echo("<script> alert('Passwod Is Changed'); window.location.href='admin_profile.php'; </script>");
            }else{
                echo("<script> alert('Failed To Change Passwod');  </script>");
                $conn->error;
            }
        }else{
            echo("<script> alert('New Password & Confirm Password Both Are Not Same');</script>");
        }
    }
?>