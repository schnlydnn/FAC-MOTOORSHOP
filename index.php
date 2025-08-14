<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';

$database = new Database();
$db = $database->getConnection();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../user/login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - F.A.C MotorShop</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <div class="navbar">
            <div class="logo">Admin Panel</div>
            <div class="menu">
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <section id="admin-dashboard">
        <h1>Welcome to the Admin Panel</h1>
        <p>Manage your site effectively from here.</p>
        <div class="admin-options">
            <h2>Admin Options</h2>
            <ul>
                <li><a href="manage_users.php">Manage Users</a></li>
                <li><a href="manage_products.php">Manage Products</a></li>
                <li><a href="view_orders.php">View Orders</a></li>
                <li><a href="site_settings.php">Site Settings</a></li>
            </ul>
        </div>
    </section>
</body>

</html>