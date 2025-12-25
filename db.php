<?php
// Database server name
$host = "localhost";

// Database name
$dbname = "school_db";

// Database username
$username = "root";

// Database password
$password = "";

// Try to connect to the database using PDO
try {
    // Create a new PDO connection
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Set PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Display success message
    echo "Database connection successful";
} catch (PDOException $e) {
    // Display error message if connection fails
    echo "Database connection failed: " . $e->getMessage();
}
?>
