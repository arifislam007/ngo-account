<?php
/**
 * Database Setup and Seed Script for Sombhabona NGO Accounting System
 * Run this script to create database tables and seed initial data
 */

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$host = 'localhost';
$dbname = 'sombhabona_accounting';
$user = 'root';
$pass = '';

try {
    // Connect to MySQL without database
    $pdo = new PDO("mysql:host={$host}", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    echo "Connected to MySQL successfully.<br>";
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$dbname} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database '{$dbname}' created or already exists.<br>";
    
    // Connect to database
    $pdo->exec("USE {$dbname}");
    echo "Connected to database.<br><br>";
    
    // Read and execute schema
    $schemaFile = __DIR__ . '/database/schema.sql';
    if (file_exists($schemaFile)) {
        $schema = file_get_contents($schemaFile);
        
        // Split by semicolons and execute each statement
        $statements = array_filter(array_map('trim', explode(';', $schema)));
        
        foreach ($statements as $statement) {
            if (!empty($statement) && strpos($statement, '--') !== 0 && strpos($statement, '/*') !== 0) {
                try {
                    $pdo->exec($statement);
                } catch (PDOException $e) {
                    // Skip duplicate entry errors
                    if (strpos($e->getMessage(), 'Duplicate') === false && strpos($e->getMessage(), 'already exists') === false) {
                        echo "Error executing statement: " . substr($statement, 0, 100) . "... - " . $e->getMessage() . "<br>";
                    }
                }
            }
        }
        echo "Database schema imported successfully.<br><br>";
    } else {
        echo "Schema file not found at: {$schemaFile}<br>";
    }
    
    // Seed initial users
    $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Insert admin user
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (username, password_hash, email, full_name, role, phone, is_active) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute(['admin', $passwordHash, 'admin@sombhabona.org', 'System Administrator', 'admin', '+880 1234 567890', 1]);
    echo "Admin user created/updated. Username: admin, Password: admin123<br>";
    
    // Insert accountant user
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (username, password_hash, email, full_name, role, phone, is_active) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute(['accountant', $passwordHash, 'accountant@sombhabona.org', 'Account Manager', 'accountant', '+880 1234 567891', 1]);
    echo "Accountant user created/updated. Username: accountant, Password: admin123<br>";
    
    // Insert sample donor
    $stmt = $pdo->prepare("INSERT IGNORE INTO donors (donor_code, donor_type, donor_name, email, phone, address, country) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute(['DON-2024-0001', 'individual', 'John Smith', 'john.smith@email.com', '+880 1234 567892', 'Dhaka, Bangladesh', 'Bangladesh']);
    echo "Sample donor created.<br>";
    
    // Insert sample fund
    $stmt = $pdo->prepare("INSERT IGNORE INTO funds (fund_code, fund_name, fund_type, fund_category, description, target_amount, status, created_by) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute(['FND-2024-0001', 'Education Fund', 'restricted', 'education', 'Fund for educational programs for underprivileged children', 500000.00, 'active', 1]);
    echo "Sample fund created.<br>";
    
    echo "<br><hr><br>";
    echo "<h2>Setup Complete!</h2>";
    echo "<p>Database has been set up with the following credentials:</p>";
    echo "<ul>";
    echo "<li><strong>Admin:</strong> Username: <code>admin</code>, Password: <code>admin123</code></li>";
    echo "<li><strong>Accountant:</strong> Username: <code>accountant</code>, Password: <code>admin123</code></li>";
    echo "</ul>";
    echo "<p>You can now access the application at: <a href='http://localhost/sombhabona-accounting/'>http://localhost/sombhabona-accounting/</a></p>";
    
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "<br>";
    echo "Please make sure MySQL is running and credentials are correct.";
}
