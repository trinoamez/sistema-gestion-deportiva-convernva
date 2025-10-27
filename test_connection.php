<?php
/**
 * Database Connection Test Script
 * 
 * Run this script to test if your database connection is working
 * after applying the permission fixes.
 */

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>Database Connection Test</h2>\n";

// Database configuration
$host = 'localhost';
$dbname = 'serviclubesled1';
$username = 'servi_user';
$password = 'your_password_here'; // Replace with actual password

// Test 1: Basic connection test
echo "<h3>Test 1: Basic Connection</h3>\n";
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    echo "✅ Connection successful!\n<br>";
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "\n<br>";
    echo "Error Code: " . $e->getCode() . "\n<br>";
    
    // Provide specific guidance based on error code
    switch ($e->getCode()) {
        case 1044:
            echo "<strong>Fix:</strong> Run the permission commands in fix_database_permissions.sql\n<br>";
            break;
        case 1045:
            echo "<strong>Fix:</strong> Check username and password\n<br>";
            break;
        case 1049:
            echo "<strong>Fix:</strong> Create the database 'serviclubesled1'\n<br>";
            break;
        case 2002:
            echo "<strong>Fix:</strong> Start MySQL server\n<br>";
            break;
    }
    exit;
}

// Test 2: Database operations test
echo "<h3>Test 2: Database Operations</h3>\n";
try {
    // Test SELECT query
    $stmt = $pdo->query("SELECT 1 as test_value");
    $result = $stmt->fetch();
    echo "✅ SELECT query successful: " . $result['test_value'] . "\n<br>";
    
    // Test database info
    $stmt = $pdo->query("SELECT DATABASE() as current_db");
    $result = $stmt->fetch();
    echo "✅ Current database: " . $result['current_db'] . "\n<br>";
    
    // Test user info
    $stmt = $pdo->query("SELECT USER() as current_user");
    $result = $stmt->fetch();
    echo "✅ Current user: " . $result['current_user'] . "\n<br>";
    
} catch (PDOException $e) {
    echo "❌ Database operation failed: " . $e->getMessage() . "\n<br>";
}

// Test 3: Table creation test (optional)
echo "<h3>Test 3: Table Operations (Optional)</h3>\n";
try {
    // Create a test table
    $pdo->exec("CREATE TABLE IF NOT EXISTS test_table (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✅ Table creation successful\n<br>";
    
    // Insert test data
    $stmt = $pdo->prepare("INSERT INTO test_table (name) VALUES (?)");
    $stmt->execute(['Test Connection']);
    echo "✅ Data insertion successful\n<br>";
    
    // Select test data
    $stmt = $pdo->query("SELECT * FROM test_table ORDER BY id DESC LIMIT 1");
    $result = $stmt->fetch();
    echo "✅ Data retrieval successful: " . $result['name'] . "\n<br>";
    
    // Clean up test table
    $pdo->exec("DROP TABLE test_table");
    echo "✅ Table cleanup successful\n<br>";
    
} catch (PDOException $e) {
    echo "❌ Table operation failed: " . $e->getMessage() . "\n<br>";
    echo "This might be due to insufficient privileges for CREATE/DROP operations.\n<br>";
}

echo "<h3>Summary</h3>\n";
echo "If all tests passed, your database connection is working correctly!\n<br>";
echo "If any tests failed, check the troubleshooting guide in database_troubleshooting_guide.md\n<br>";
?>