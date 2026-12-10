<?php
session_start();
if (!isset($_SESSION['admin_name'])) {
    header("Location: login.php");
    exit();
}

include "db_connecting.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="CSS/admin_dashboard.css">
    <title>Admin Dashboard</title>
    
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
    </header>
    <nav>
        <ul>
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">Postimet</a></li>
            <li><a href="#">Users</a></li>
            <li><a href="#">Settings</a></li>
        </ul>
    </nav>
    <div class="container">
        <div class="sidebar">
            <h3>Sidebar</h3>
            <ul>
                <li><a href="#">Analize</a></li>
                <li><a href="#">Mesazhe</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h2>Welcome to the Admin Dashboard</h2>
            <p>This is where you can manage our website!</p>
            <a href="logout.php">Logout</a> 
        </div>
    </div>
    <footer>
    </footer>
</body>
</html>
