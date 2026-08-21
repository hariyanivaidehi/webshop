<?php 
include("conn.php");
session_start();

if (!isset($_SESSION["username"])) {
    echo "<script>alert('No data found, please create your account.'); window.location.href='admin_ragister.php';</script>";
    exit();
}

$select = "SELECT * FROM admin WHERE username='{$_SESSION['username']}'";
$Trigger = $conn->query($select);
$Count = mysqli_num_rows($Trigger);

if ($Count > 0) {
    $Data = $Trigger->fetch_assoc(); 
} else {
    $Data = null; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        body {
            /* background-image: url('img/background.jpg'); */
            font-family: Arial, sans-serif;
        }
        .profile-container {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
            width: 50%;
        }
        .btn-custom {
            color: white;
            font-weight: bold;
            padding: 6px 15px;
            border-radius: 5px;
        }
        .btn-back {
            background-color: transparent;
            color:black;
            border: 2px solid #888;
        }
        .btn-update, .btn-pass {
            background-color: #b79d9b;
            color: white;
        }
        .profile-header {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            padding-bottom: 15px;
        }
        .profile-info {
            font-size: 18px;
            padding: 8px 0;
        }
        .btn-log {
            background-color: #8eb69b;
            color: black;
        }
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
    </style>
</head>
<body>
<nav class="navbar d-flex justify-content-between">
    <a href="#" class="navbar-brand">Admin Profile</a>
    <a href="header.php" class="back-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);">
            <path d="m21.743 12.331-9-10c-.379-.422-1.107-.422-1.486 0l-9 10a.998.998 0 0 0-.17 1.076c.16.361.518.593.913.593h2v7a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-4h4v4a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-7h2a.998.998 0 0 0 .743-1.669z"></path>
        </svg>
        Back To Home
    </a>
</nav>

<div class="container bg-light d-flex flex-column align-items-center">
    <div class="profile-container">
        <div class="profile-header">Admin Profile</div>

        <?php if ($Data): ?>
            <div class="profile-info"><strong>Full Name:</strong> <?php echo $Data["fullname"]; ?></div>
            <div class="profile-info"><strong>Username:</strong> <?php echo $Data["username"]; ?></div>
            <div class="profile-info"><strong>Email:</strong> <?php echo $Data["email"]; ?></div>
            <div class="profile-info"><strong>Contact No:</strong> <?php echo $Data["phone"]; ?></div>

            <div class="d-flex justify-content-between mt-4">
                <a href="admin_update.php?id=<?php echo $Data['id']; ?>" class="btn btn-update btn-custom">Update</a>
                <a href="admin_change_password.php" class="btn btn-pass">Change Password</a>
            </div>
        <?php else: ?>
            <div class="profile-info text-center">
                <strong>No data found, please create your account.</strong>
            </div>
        <?php endif; ?>

        <div class="text-center w-100">
            <a href="logout.php" class="btn btn-log" onclick="return confirm('Are you sure you want to log out?');">Logout</a>
        </div>
    </div>
</div>

</body>
</html>
