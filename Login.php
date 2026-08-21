<?php 

    require("Connection.php");
    include('loading-screen.php');
    session_start();
    if(isset($_POST['login']))
    {
        $phone=$_POST['phone'];
        $password=$_POST['password'];
        $search="select * from ragister where phone='$phone' and password='$password'";
        $r=mysqli_query($conn,$search);

        if(!$r)
            echo mysqli_error($r);
        else
            echo mysqli_error($conn);

        foreach($r as $rows)
        {

        }
        $count=mysqli_num_rows($r);

        if($count>0)
        {
           $_SESSION["user_id"]=$rows["id"];
            $_SESSION['phone']=$rows['phone'];
            $_SESSION['password']=$rows['password'];
            header("location:index.php");
        }
        else
        {
            echo "<script>
                alert('incorrect phone or password ');
            </script>";
            echo mysqli_error($conn);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            height: 100vh;
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items:center;
            background-color: #f5f5f5;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .container{
          width: 60vw;
          display: flex;
          background-color: #fff;
          border-radius: 10px;
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .left-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            background-color: #fff;
            padding: 2rem;
            border-top-left-radius : 10px;  
            border-bottom-left-radius : 10px;  
        }
        .left-section h2 {
            margin-bottom: 1rem;
            font-size: 1rem;
            color: #000;
            text-align: center;
            padding-right: 0px;
        }
        .left-section p {
            margin-bottom: 2rem;
            margin-top: 1rem;
            text-align: center;
            color: black;
        }
        .form-container {
            width: 100%;
            max-width: 400px;
        }
      .form-container input {
            width: 100%;
            margin-bottom: 1rem;
            padding: 0.75rem;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .form-container button {
            width: 100%;
            padding: 0.75rem;
            border: none;
            border-radius: 6px;
            background-color: #000;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1rem;
            transition: background-color 0.3s ease;
        }
        .form-container button:hover {
            background-color: #333;
        }
        .terms {
            display: flex;
            align-items:center;
            gap:10px;
            padding-top:15px;  
        }
        .terms span {
            max-height: 20px;
        }
        .Register-link {
            margin-top: 1rem;
            color: #333;
            font-size: 0.9rem;
        }
        .Register-link a {
            color: #000;
            text-decoration: none;
            font-weight: 600;
        }
        /* .right-section {
            flex: 1;    
            background: url("images/login-banner.jpg") center/cover no-repeat;
            display: flex;
            align-items: flex-end;
            padding-top: 20px;
            color: #fff;
            position: relative;
            border-top-right-radius:10px;
            border-bottom-right-radius:10px;
        } */
        a{
            color: black;
        }
        a:hover{
            color: blue;
        }
        .link{
            padding-bottom:5px;
        }
    </style>
</head>
<body>
  <div class="container">
    <div class="left-section">
        <form method="POST" class="form-container">
          <h1>Login</h1>
          <p>Welcome! please log in to your acoount.</p>
            Phone <input type="text" name="phone" placeholder="Enter Your Phone" pattern="^[0-9]{10}$" required/>
            Password <input type="password" name="password" placeholder="Enter Your Password"  required/>
            <div class="terms">
                <span>
                    <input type="checkbox" name="" id="" required>
                </span>
                <span>
                    I agree to all Terms, Privacy Policy
                </span>
            </div>
            <button type="submit" name="login"  >Login</button>
            <div class="Register-link">New User? <a href="Register.php">Register</a></div>
        </form>
    </div>
    <!--<div class="right-section">
      <div class="overlay-text">
            <h1>Welcom Back!</h1>-->
      </div>
    </div>
    </div>
</body>
</html>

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
