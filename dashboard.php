<?php
session_start();
include_once '../includes/db.php';
include_once '../includes/auth.php';

$database = new Database();
$db = $database->getConnection();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: index.php");
    exit();
}

// Fetch statistics or any necessary data for the dashboard
// Example: Fetch total users, total products, etc.
// $totalUsers = ...;
// $totalProducts = ...;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - F.A.C MotorShop</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <div class="navbar">
            <div class="logo">Admin Dashboard</div>
            <div class="menu">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <section id="dashboard">
        <h1>Welcome to the Admin Dashboard</h1>
        <p>Manage your site efficiently.</p>
        <div class="stats">
            <div class="stat-item">
                <h2>Total Users</h2>
                <p><?php // echo $totalUsers; ?></p>
            </div>
            <div class="stat-item">
                <h2>Total Products</h2>
                <p><?php // echo $totalProducts; ?></p>
            </div>
            <!-- Add more statistics as needed -->
        </div>
        <div class="admin-actions">
            <h2>Actions</h2>
            <ul>
                <li><a href="manage_users.php">Manage Users</a></li>
                <li><a href="manage_products.php">Manage Products</a></li>
                <li><a href="view_orders.php">View Orders</a></li>
                <!-- Add more actions as needed -->
            </ul>
        </div>
    </section>
</body>

</html>