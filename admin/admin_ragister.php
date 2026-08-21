


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
</head>
<body>
  <style>
    /* Import Google Font */
/* Import Google Font */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: white; /* Plain white background */
}

.container {
    width: 100%;
    max-width: 500px;
    padding: 25px 30px;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    text-align: center;
    background: white;
}

.container .title {
    font-size: 25px;
    font-weight: 600;
    margin-bottom: 20px;
    color: #333;
    text-decoration: none;
}

.content form .user-details {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.user-details .input-box {
    width: 100%;
}

.user-details .input-box span.details {
    font-weight: 500;
    display: block;
    margin-bottom: 5px;
    text-align: left;
}

.user-details .input-box input {
    width: 100%;
    padding: 10px;
    font-size: 16px;
    border: 2px solid #ccc;
    border-radius: 5px;
    outline: none;
    transition: all 0.3s ease;
}

.user-details .input-box input:focus {
    border-color: black;
}

.button {
    margin-top: 20px; /* Space between form and button */
}

.button input {
    width: 100%;
    height: 45px;
    border: none;
    outline: none;
    background: #342519;
    color: white;
    font-size: 18px;
    font-weight: 500;
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s ease;
}


.link {
    margin-top: 15px;
    font-size: 14px;
}

.link a {
    color: #007bff;
    text-decoration: none;
    font-weight: 500;
}

.link a:hover {
    text-decoration: underline;
}

/* Responsive Design */
@media(max-width: 450px) {
    .container {
        width: 90%;
        padding: 20px;
    }
}

  </style>

    <div class="container">
        <div class="title">Registration</div>
        <div class="content">
            <form action="#" method="POST">
                <div class="user-details">
                    <div class="input-box">
                        <span class="details">Full Name</span>
                        <input type="text" placeholder="Enter your name" name="fullname" onkeypress="return /^[a-zA-Z\s]*$/.test(event.key)" required>
                    </div>
                    <div class="input-box">
                        <span class="details">Username</span>
                        <input type="text" placeholder="Enter your username" name="username" required>
                    </div>
                    <div class="input-box">
                        <span class="details">Email</span>
                        <input type="email" placeholder="Enter your email" name="email" required>
                    </div>
                    <div class="input-box">
                        <span class="details">Phone Number</span>
                        <input type="text" placeholder="Enter your number" name="phone" onkeypress="return event.charCode >= 48 && event.charCode <= 57" required>
                    </div>
                    <div class="input-box">
                        <span class="details">Password</span>
                        <input type="password" placeholder="Enter your password" name="password" required>
                    </div>
                    <div class="input-box">
                        <span class="details">Confirm Password</span>
                        <input type="password" placeholder="Confirm your password" name="confirmpassword" required>
                    </div>
                </div>
                <div class="button">
                    <input type="submit" value="Register" name="btn">
                </div>
                <div class="link">
                    Already have an account? <a href="admin_login.php">Login</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
<?php
include("conn.php");
?>

<?php
  if(isset($_POST['btn']))
  {
    $fullname=$_POST['fullname'];
    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=md5($_POST['password']);
    $confirmpassword=md5($_POST['confirmpassword']);
    $phone=$_POST['phone'];
   // $address=$_POST['address'];
   // $gender=$_POST['gender'];
   
    $insert="insert into admin(fullname,username,email,password,phone,confirmpassword )values('$fullname','$username','$email','$password','$phone','$confirmpassword ')";
    $result=$conn->query($insert);

    if($result)
    {
         echo "<script>window.location.href='admin_login.php';</script>";
       
    }
    else
    {
         echo  $conn->error;
       // echo mysqli_error($conn);
    }
  }
 

?>
