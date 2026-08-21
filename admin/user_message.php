<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Messages</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        .table th {
            background-color: #000;
            color: white;
            text-align: center;
        }
        .table td {
            vertical-align: middle;
            text-align: center;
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
        .delete-btn {
            background-color: transparent;
            color: black;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid #888;
        }
    </style>
</head>
<body>
<nav class="navbar d-flex justify-content-between">
    <a href="#" class="navbar-brand">User Meassages</a>
    <a href="header.php" class="back-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);">
            <path d="m21.743 12.331-9-10c-.379-.422-1.107-.422-1.486 0l-9 10a.998.998 0 0 0-.17 1.076c.16.361.518.593.913.593h2v7a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-4h4v4a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-7h2a.998.998 0 0 0 .743-1.669z"></path>
        </svg>
        Back To Home
    </a>
</nav>

    <div class="container text-center">
        <?php 
            include("conn.php");
            $select = "SELECT * FROM usermessage";
            $result = $conn->query($select);

            echo "<div class='table-responsive'>";
            echo "<table class='table table-striped table-bordered w-75 mx-auto'>";
            echo "<thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Action</th>
                    </tr>
                </thead>";
            echo "<tbody>";

            foreach ($result as $r) {
                echo "<tr>
                        <td>{$r['name']}</td>
                        <td>{$r['email']}</td>
                        <td>{$r['phone']}</td>
                        <td>{$r['message']}</td>
                        <td>
                            <a href='delete_message.php?id={$r['id']}' class='delete-btn'>Delete</a>
                        </td>
                    </tr>";
            }

            echo "</tbody></table></div>";
        ?>
    </div>

</body>
</html>
