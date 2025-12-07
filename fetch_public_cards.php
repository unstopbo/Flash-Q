<?php
/**
 * Fetch Public Cards
 * Retrieves cards from the 'cards' table in the FlashQ database
 */

// Include database connection
require_once 'db_connection.php';

// Set header to return JSON
header('Content-Type: application/json');

// Prepare array for response
$response = [];

try {
    // Select all cards from the cards table
    // Adjust column names if they are different in your database
    $sql = "SELECT * FROM cards";
    $result = $conn->query($sql);

    if ($result) {
        $cards = [];
        while ($row = $result->fetch_assoc()) {
            $cards[] = $row;
        }
        $response = $cards;
    } else {
        // Return empty array if query fails
        $response = [];
    }
} catch (Exception $e) {
    // Return empty array on error
    $response = [];
}

// Close connection
$conn->close();

// Output JSON
echo json_encode($response);
?>