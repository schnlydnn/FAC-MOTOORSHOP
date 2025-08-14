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

$user_id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE users SET first_name=?, last_name=?, email=?, is_admin=? WHERE user_id=?");
    if ($stmt->execute([$first_name, $last_name, $email, $is_admin, $user_id])) {
        $message = "User updated successfully!";
        // Refresh user data
        $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $message = "Update failed.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit User - Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .edit-user-form {
            background: #fff;
            max-width: 400px;
            margin: 50px auto;
            padding: 32px 28px;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(106,76,156,0.13);
        }
        .edit-user-form h2 {
            color: #6a4c9c;
            margin-bottom: 18px;
            font-size: 1.5rem;
            text-align: center;
        }
        .edit-user-form form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .edit-user-form input[type="text"],
        .edit-user-form input[type="email"] {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #a78bd8;
            font-size: 1rem;
        }
        .edit-user-form label {
            font-weight: bold;
            color: #6a4c9c;
            margin-bottom: 2px;
        }
        .edit-user-form button {
            background: #a78bd8;
            color: #fff;
            border: none;
            padding: 10px 0;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        .edit-user-form button:hover {
            background: #6a4c9c;
        }
        .edit-user-form .success {
            color: #388e3c;
            margin-bottom: 10px;
            text-align: center;
        }
        .edit-user-form .error {
            color: #d32f2f;
            margin-bottom: 10px;
            text-align: center;
        }
        .edit-user-form .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #6a4c9c;
            text-decoration: none;
            font-weight: bold;
        }
        .edit-user-form .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="edit-user-form">
        <h2><i class="fas fa-user-edit"></i> Edit User</h2>
        <?php if ($message): ?>
            <div class="success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>First Name</label>
            <input type="text" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>">
            <label>Last Name</label>
            <input type="text" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>">
            <label><input type="checkbox" name="is_admin" <?= $user['is_admin'] ? 'checked' : '' ?>> Admin</label>
            <button type="submit"><i class="fas fa-save"></i> Save Changes</button>
        </form>
        <a href="users.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Users</a>
    </div>
</body>
</html>