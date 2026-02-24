<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../frontend/login.html");
    exit();
}

$username = trim(htmlspecialchars($_POST['username'] ?? ''));
$password = $_POST['password'] ?? '';  

$errors = [];

if (empty($username) || empty($password)) {
    $errors[] = "All fields are required.";
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: ../frontend/login.html");
    exit();
}

$stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = :username");
$stmt->execute([':username' => $username]);
$user = $stmt->fetch();  


if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['logged_in'] = true;

    header("Location: ../frontend/dashboard.php");
    exit();

} else {
    $_SESSION['errors'] = ["Invalid username or password."];
    header("Location: ../frontend/login.html");
    exit();
}
?>
