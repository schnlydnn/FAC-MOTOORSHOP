<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $auth = new Auth();
    $user = $auth->login($username, $password);
    if ($user) {
        $_SESSION['user_id'] = $user['user_id']; // use user_id, not id
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_admin'] = $user['is_admin']; // use is_admin for admin check
        header("Location: ../index.php");
        exit();
    } else {
        $message = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - FAC Motorshop</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .auth-card {
            background: #fff;
            max-width: 400px;
            margin: 60px auto 0 auto;
            padding: 36px 32px 28px 32px;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(106,76,156,0.13);
            text-align: center;
        }
        .auth-card h2 {
            color: #6a4c9c;
            margin-bottom: 18px;
            font-size: 2rem;
        }
        .auth-card form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .auth-card input {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #a78bd8;
            font-size: 1rem;
        }
        .auth-card button {
            background: #a78bd8;
            color: #fff;
            border: none;
            padding: 12px 0;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        .auth-card button:hover {
            background: #6a4c9c;
        }
        .auth-card .switch-link {
            margin-top: 18px;
            font-size: 0.98rem;
        }
        .auth-card .switch-link a {
            color: #6a4c9c;
            text-decoration: none;
            font-weight: bold;
        }
        .auth-card .switch-link a:hover {
            text-decoration: underline;
        }
        .auth-card .fa-motorcycle {
            font-size: 2.5rem;
            color: #a78bd8;
            margin-bottom: 10px;
        }
        .auth-card .error {
            color: #d32f2f;
            margin-bottom: 10px;
        }
        .auth-card .success {
            color: #388e3c;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <i class="fas fa-motorcycle"></i>
        <h2><i class="fas fa-sign-in-alt"></i> Login</h2>
        <?php if (isset($_GET['registered'])): ?>
            <div class="success">Registration successful! Please login.</div>
        <?php endif; ?>
        <?php if ($message): ?>
            <div class="error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="&#xf007;  Username" required style="font-family: 'Montserrat', Arial, sans-serif, FontAwesome;">
            <input type="password" name="password" placeholder="&#xf023;  Password" required style="font-family: 'Montserrat', Arial, sans-serif, FontAwesome;">
            <button type="submit"><i class="fas fa-sign-in-alt"></i> Login</button>
        </form>
        <div class="switch-link">
            Don't have an account? <a href="register.php">Register</a>
        </div>
    </div>
</body>
</html>