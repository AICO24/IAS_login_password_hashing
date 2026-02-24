<?php  
    // Database configuration
    $host = "localhost";
    $dbname = "ias_login_system";
    $username = "root";
    $password = ""; 
    
    try {
        $pdo = new PDO("mysql:host=$host;port=3307;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
?>