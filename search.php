<?php
session_start();
include("Connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query'])) {
    $search = mysqli_real_escape_string($conn, $_POST['query']);

    try {
        if (empty($search)) {
            throw new Exception("Please enter a product name.");
        }

        $query = "SELECT * FROM store WHERE name LIKE '%$search%' OR description LIKE '%$search%'";
        $result = mysqli_query($conn, $query);

        if (!$result) {
            throw new Exception("Error executing search query: " . mysqli_error($conn));
        }

        $count = mysqli_num_rows($result);

        if ($count <= 0) {
            throw new Exception("No product found with the name '<strong>$search</strong>'.");
        }

        echo "<div class='table-container'>";
        echo "<table>";
        echo "<thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Status</th>
                </tr>
              </thead>";
        echo "<tbody>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['pid']}</td>
                    <td><img src='{$row['image']}' alt='{$row['name']}'></td>
                    <td>{$row['name']}</td>
                    <td>{$row['description']}</td>
                    <td>{$row['qty']}</td>
                    <td>₹{$row['price']}</td>
                    <td>{$row['status']}</td>
                  </tr>";
        }

        echo "</tbody>";
        echo "</table>";
        echo "</div>";
    } catch (Exception $e) {
        echo "<p class='error-message'><strong>Error:</strong> " . $e->getMessage() . "</p>";
    }

    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Product Search</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #444;
            border-bottom: 2px solid #ddd;
            padding-bottom: 5px;
        }

        /* Search Form */
        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-input {
            width: 300px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .search-input:focus {
            border-color: #007bff;
        }

        .search-btn {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .search-btn:hover {
            background-color: #0056b3;
        }

        /* Category Links */
        .categories {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .categories a {
            padding: 8px 16px;
            background-color: #eee;
            color: #333;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .categories a:hover {
            background-color: #ddd;
        }

        /* Table Styling */
        .table-container {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background-color: #fff;
            padding: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
            font-size: 14px;
        }

        th {
            background-color: #transparent;
            color: #000;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        img {
            height: 50px;
            width: 50px;
            border-radius: 5px;
            object-fit: cover;
            border: 1px solid #ccc;
        }

        /* Error Message */
        .error-message {
            color: #d9534f;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<h2>Product Search</h2>
<form class="search-form" onsubmit="return false;">
    <input type="text" id="search-form" class="search-input" placeholder="Type and press enter">
    <input type="submit" value="Search" class="search-btn" onclick="searchProduct()">
</form>

<h4>Browse Categories</h4>
<div class="categories">
    <a href="#" onclick="setSearch('Jackets')">Jackets</a>
    <a href="#" onclick="setSearch('T-shirts')">T-shirts</a>
    <a href="#" onclick="setSearch('Handbags')">Handbags</a>
    <a href="#" onclick="setSearch('Accessories')">Accessories</a>
    <a href="#" onclick="setSearch('Cosmetics')">Cosmetics</a>
    <a href="#" onclick="setSearch('Dresses')">Dresses</a>
    <a href="#" onclick="setSearch('Jumpsuits')">Jumpsuits</a>
</div>

<!-- Search Results -->
<div id="search-results"></div>

<script>
    function searchProduct() {
        const query = document.getElementById('search-form').value;

        if (query.trim() === "") {
            document.getElementById('search-results').innerHTML = "<p class='error-message'>Please enter a product name.</p>";
            return;
        }

        const xhr = new XMLHttpRequest();
        xhr.open('POST', window.location.href, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onload = function () {
            if (this.status === 200) {
                document.getElementById('search-results').innerHTML = this.responseText;
            }
        };

        xhr.send(`query=${encodeURIComponent(query)}`);
    }

    document.getElementById('search-form').addEventListener('keydown', function(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            searchProduct();
        }
    });

    function setSearch(term) {
        document.getElementById('search-form').value = term;
        searchProduct();
    }

    const searchTerms = ["Jackets", "T-shirts", "Handbags", "Accessories", "Cosmetics", "Dresses", "Jumpsuits"];
    let index = 0;

    function startRotation() {
        setInterval(() => {
            document.getElementById('search-form').placeholder = `Search for ${searchTerms[index]}`;
            index = (index + 1) % searchTerms.length;
        }, 1000);
    }

    window.onload = startRotation;
</script>

</body>
</html>
