<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    $firstName = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : '';
    $lastName = isset($_SESSION['last_name']) ? $_SESSION['last_name'] : '';

    // Calculate initials
    $initials = '';
    if (!empty($firstName)) {
        $initials .= strtoupper(substr($firstName, 0, 1));
    }
    if (!empty($lastName)) {
        $initials .= strtoupper(substr($lastName, 0, 1));
    }

    // Fallback if no names
    if (empty($initials) && isset($_SESSION['username'])) {
        $initials = strtoupper(substr($_SESSION['username'], 0, 2));
    }

    echo json_encode([
        'loggedIn' => true,
        'username' => $_SESSION['username'],
        'firstName' => $firstName,
        'lastName' => $lastName,
        'initials' => $initials
    ]);
} else {
    echo json_encode([
        'loggedIn' => false
    ]);
}
?>