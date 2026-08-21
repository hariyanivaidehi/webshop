
<?php 
    require "Connection.php";
    if(isset($_POST['signup']))
    {
        $username=$_POST['username'];
        $email=$_POST['email'];
        $password=$_POST['password'];

        $insert="INSERT INTO USERS(username,email,password) VALUES ('$username', '$email', '$password');";

        $r=mysqli_query($conn,$insert);

        if(!$r)
            echo "<script>
                alert('email already exist ');
            </script>";
        else {
            echo "<script> 
            SignUp succesfully!</script>";
            echo mysqli_error($conn);
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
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
            background-color: #f5f5f5;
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
            text-align: center;
            color: blue;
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
        .google-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 5px;
            background-color:white;
            padding: 0.60rem;
            border: 1px solid #888;
            border-radius: 20px;
            text-align: center;
            margin-bottom: 1.0rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
          }
        .google-btn img
        {
            height: 20px;
        }
        .google-btn:hover {
            background-color: transparent;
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
        .login-link {
            margin-top: 1rem;
            color: #333;
            font-size: 0.9rem;
        }
        .login-link a {
            color: #000;
            text-decoration: none;
            font-weight: 600;
        }
        .right-section {
            flex: 1;
            background: url('https://via.placeholder.com/600x800') center/cover no-repeat;
            display: flex;
            align-items: flex-end;
            padding-top: 2x;
            color: #fff;
            position: relative;
            border-top-left-radius: 80px;
            border-bottom-left-radius: 80px;
        }
        .overlay-text {
            background-image: url("images/Wallpaper.jpeg");
            height: 100vh;
            background-repeat: no-repeat;
            border-radius: 50px;
            color: #000;
            padding-top: 2rem;
            background-size:cover;
        }
        .overlay-text h2 {
            font-size: 1.9rem;
            margin-bottom: 1rem;
            padding-top: 550px;
            text-align: center;
        }
        .overlay-text p {
            text-align: center;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            padding: 3px;
        }

        .badges {
          display: flex;
           gap: 1rem;
           position: absolute;
            bottom:10px;
            left:50%;
            transform:translateX(-50%);
        }
        .badge {
            background-color: transparent;
            color: #000;
            padding : 10px;
            border: 1px solid #888;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            /* position: absolute; */
          }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .right-section {
                height: 300px;
                border-radius: 0;
            }
        }
        a{
            color: black;
        }
        a:hover{
            color: blue;
        }
    </style>
</head>
<body>
    <div class="left-section">
        <form method="POST" class="form-container">
            <h2>Create your account</h2>
            <div class="google-btn"><img src="images\googlelogo.png"><a href="https://accounts.google.com/v3/signin/identifier?checkedDomains=youtube&continue=https%3A%2F%2Faccounts.google.com%2F&ddm=1&flowName=GlifWebSignIn&followup=https%3A%2F%2Faccounts.google.com%2F&hl=en-GB&ifkv=ASSHykq1IQmKql9Ez4OzQGyA6gceSFWJD9jsVVwzDbKBicVxs08NVLUIPy6s-0oHXWnlkXAuEIjW&pstMsg=1&flowEntry=AccountChooser">Login with Google</a></div>
            <p style="text-align: center; margin: 1rem 0; color: #555;">or</p>
            Username <input name="username" type="text" placeholder="Enter Your Username" required>
            E-mail <input name="email" type="email" placeholder="Enter Your Email" required>
            Password <input name="password" type="password" placeholder="Enter Your Password" required>
            <div class="terms">
                <span>
                    <input type="checkbox" name="" id="" required>
                </span>
                <span>
                    I agree to all Terms, Privacy Policy
                </span>
                   
            </div>

            <button type="submit" name="signup">Sign Up</button>
            <div class="login-link">Already have an account? <a href="Login.php">Log In</a></div>
        </form>
    </div>
    <div class="right-section">
      <div class="overlay-text">
            <h2>Discovering the Best Clothes for Your Wardrobe</h2>
            <p>Discover a curated collection of unique and high-quality products, all conveniently delivered to your doorstep, allowing you to shop your favorite brands and styles with ease, anytime, anywhere." </p>
            <div class="badges row" >
                <div class="col-6 badge mr-5">✅ 100% Guarantee</div>
                <div class=" col-6 badge">🚚 Free delivery india area</div>
            </div>
        </div>
    </div>
</body>
</html>
