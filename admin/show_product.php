<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Product</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
        .table th {
            background-color: white;
            color: black;
            border-color: black;
            text-align: center;
        }
        .table td {
            vertical-align: middle;
            text-align: center;
            border-color: black;
        }
        .table tr{
            border-color: black;
        }
        .table img {
            border-radius: 8px;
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
        .btn-custom:hover {
            color: brown;
            font-weight: bold;
            padding: 6px 15px;
            border-radius: 5px;
        }
        .btn-insert {
            background-color: transparent;
            color: black;
            padding: 5px 10px;
            text-decoration: none;
            border: 2px solid #888;
            border-radius: 10px;
        }
        
        .btn-back {
            margin-bottom: 20px;
            background-color: transparent;
            color: black;
            border: 2px solid #888;
        }
        .action-btns {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .delete-btn, .update-btn {
            padding: 6px 12px;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
        }
        .delete-btn {
            background-color: #fde8d3;
            color: black;
        }
        .update-btn {
            background-color: #fde8d3;
            color: black;
        }
    </style>
</head>
<body>
    
<nav class="navbar d-flex justify-content-between">
    <a href="#" class="navbar-brand">Product List</a>
    <a href="header.php" class="back-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);">
            <path d="m21.743 12.331-9-10c-.379-.422-1.107-.422-1.486 0l-9 10a.998.998 0 0 0-.17 1.076c.16.361.518.593.913.593h2v7a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-4h4v4a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-7h2a.998.998 0 0 0 .743-1.669z"></path>
        </svg>
        Back To Home
    </a>
</nav>
<div class="container">
    <?php 
            include("conn.php");
            $select = "SELECT * FROM store";
            $result = $conn->query($select);

            echo "<div class='table-responsive'>";
            echo "<table class='table table-striped table-bordered'>";
            echo "<thead>
                    <tr>
                        <th colspan='7' class='text-left'>
                            <a href='insert_product.php' class='btn-insert btn-custom'>Insert New Product</a>
                        </th>
                    </tr>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                </thead>";
            echo "<tbody>";

            foreach ($result as $r) {
                echo "<tr>
                        <td><img height='50px' width='50px' src='{$r['image']}'/></td>
                        <td>{$r['name']}</td>
                        <td>{$r['qty']}</td>
                        <td>&#8377;{$r['price']}</td>
                        <td>{$r['status']}</td>
                        <td>{$r['description']}</td>
                        <td>
                            <div class='action-btns'>
                                <a href='delete_product.php?pid={$r['pid']}' 
                                   class='delete-btn btn-custom' 
                                   onclick='return confirmDelete({$r['pid']})'>
                                   Delete
                                </a>
                                <a href='update_product.php?pid={$r['pid']}' class='update-btn btn-custom'>Update</a>
                            </div>
                        </td>
                    </tr>";
            }

            echo "</tbody></table></div>";
        ?>
    </div>

    <script>
        function confirmDelete(productId) {
            return confirm("Are you sure you want to delete this product?");
        }
    </script>

</body>
</html>
