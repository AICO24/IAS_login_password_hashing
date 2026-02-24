<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.html");
    exit();
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Cybersecurity Login System</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

    <div class="dashboard-container">
        
        <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
        <p class="subtitle">You have successfully logged in</p>

        <a href="../backend/logout.php" class="btn-login" style="display: block; text-align: center; text-decoration: none; margin-top: 30px;">
            Logout
        </a>

    </div>

</body>
</html>
