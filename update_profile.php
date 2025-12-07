<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];

    // Get and sanitize inputs
    $firstName = trim($_POST['firstName']);
    $lastName = trim($_POST['lastName']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    // Basic validation
    if (empty($firstName) || empty($lastName) || empty($username) || empty($email)) {
        header("Location: dashboard.php?error=All fields are required except password");
        exit();
    }

    // Check if new password is set and matches
    $updatePassword = false;
    if (!empty($newPassword)) {
        if ($newPassword !== $confirmPassword) {
            header("Location: dashboard.php?error=Passwords do not match");
            exit();
        }
        $updatePassword = true;
    }

    // Prepare update query
    if ($updatePassword) {
        // Update with password
        $hashed_password = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE user SET FirstName=?, LastName=?, Username=?, Email=?, Password=? WHERE UserID=?");
        $stmt->bind_param("ssssss", $firstName, $lastName, $username, $email, $hashed_password, $user_id);
    } else {
        // Update without password
        $stmt = $conn->prepare("UPDATE user SET FirstName=?, LastName=?, Username=?, Email=? WHERE UserID=?");
        $stmt->bind_param("sssss", $firstName, $lastName, $username, $email, $user_id);
    }

    if ($stmt->execute()) {
        // Update session variables
        $_SESSION['username'] = $username;
        $_SESSION['first_name'] = $firstName;
        $_SESSION['last_name'] = $lastName;

        header("Location: dashboard.php?success=Profile updated successfully");
    } else {
        header("Location: dashboard.php?error=Error updating profile: " . $conn->error);
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: dashboard.php");
    exit();
}
?>