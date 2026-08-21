<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f6fa;
        }

        .dashboard {
            display: grid;
            grid-template-columns: 220px 1fr;
            height: 100vh;
        }

        /* Navbar */
        .navbar {
            background-color: #ffffff;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 10;
        }

        .navbar .title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .navbar .title span {
            font-size: 18px;
            color: #666;
        }

        /* Sidebar */
        .sidebar {
            background-color: #ffffff;
            padding: 20px;
            border-right: 1px solid #ddd;
            position: fixed;
            width: 220px;
            height: calc(100% - 60px);
            top: 60px;
            left: 0;
            overflow-y: auto;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .menu li {
            list-style: none;
            padding: 8px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .menu li a {
            text-decoration: none;
            color: #666;
            display: block;
            padding: 8px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .menu li a:hover,
        .menu li a.active {
            background-color: #f0f0f0;
            color: #000;
        }

        /* Dropdown Styling */
        .dropdown {
            display: none;
            flex-direction: column;
            padding-left: 15px;
            gap: 4px;
        }

        .menu li:hover .dropdown {
            display: flex;
        }

        .dropdown a {
            padding: 6px;
            color: #666;
            border-radius: 4px;
            transition: 0.3s;
            font-size: 14px;
        }

        .dropdown a:hover {
            background-color: #f0f0f0;
            color: #000;
        }

        /* Main Content */
        .main-content {
            margin-left: 220px;
            margin-top: 60px;
            padding: 20px;
            background-color: #f5f6fa;
            height: calc(100vh - 60px);
            overflow-y: auto;
            border-left: 1px solid #ddd;
        }

        iframe {
            width: 100%;
            height: calc(100vh - 60px);
            border: none;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="title">
        Webshop <span>/</span> Admin
    </div>
</div>

<div class="dashboard">
    <!-- Sidebar -->
    <div class="sidebar">
        <ul class="menu">
            <li><a class="nav-link" href="dashboard.php" target="content-frame">Dashboard</a></li>
            <li><a class="nav-link" href="home.php" target="content-frame">Home</a></li>
            <li><a class="nav-link" href="show_user.php" target="content-frame">Manage User</a></li>
            <li>
                <a class="nav-link" href="#">Manage Products</a>
                <ul class="dropdown">
                    <li><a class="nav-link" href="view_products.php" target="content-frame">View Products</a></li>
                    <li><a class="nav-link" href="add_products.php" target="content-frame">Add Products</a></li>
                </ul>
            </li>
            <li><a class="nav-link" href="view_order.php" target="content-frame">Orders</a></li>
            <li><a class="nav-link" href="user_messages.php" target="content-frame">User Messages</a></li>
            <li><a class="nav-link" href="account.php" target="content-frame">Account</a></li>
            <li><a class="nav-link" href="admin_change_password.php" target="content-frame">Change Password</a></li>
            <li><a class="nav-link" href="logout.php" target="content-frame">Log Out</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <iframe id="content-frame" name="content-frame" src="dashboard.php"></iframe>
    </div>
</div>

<script>
    // Add active class to clicked links
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function(event) {
            document.querySelectorAll('.nav-link').forEach(item => item.classList.remove('active'));
            this.classList.add('active');

            // Fix iframe loading issue by preventing default and setting src manually
            event.preventDefault();
            document.getElementById('content-frame').src = this.getAttribute('href');
        });
    });
</script>

</body>
</html>
