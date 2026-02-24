<?Php
    session_start();
    require 'db.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ../frontend/register.html');
        exit();
    }

    $username = trim(htmlspecialchars($_POST['username'] ?? ''));
    $email = trim(htmlspecialchars($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $errors = [];

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
       $errors[] = "All fields are required.";  
    }

    if (strlen($username) < 3 || strlen($username) > 50) {
        $errors[] = "Username must be between 3 and 50 characters.";
    } 

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please Enter a valid email address.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if(!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: ../frontend/register.html');
        exit();
    }

    // Check if username or email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
    $stmt->execute([':username' => $username, ':email' => $email]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['errors'] = ["Username or email already exists."];
        header('Location: ../frontend/register.html');
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
    $stmt->execute([
        ':username' => $username, ':email' => $email, ':password' => $hashed_password
        ]);   
    
        if ($stmt->rowCount() === 0) {
            $_SESSION['errors'] = ["Registration failed. Please try again."];
            header('Location: ../frontend/register.html');
            exit();
        }

    $_SESSION['success'] = "Registration successful! You can now login.";
    header('Location: ../frontend/login.html');
    exit();    
?>