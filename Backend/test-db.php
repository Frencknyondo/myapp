<?php
require_once 'vendor/autoload.php';

// Create a simple test to check database connection
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=markert", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if users table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    $tableExists = $stmt->fetch();
    
    if ($tableExists) {
        echo "Database connection successful and users table exists!\n";
        
        // Check if we can insert a test user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
        $result = $stmt->execute(['Test User', 'test@example.com', password_hash('test123', PASSWORD_DEFAULT)]);
        
        if ($result) {
            echo "Test user inserted successfully!\n";
            echo "Registration should work now.\n";
        } else {
            echo "Failed to insert test user.\n";
        }
    } else {
        echo "Users table does not exist. Need to run migrations.\n";
    }
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
}