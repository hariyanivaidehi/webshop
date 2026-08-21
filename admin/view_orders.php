<?php
include "../connection.php";

// Get all unique user IDs from the orders table
$query = "SELECT DISTINCT user_id, id, status FROM orders";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error fetching orders: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders</title>
    <link rel="stylesheet" href="../bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f9;
            color: #333;
            margin: 20px;
            padding: 20px;
        }
        h2 {
            color: #2c3e50;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        h3 {
            color: #000;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }
        th {
            background-color: #000;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        tr:hover {
            background-color: #f1f1f1;
            transition: background-color 0.3s;
        }
        td {
            color: #2c3e50;
        }
        .no-products {
            color: #e74c3c;
            font-style: italic;
            margin-top: 10px;
        }
        hr {
            border: 0;
            height: 1px;
            background-color: #bdc3c7;
            margin: 30px 0;
        }
        /* Button Styling */
        .btn-custom {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            transition: 0.3s ease-in-out;
        }
        .btn-success {
            background-color: #2ecc71;
            color: white;
        }
        .btn-success:hover {
            background-color: #27ae60;
        }
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        .btn-danger:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

<h2>Order List</h2>

<?php
while ($order = mysqli_fetch_assoc($result)) {
    $user_id = intval($order['user_id']);
    
    echo "<h3>Order by User ID: $user_id</h3>";
    
    // Get products from the cart for each user
    $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $products = $stmt->get_result();

    if ($products->num_rows > 0) {
        echo "<table>";
        echo "<tr>
            <th>Image</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Price</th>
        </tr>";

        while ($product = $products->fetch_assoc()) {
            echo "<tr>
                <td><img src='" . htmlspecialchars($product['image']) . "' height='150'/></td>
                <td>" . htmlspecialchars($product['name']) . "</td>
                <td>" . htmlspecialchars($product['quantity']) . "</td>
                <td>" . htmlspecialchars($product['price']) . "</td>
            </tr>";
        }

        echo "</table>";
        $id = $order["id"];
        if ($order["status"] == "pending") {
            echo "
                <a href='accept_order.php?order_id=$id' class='btn-custom btn-success'>Accept</a>
                <a href='reject_order.php?order_id=$id' 
                    class='btn-custom btn-danger'
                    onclick=\"return confirm('Are you sure you want to reject this order?');\">
                    Reject
                </a>
            ";
        } else {
            echo "<strong>Status:</strong> " . $order["status"];
        }
    } else {
        echo "<p class='no-products'>No products found for this order.</p>";
    }

    $stmt->close();
    echo "<hr>";
}

mysqli_close($conn);
?>

</body>
</html>
