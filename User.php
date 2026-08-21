<?php 
    include("Connection.php");
    include('Loading-screen.php');
?>
<?php
    session_start();
    if(!isset($_SESSION['phone']))
 {
    header("location:login.php");
 }
?>
<?php
    $select = "select * from ragister where phone='$_SESSION[phone]'";
    $Trigger = $conn->query($select);
    $Count = mysqli_num_rows($Trigger);
    if($Count>0){
        foreach($Trigger as $Data){ }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url("images/Background.jpg");
            background: cover;
            /* background-repeat: no-repeat; */
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.1);
            background: #ffffff;
            padding: 30px;
        }
        .card-title {
            font-size: 26px;
            font-weight: bold;
            color: #4A4A4A;
        }
        .btn-custom {
            border-radius: 10px;
            font-weight: bold;
        }
        .btn-custom:hover {
            background-color: black;
        }
        .btn-edit {
            background-color: #b79d9b;
            color:white;
        }
        .btn-pass {
            background-color: #b79d9b;
            color:white;
        }
        
        .btn-log {
            background-color: #8eb69b;
            color: black;
        }
        .btn-back {
            background-color: transparent;
        }
    </style>
</head>
<div class="container">
        <div class="text-center mb-3">
            <a href="index.php" class="btn btn-back btn-custom"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;"><path d="m21.743 12.331-9-10c-.379-.422-1.107-.422-1.486 0l-9 10a.998.998 0 0 0-.17 1.076c.16.361.518.593.913.593h2v7a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-4h4v4a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-7h2a.998.998 0 0 0 .743-1.669z"></path></svg>
            Back to Home</a>
        </div>
        <div class="card text-center mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <img src="<?php echo $Data["image"]; ?>" class="rounded-circle mb-3" style="max-width: 100px" alt="User Avatar">
                <h2 class="card-title">User Profile</h2>
                <hr>
                <div class="text-start">
                    <p><strong>Fullname:</strong> <?php echo $Data["fullname"]; ?></p>
                    <p><strong>Username:</strong> <?php echo $Data["username"]; ?></p>
                    <p><strong>Phone No:</strong> <?php echo $Data["phone"]; ?></p>
                    <p><strong>Email:</strong> <?php echo $Data["email"]; ?></p>
                    <p><strong>Gender:</strong> <?php echo $Data["gender"]; ?></p>
                    <p><strong>Address:</strong> <?php echo $Data["address"]; ?></p>
                </div>
                <hr>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="Edit.php?id=<?php echo $Data['id']; ?>" class="btn btn-edit btn-custom:hover">Edit Profile</a>
                    <a href="change_password.php" class="btn btn-pass btn-custom:hover">Change Password</a>
                </div>
                <div class="mt-3">
                    <a href="logout.php" class="btn btn-log w-100">Logout</a>
                </div>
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
