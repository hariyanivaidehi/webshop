<?php
    include('conn.php');
    // session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="bootstrap.min.css" />
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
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
        .btn
        {
            border: 2px solid #888;
            padding: 10px 20px;
            font-size: 11px;
            color: #7b5651;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3S ease-in-out;
            background-color:#b79d9b;

        }
        .btn-custom {
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: scale(1.05);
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

<div class="container mt-5">
    <div class="card w-50 mx-auto p-4">
        <h2 class="text-center text-black border-bottom pb-2">Add Product Record</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" required name="name" class="form-control" placeholder="Enter Product Name">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" required class="form-control" rows="3" placeholder="Enter product description"></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="text" required name="qty" class="form-control" placeholder="Enter Product Quantity" onkeypress='return ((event.charCode>=65 && event.charCode<=90)||(event.charCode>=97 && event.charCode<=122)||(event.charCode>=48 && event.charCode<=57))'>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="text" required name="price" class="form-control" placeholder="Enter Product Price" onkeypress='return event.charCode>=48 && event.charCode<=57'>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="Available">Available</option>  
                    <option value="Not-Available">UnAvailable</option>  
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Product Image</label>
                <input type="file" name="image" class="form-control">
            </div>
            
            <div class="text-center">
                <button type="submit" name="btn" class="btn btn-custom">Add</button>
                <a href="show_product.php" class="btn btn-custom">Show</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>

<?php
    if(isset($_POST['btn']))
    {
        $name = $_POST['name'];
        $description = $_POST['description'];    
        $qty = $_POST['qty'];                                                                                      
        $price = $_POST['price'];
        $status = $_POST['status'];
        $image = "img/" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
        
        $insert = "INSERT INTO store(name, description, qty, price, status, image) VALUES('$name','$description','$qty','$price','$status','$image')";
        $result=$conn->query($insert);
        
        if($result) 
        {
            header("location:dummy.php");
        } 
        else 
        {
            echo "<div class='alert alert-danger text-center'>Error: ".$conn->error . "</div>";
        }
    }
?>
