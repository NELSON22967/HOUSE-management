<?php
session_start();
require_once 'config.php';

// Ensures the `users` table exists. 
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `first_name` VARCHAR(50) NOT NULL,
        `last_name` VARCHAR(50) NOT NULL,
        `email` VARCHAR(100) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch(PDOException $e) {
    die("Database table setup error: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    $terms = $_POST['terms'] ?? '';

    // Step 1: Validate inputs
    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        header("Location: register.html?error=emptyfields");
        exit();
    }

    if ($password !== $confirmPassword) {
        header("Location: register.html?error=passwordmismatch");
        exit();
    }
    
    if (empty($terms)) {
        header("Location: register.html?error=noterms");
        exit();
    }

    try {
        // Step 2: Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        
        if ($stmt->fetch()) {
            // User exists
            header("Location: register.html?error=emailexists");
            exit();
        }
        
        // Step 3: Hash password securely
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Step 4: Insert new user
        $insertStmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (:first_name, :last_name, :email, :password)");
        $insertStmt->execute([
            ':first_name' => $firstName,
            ':last_name' => $lastName,
            ':email' => $email,
            ':password' => $hashedPassword
        ]);
        
        // Redirect to login page on success
        header("Location: index.html?success=accountcreated");
        exit();
        
    } catch(PDOException $e) {
        die("Registration error: " . $e->getMessage());
    }
} else {
    // Prevent direct access
    header("Location: register.html");
    exit();
}
?>
