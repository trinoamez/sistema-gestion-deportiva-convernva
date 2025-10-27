<?php
/**
 * Database Configuration File
 * 
 * This file contains the database connection settings and handles
 * connection errors gracefully.
 */

// Database configuration
$host = 'localhost';
$dbname = 'serviclubesled1';
$username = 'servi_user';
$password = 'your_password_here'; // Replace with actual password

// PDO options for better error handling and security
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
];

try {
    // Create PDO connection
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        $options
    );
    
    // Connection successful
    // echo "Database connection successful!";
    
} catch (PDOException $e) {
    // Handle different types of database errors
    $errorCode = $e->getCode();
    $errorMessage = $e->getMessage();
    
    // Log the error (in production, log to file instead of displaying)
    error_log("Database Connection Error: " . $errorMessage);
    
    // Provide user-friendly error messages based on error code
    switch ($errorCode) {
        case 1044: // Access denied to database
            $userMessage = "Database access denied. Please check user permissions.";
            break;
        case 1045: // Access denied for user (wrong password)
            $userMessage = "Database login failed. Please check username and password.";
            break;
        case 1049: // Unknown database
            $userMessage = "Database does not exist. Please check database name.";
            break;
        case 2002: // Can't connect to server
            $userMessage = "Cannot connect to database server. Please check if MySQL is running.";
            break;
        default:
            $userMessage = "Database connection failed. Please contact administrator.";
    }
    
    // In development, show detailed error. In production, show generic message.
    if (defined('DEVELOPMENT') && DEVELOPMENT === true) {
        die("Database Error: " . $errorMessage);
    } else {
        die("Database Error: " . $userMessage);
    }
}

// Function to get database connection
function getDbConnection() {
    global $pdo;
    return $pdo;
}

// Function to test database connection
function testDbConnection() {
    try {
        global $pdo;
        $stmt = $pdo->query("SELECT 1");
        return true;
    } catch (PDOException $e) {
        return false;
    }
}
?>