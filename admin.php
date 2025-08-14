<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Only allow admin users
if (!isset($_SESSION['user_id']) || ($_SESSION['is_admin'] ?? 0) != 1) {
    header("Location: ../user/login.php");
    exit();
}

// Example: Get user count
$db = new Database();
$conn = $db->getConnection();
$stmt = $conn->query("SELECT COUNT(*) as total FROM users");
$userCount = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Panel - FAC Motorshop</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .admin-panel {
            max-width: 900px;
            margin: 50px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(106,76,156,0.13);
            padding: 40px 36px 32px 36px;
        }
        .admin-panel h2 {
            color: #6a4c9c;
            margin-bottom: 24px;
            font-size: 2.2rem;
            text-align: center;
        }
        .admin-summary {
            display: flex;
            gap: 40px;
            justify-content: center;
            margin: 30px 0 40px 0;
            flex-wrap: wrap;
        }
        .admin-card {
            background: linear-gradient(120deg, #f7f4f9 60%, #a78bd8 100%);
            border-radius: 14px;
            padding: 28px 36px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(106,76,156,0.07);
            min-width: 180px;
            flex: 1 1 180px;
            margin: 8px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .admin-card:hover {
            transform: translateY(-6px) scale(1.04);
            box-shadow: 0 8px 24px rgba(106,76,156,0.13);
        }
        .admin-card i {
            font-size: 2.5rem;
            color: #6a4c9c;
            margin-bottom: 10px;
        }
        .admin-card h3 {
            margin: 12px 0 0 0;
            color: #6a4c9c;
            font-size: 1.2rem;
        }
        .admin-card .count {
            font-size: 2.2rem;
            font-weight: bold;
            color: #4a3570;
        }
        .admin-links {
            text-align: center;
            margin-top: 30px;
        }
        .admin-links a {
            display: inline-block;
            margin: 0 14px;
            color: #6a4c9c;
            font-weight: bold;
            text-decoration: none;
            font-size: 1.1rem;
            transition: color 0.2s;
        }
        .admin-links a:hover {
            color: #a78bd8;
            text-decoration: underline;
        }
        @media (max-width: 700px) {
            .admin-summary { flex-direction: column; gap: 18px; }
            .admin-card { min-width: unset; }
        }
    </style>
</head>
<body>
    <div class="admin-panel">
        <h2><i class="fas fa-user-shield"></i> Admin Dashboard</h2>
        <div class="admin-summary">
            <div class="admin-card">
                <i class="fas fa-users"></i>
                <div class="count"><?= $userCount ?></div>
                <h3>Registered Users</h3>
            </div>
            <!-- Example: Add more cards for orders, products, etc. -->
            <div class="admin-card">
                <i class="fas fa-box"></i>
                <div class="count">--</div>
                <h3>Products</h3>
            </div>
            <div class="admin-card">
                <i class="fas fa-shopping-cart"></i>
                <div class="count">--</div>
                <h3>Orders</h3>
            </div>
        </div>
        <div class="admin-links">
            <a href="../index.php"><i class="fas fa-home"></i> Home</a>
            <a href="../user/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</body>
</html>