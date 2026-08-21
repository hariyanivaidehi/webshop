<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body 
        {
          font-family: Arial, sans-serif;
          background-color: #f2f2f2; 
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
          margin: 0;
        }
        .container 
        {
          background-color: #ffffff;
          padding: 40px;
          border-radius: 8px;
          box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
          width: 100%;
          max-width: 400px; 
        }
        .title 
        {
          font-size: 32px;
          font-weight: bold;
          color: #333333; 
          text-align: center;
          margin-bottom: 20px;
        }
      .content 
      {
        display: flex;
        flex-direction: column;
      }
      .input-box 
      {
        margin-bottom: 20px;
      }
      .details 
      {
        font-size: 14px;
        font-weight: bold;
        color: #333333;
      }
      input[type="text"], input[type="password"] 
      {
        width: 100%;
        padding: 12px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
      }
      input[type="text"]:focus, input[type="password"]:focus 
      {
        border-color: #684f36; 
        outline: none;
      }
      .button input[type="submit"] 
      {
        width: 100%;
        padding: 14px;
        background-color: #342519;
        color: white;
        border: none;
        border-radius: 700px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s;
      }
      .button input[type="submit"]:hover 
      {
        background-color: #684f36;
      }
      .link1 
      {
        text-align: center;
        margin-bottom: 20px; 
      }
      .link1 a 
      {
        color: #000000;
        text-decoration: none;
        font-weight: bold;
      }
      .link1 a:hover
      {
        color: #333333;
      }
      .link
      {
        text-align: center;
        margin-top: 10px;
      }
      .link a 
      {
        color: #000000;
        text-decoration: none;
        font-weight: bold;
      }
      .link a:hover 
      {
        color: #684f36; 
      }
      @media (max-width: 600px) 
      {
        .container 
        {
          padding: 20px;
        }
        .title 
        {
          font-size: 28px;
        }
        input[type="text"], input[type="password"] 
        {
          padding: 10px;
        }
        
      }
      .content p
      {
        text-align:center;
      }
    </style>
  </head>
<body>
  <div class="container">
    <div class="content">
      <form action="#" method="POST">
      <div class="title">Login</div>
         <p>Welcome Login With Your Account</p>
          <div class="user-details">
          <div class="input-box">
            <span class="details">Username</span>
            <input type="text" placeholder="Enter your username" name="username" required>
          </div>
          <div class="input-box">
            <span class="details">Password</span>
            <input type="password" placeholder="Enter your password" name="password" required>
          </div>
          <div class="button">
            <input type="submit" value="Login" name="login">
           </div>
          <!-- <div class="link">Not a User? 
            <a href="admin_ragister.php" >Sign Up</a>
            <div id="admin1">vaidehi hariyani
                  username=vaidehi24
                  password="vaidehi2409"
            </div> 
          </div>--> 
      </form>
    </div>
  </div>
</body>
</html>
<?php
include("conn.php");
?>
<?php
    session_start();
    if(isset($_POST['login']))
    {
        $username=$_POST['username'];
        $password=md5($_POST['password']);
       

        $select="select username,password from admin where  username='$username' and password='$password'";
        $result=$conn->query($select);

        $count=mysqli_num_rows($result);

        if($count>0)
        {
            foreach($result as $row)
            {
              $username=$row['username'];
              $password=md5($row['password']);
            }
    
            $_SESSION['username']=$username;
            $_SESSION['password']=$password;
           
            header("location:header.php");
        }
        else 
        {
            echo"<div class='alert alert-danger'><strong>User Name or Password Incorrect</strong></div>";
            echo $conn->error;
        }

    }
    

?>
    