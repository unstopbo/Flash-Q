<?php
/**
 * Database Connection File
 * Connects to the FlashQ database on localhost
 */

// Database configuration
// Database configuration
$db_servername = '127.0.0.1';
$db_username = 'root';
$db_password = '';
$db_name = 'FlashQ';

// Create connection
$conn = new mysqli($db_servername, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4 for proper character encoding
$conn->set_charset("utf8mb4");

// Optional: Uncomment the line below to see a success message during testing
// echo "Connected successfully to FlashQ database";

?>