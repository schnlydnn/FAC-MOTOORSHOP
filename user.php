<?php
session_start();
require_once '../includes/db.php';

// Only allow admin users
if (!isset($_SESSION['user_id']) || ($_SESSION['is_admin'] ?? 0) != 1) {
    header("Location: ../user/login.php");
    exit();
}

$db = new Database();
$conn = $db->getConnection();

// Handle delete user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    // Prevent admin from deleting themselves
    if ($delete_id != $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->execute([$delete_id]);
        header("Location: users.php");
        exit();
    }
}

// Fetch all users
$stmt = $conn->query("SELECT user_id, username, email, first_name, last_name, is_admin, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Users - Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(106,76,156,0.09);
            overflow: hidden;
        }
        .admin-table th, .admin-table td {
            padding: 12px 10px;
            text-align: left;
        }
        .admin-table th {
            background: #a78bd8;
            color: #fff;
        }
        .admin-table tr:nth-child(even) {
            background: #f7f4f9;
        }
        .admin-table tr:hover {
            background: #ede7f6;
        }
        .admin-actions a {
            color: #d32f2f;
            margin-right: 10px;
            text-decoration: none;
            font-weight: bold;
        }
        .admin-actions a:hover {
            text-decoration: underline;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 30px 0 10px 0;
        }
        .admin-header h2 {
            color: #6a4c9c;
        }
        .admin-header a {
            background: #a78bd8;
            color: #fff;
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.2s;
        }
        .admin-header a:hover {
            background: #6a4c9c;
        }
    </style>
</head>
<body>
    <div class="admin-panel" style="max-width:1100px; margin:40px auto;">
        <div class="admin-header">
            <h2><i class="fas fa-users"></i> Manage Users</h2>
            <a href="admin.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
        <table class="admin-table">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Name</th>
                <th>Role</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['user_id']) ?></td>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                <td><?= $user['is_admin'] ? '<span style="color:#6a4c9c;font-weight:bold;">Admin</span>' : 'User' ?></td>
                <td><?= htmlspecialchars($user['created_at']) ?></td>
                <td class="admin-actions">
                    <a href="edit_user.php?id=<?= $user['user_id'] ?>"><i class="fas fa-edit"></i> Edit</a>
                    <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                        <a href="users.php?delete=<?= $user['user_id'] ?>" onclick="return confirm('Delete this user?');"><i class="fas fa-trash"></i> Delete</a>
                    <?php else: ?>
                        <span style="color:#aaa;">(You)</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>