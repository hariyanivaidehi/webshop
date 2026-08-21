<?php 
include("Connection.php");
session_start();

if(isset($_POST['save'])) {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];

    if ($password !== $confirmpassword) {
        echo "<script>alert('Passwords do not match');</script>";
        exit;
    }

    
    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "img/";
        $imageName = basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;
        $fileType = pathinfo($targetFile, PATHINFO_EXTENSION);

        $allowedTypes = ['jpg', 'jpeg', 'png'];
        if (in_array($fileType, $allowedTypes)) {
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $image = $targetFile;
            } else {
                echo "<script>alert('Failed to upload the image');</script>";
                exit;
            }
        } else {
            echo "<script>alert('Invalid file format. Only JPG, PNG, and JPEG are allowed');</script>";
            exit;
        }
    }


    $insert = "INSERT INTO ragister (fullname, username, password, confirmpassword, email, phone, address, gender, image) 
               VALUES ('$fullname', '$username', '$password', '$confirmpassword', '$email', '$phone', '$address', '$gender', '$image')";

    $result = $conn->query($insert);

    if ($result) {
        echo "<script>alert('Record Has Been Inserted');</script>";
        header("location:user.php");
        exit;
    } else {
        echo "<script>alert('Database Error: ".$conn->error."');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 500px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        .profile-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 15px;
        }
        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #1d1915;
            display: block;
        }
        .add-picture-text {
            font-size: 14px;
            color: gray;
            margin-top: 5px;
        }
        .upload-btn {
            display: block;
            margin-top: 10px;
            width: 80%;
        }
        .btn-custom {
            background-color: #1d1915;
            color: white;
            font-weight: bold;
        }
        .btn-custom:hover {
            background-color: #695441;
        }
    </style>
</head>
<body>

<div class="container">
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3 text-center">
            <h4><b>Profile</b></h4>
        </div>
        
        <div class="profile-container">
            <img id="preview" src="https://via.placeholder.com/120" class="profile-pic" alt="Profile Picture">
            <p class="add-picture-text">ADD PICTURE</p>
            <input type="file" id="profilepicture" name="image" class="form-control upload-btn" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Full Name*</label>
            <input type="text" name="fullname" class="form-control" pattern="^[A-Za-z\s]{1,50}$" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Username*</label>
            <input type="text" name="username" class="form-control" pattern="^[a-zA-Z][a-zA-Z0-9_.]{0,29}$" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password*</label>
            <input type="password" name="password" class="form-control" pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm Password*</label>
            <input type="password" name="confirmpassword" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone Number*</label>
            <input type="text" name="phone" class="form-control" pattern="^[0-9]{10}$"  maxlength="10"  required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email ID*</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender*</label>
            <div>
                <input type="radio" name="gender" value="male" class="form-check-input" required> Male
                <input type="radio" name="gender" value="female" class="form-check-input" required> Female
                <input type="radio" name="gender" value="other" class="form-check-input" required> Other
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Address*</label>
            <input type="text" name="address" class="form-control" pattern="^[A-Za-z0-9\s,.]{1,100}$" required>
        </div>

        <div class="text-center">
            <input type="submit" name="save" class="btn btn-custom w-100 text-white" value="Save">
        </div>
    </form>
</div>

<script>

    document.getElementById('profilepicture').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>

</body>
</html>
