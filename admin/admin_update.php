<?php 

    include("conn.php");
    session_start();
        $x=$_REQUEST['id'];
        $select="select * from admin where id=$x";
        $result=$conn->query($select);

        foreach($result as $row)
        {
            $fullname=$row['fullname'];
            $username=$row['username'];
            $email=$row['email'];
            $phone=$row['phone'];
           // $address=$row['address'];
           // $gender=$row['gender'];
           // $image=$row['photo'];
        }
    
?>


<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="bootstrap.min.css">
        <title>user_update</title>
    </head>
    <body>
        <style>

            .navbar {
                background-color: #fff;
                padding: 10px;
            }
            .navbar-brand {
                color: #000;
                font-size: 25px;
                font-weight: bold;
                text-decoration: none;
                padding-left: 20px;
            }
            .back-btn {
                padding: 8px 20px;
                border-radius: 10px;
                background-color: transparent;
                color: #000;
                text-align: center;
                text-decoration: none;
                font-size: 12px;
                transition: 0.3s;
            }
            .btn{
                background-color: #b79d9b;
                color: white;
            }
        </style>
    <nav class="navbar d-flex justify-content-between">
    <a href="#" class="navbar-brand">Update Profile</a>
    <a href="header.php" class="back-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);">
            <path d="m21.743 12.331-9-10c-.379-.422-1.107-.422-1.486 0l-9 10a.998.998 0 0 0-.17 1.076c.16.361.518.593.913.593h2v7a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-4h4v4a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-7h2a.998.998 0 0 0 .743-1.669z"></path>
        </svg>
        Back To Home
    </a>
    </nav>

        <div class="container bg-white mt-5 RoundedCorners shadow">
            <form action="" method="post">
                <div class="row p-2">
                    <div class="col-10 h5 text-center Web-Titles"> Update Profile </div>
                    
                </div>
                <div class="row p-2">
                    <div class="col">
                        <label for="Name"> FullName </label>
                        <input type="text" name="fullname" id="" class="form-control" placeholder="Enter Your Name Here" value="<?php echo $row["fullname"];?>" required onkeypress="return(event.charCode>=65 && event.charCode<=90) || (event.charCode>=97 && event.charCode<=122) || event.charCode==32">
                    </div>
                </div>
                <div class="row p-2">
                    <div class="col">
                        <label for="Name"> username </label>
                        <input type="text" name="username" id="" class="form-control" placeholder="Enter Your Name Here" value="<?php echo $row["username"];?>" required onkeypress="return(event.charCode>=65 && event.charCode<=90) || (event.charCode>=97 && event.charCode<=122) || event.charCode==32">
                    </div>
                </div>

                <div class="row p-2">
                    <div class="col">
                        <label for="Email"> Email </label>
                        <input type="email" name="email" id="" class="form-control" placeholder="Enter Your Email Here" value="<?php echo $row["email"];?>" required>
                    </div>
                </div>

                <div class="row p-2">
                    <div class="col">
                        <label for="PhoneNo">phone no </label>
                        <input type="text" name="phone" id="" class="form-control" placeholder="Enter Your Phone No Here" value="<?php echo $row["phone"];?>" required minlength="10" maxlength="10" onkeypress="return(event.charCode>=48 && event.charCode<=57)">
                    </div>
                </div>

                <div class="row p-2">
                    <div class="col-6 text-end">
                        <input type="submit" name="btn" value="Update" class="btn text-white">
                    </div>

                    <div class="col-6 text-start"> 
                    <button type='submit' name="cancel" class="btn text-white"> Cancel</button> </div>
                </div>
            </form>
        </div> 
    </body>

<?php

    if(isset($_POST['btn']))
    {
        
       
        $fullname=$_POST['fullname'];
        $username=$_POST['username'];
        $email=$_POST['email'];
        $phone=$_POST['phone'];
        $update="update admin set fullname='$fullname',username='$username',email='$email',phone='$phone' where id=$x";
        $result=$conn->query($update);

            if($result)
            {
               echo "<script> alert('Record Has Been Updated');  </script>";
                header("location:admin_profile.php");
            }
            else
            {
                echo $conn->error;
            }

       
    }
?>
<?php
if(isset($_POST['cancel']))
{
    header("location:admin_profile.php");
}

?>