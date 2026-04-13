<?php
// Database configuration
$host = 'localhost';
$username = 'root'; // Default for local environments like XAMPP/WAMP
$password = ''; // Default is empty for local environments
$dbname = 'houserentals';

try {
    // 1. Connect to MySQL server first (without specifying a database)
    $pdoConfig = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdoConfig->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 2. Create the database if it doesn't already exist
    $pdoConfig->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    
    // 3. Establish the actual connection to our specific 'houserentals' database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set PDO error mode to exception for proper development error handling
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode to associative array for cleaner resulting datasets
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // 4. Create the properties table if it doesn't exist
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS properties (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            price DECIMAL(10, 2) NOT NULL,
            location VARCHAR(255) NOT NULL,
            image_path VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Uncomment this for testing: 
    // echo "Database 'houserentals' created and connected successfully!";
    
} catch(PDOException $e) {
    // Gracefully handle connection errors
    die("Database setup or connection failed: " . $e->getMessage());
}
?>
