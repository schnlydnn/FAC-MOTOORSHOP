<?php
session_start();
include_once '../includes/db.php';
include_once '../includes/auth.php';

$database = new Database();
$db = $database->getConnection();
$user = new Auth($db);

if (!$user->isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$userData = $user->getUserData($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - F.A.C MotorShop</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <div class="navbar">
            <div class="logo">F.A.C MotorShop</div>
            <div class="menu">
                <ul>
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <section id="profile">
        <h1>Your Profile</h1>
        <form method="POST" action="update_profile.php">
            <input type="text" name="name" placeholder="Name" value="<?php echo htmlspecialchars($userData['name']); ?>" required>
            <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($userData['email']); ?>" required>
            <button type="submit">Update Profile</button>
        </form>
    </section>
</body>

</html>