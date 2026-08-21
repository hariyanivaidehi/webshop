<?php 
include('Loading-screen.php');
include("Connection.php");
session_start();

$x = $_REQUEST['id'];
$select = "SELECT * FROM ragister WHERE id = $x";
$result = $conn->query($select);

foreach ($result as $row) {
    $fullname = $row['fullname'];
    $username = $row['username'];
    $email = $row['email'];
    $address = $row['address'];
    $gender = $row['gender'];
    $image = $row['image']; 
}

if(isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];

    try {
        if (!empty($_FILES['profilepicture']['name'])) {
            $targetDir = "uploads/"; 
            $fileName = basename($_FILES['profilepicture']['name']);
            $targetFilePath = $targetDir . $fileName;
            $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

            $allowTypes = ['jpg', 'png', 'jpeg'];
            if (in_array($fileType, $allowTypes)) {
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                if (move_uploaded_file($_FILES['profilepicture']['tmp_name'], $targetFilePath)) {
                    $image = $targetFilePath;
                    echo "<script>alert('Image updated successfully');</script>";
                } else {
                    throw new Exception('Failed to upload the file.');
                }
            } else {
                throw new Exception('Invalid file format. Only JPG, PNG, and JPEG are allowed.');
            }
        }

        $update = "UPDATE ragister SET fullname='$fullname',username='$username',email='$email',address='$address',gender='$gender',
                image='$image' WHERE id=$x";

        if ($conn->query($update) === TRUE) {
            echo "<script>alert('Record has been updated successfully');</script>";
            header("location:user.php");
            exit(); 
        } else {
            throw new Exception('Database update failed: ' . $conn->error);
        }
    } catch (Exception $e) {
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
    }
}

if(isset($_POST['cancel'])) {
    header("location:user.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Profile</title>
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
            <h4 class=""><b>Profile</b></h4>
        </div>
        
        <div class="profile-container">
            <img id="preview" src="<?php echo !empty($image) ? $image : 'https://via.placeholder.com/120'; ?>" class="profile-pic" alt="Profile Picture">
            <p class="add-picture-text">ADD PICTURE</p>
            <input type="file" id="profilepicture" name="profilepicture" accept="image/*" class="form-control upload-btn">
        </div>

        <div class="mb-3">
            <label class="form-label">Full Name*</label>
            <input type="text" name="fullname" class="form-control" value="<?php echo $fullname;?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Username*</label>
            <input type="text" name="username" class="form-control" value="<?php echo $username;?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email ID*</label>
            <input type="email" name="email" class="form-control" value="<?php echo $email;?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender*</label>
            <div>
                <input type="radio" name="gender" value="male" class="form-check-input" <?php if($gender == 'male') echo 'checked'; ?>> Male
                <input type="radio" name="gender" value="female" class="form-check-input" <?php if($gender == 'female') echo 'checked'; ?>> Female
                <input type="radio" name="gender" value="other" class="form-check-input" <?php if($gender == 'other') echo 'checked'; ?>> Other
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Address*</label>
            <input type="text" name="address" class="form-control" value="<?php echo $address;?>" required>
        </div>

        <div class="text-center">
            <input type="submit" name="submit" class="btn btn-custom w-100" value="Save">
        </div>

        <div class="text-center mt-2">
            <input type="submit" name="cancel" value="Cancel" class="btn btn-custom w-100">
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

</body>
</html>
