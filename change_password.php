<?php
    include("Connection.php");
    include('Loading-screen.php');
    session_start();
    $select = "select password from ragister where phone='$_SESSION[phone]'";
    $result = $conn->query($select);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url("images/Background.jpg" );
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
                    <label for="CurrentPassword" class="form-label">Current Password</label>
                    <input type="password" name="Current_Password" class="form-control" placeholder="Enter Your Current Password" required>
                </div>
                <div class="d-flex gap-2 justify-content-end">
                    <input type="submit" value="Check" name="check" class="btn btn-primary btn-custom">
                    <a href="user.php" class="btn btn-danger btn-custom">Cancel</a>
                </div>
            </form>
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
<?php
if(isset($_POST['check']))
{
    
   $Current_Password =$_POST['Current_Password'];

   $select="select phone,password from ragister where phone='$_SESSION[phone]'";
   $result=$conn->query($select);
  foreach($result as $row)
  {
              $phone=$row['phone'];
              $password=$row['password'];
  }
 
    if($Current_Password ==$row['password']){
       header("location:new_password.php");

    }
    else{
        $conn->error;
        echo "<script>alert('Incorrect password! Please try again.');</script>";
    }
    }
?>