<?php 
include("conn.php"); 

$pid = $_REQUEST['pid']; 
$select = "SELECT * FROM store WHERE pid=$pid"; 
$result = $conn->query($select); 

foreach($result as $row) { 
    $pid = $row['pid']; 
    $name = $row['name']; 
    $description = $row['description']; 
    $qty = $row['qty']; 
    $price = $row['price']; 
    $status = $row['status']; 
    $image = $row['image']; 
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            margin-top: 40px;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 600px;
        }
        h1 {
            color: #333;
            font-size: 24px;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            text-align: center;
        }
        label {
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #ccc;
            padding: 10px;
            font-size: 16px;
            transition: border-color 0.2s;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: none;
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
        .navbar-brand:hover{
            color: #000;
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
        .btn {
            background-color: #6c757d;
            border-color: #6c757d;
            padding: 10px;
            border-radius: 8px;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
            transition: background-color 0.2s;
        }
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            padding: 10px;
            border-radius: 8px;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
            transition: background-color 0.2s;
        }
        .btn-secondary:hover {
            background-color: #545b62;
            border-color: #4e555b;
        }
        .image-preview {
            width: 20%; /* Full width */
            height: auto; /* Maintain aspect ratio */
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
        }

    </style>
</head>
<body>


<nav class="navbar d-flex justify-content-between">
    <a href="#" class="navbar-brand">Update Product</a>
    <a href="header.php" class="back-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);">
            <path d="m21.743 12.331-9-10c-.379-.422-1.107-.422-1.486 0l-9 10a.998.998 0 0 0-.17 1.076c.16.361.518.593.913.593h2v7a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-4h4v4a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-7h2a.998.998 0 0 0 .743-1.669z"></path>
        </svg>
        Back To Home
    </a>
</nav>
<div class="container">
    <h1>Update Product</h1>
    
    <form method="POST" enctype="multipart/form-data">
        <!-- Product Name -->
        <div class="mb-3">
            <label for="name">Product Name:</label>
            <input type="text" required name="name" class="form-control" placeholder="Enter product name" value="<?php echo $name; ?>">
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label for="description">Description:</label>
            <textarea name="description" required class="form-control" rows="3" placeholder="Enter product description"><?php echo $description; ?></textarea>
        </div>

        <!-- Quantity -->
        <div class="mb-3">
            <label for="qty">Quantity:</label>
            <input type="text" required name="qty" class="form-control" placeholder="Enter product quantity" value="<?php echo $qty; ?>">
        </div>

        <!-- Price -->
        <div class="mb-3">
            <label for="price">Price:</label>
            <input type="text" required name="price" class="form-control" placeholder="Enter product price" onkeypress="return event.charCode >= 48 && event.charCode <= 57" value="<?php echo $price; ?>">
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label for="status">Status:</label>
            <select name="status" class="form-control">
                <option value="Available" <?php echo ($status == 'Available') ? 'selected' : ''; ?>>Available</option>
                <option value="Not-Available" <?php echo ($status == 'Not-Available') ? 'selected' : ''; ?>>Not-Available</option>
            </select>
        </div>

        <!-- Product Image -->
        <div class="mb-3">
            <label for="image">Product Image:</label>
            <?php if($image): ?>
                <img src="<?php echo $image; ?>" alt="Product Image" class="image-preview">
            <?php endif; ?>
            <input type="file" name="image" class="form-control">
        </div>

        <!-- Submit Button -->
        <button type="submit" name="update" class="btn">Update</button>
    </form>
</div>

</body>
</html>

<?php 
if(isset($_POST['update'])) {
    $name = $_POST['name']; 
    $description = $_POST['description']; 
    $qty = $_POST['qty']; 
    $price = $_POST['price']; 
    $status = $_POST['status']; 
    
    if(!empty($_FILES['image']['name'])) {
        $image = "img/".$_FILES['image']['name']; 
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    } else {
        $image = $row['image'];
    }

    $update = "UPDATE store SET 
        name='$name', 
        description='$description', 
        qty='$qty', 
        price='$price', 
        status='$status', 
        image='$image' 
        WHERE pid=$pid";

    $result = $conn->query($update);

    if($result) {
        echo "<script>window.location.href='show_product.php';</script>";
    } else {
        echo $conn->error;
    }
}
?>
