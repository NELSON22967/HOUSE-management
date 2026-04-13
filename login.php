<?php
session_start();
require_once 'config.php';

// Ensures the `users` table exists. 
// This is a safety setup for our login/register flows.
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

// Handle the POST request from index.html
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Basic validation
    if (empty($email) || empty($password)) {
        // Redirect back with an error flag
        header("Location: index.html?error=emptyfields");
        exit();
    }

    try {
        // Retrieve the user from the database
        $stmt = $pdo->prepare("SELECT id, first_name, last_name, password FROM users WHERE email = :email LIMIT 1");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        
        $user = $stmt->fetch();

        // Verify the password mathematically (assuming password_hash was used on registration)
        if ($user && password_verify($password, $user['password'])) {
            // Password is correct! Set up the session.
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            
            // Redirect to a dashboard or homepage placeholder
            header("Location: dashboard.php");
            exit();
        } else {
            // Invalid credentials, send them back
            header("Location: index.html?error=invalidcredentials");
            exit();
        }
    } catch(PDOException $e) {
        die("An error occurred during login: " . $e->getMessage());
    }
} else {
    // If accessed directly without a form submission, redirect to the login form
    header("Location: index.html");
    exit();
}
?>
