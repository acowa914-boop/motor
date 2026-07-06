<?php
// secure_connect.php - Database connection using PDO

// Define database credentials
$host = 'localhost';          // Usually 'localhost'
$db   = 'motor_vehicles';     // The database name you created
$user = 'root';               // Default XAMPP/MAMP user
$pass = '';                   // Default password (empty for XAMPP, 'root' for MAMP)
$charset = 'utf8mb4';

// Data Source Name (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// PDO options for security and error handling
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // Fetch as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                    // Use real prepared statements
];

try {
    // Create the PDO instance
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // If connection fails, stop and show an error (don't reveal details in production)
    die("Database connection failed: " . $e->getMessage());
}
?>
