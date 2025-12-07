<?php
require_once 'db_connection.php';

echo "<h2>Tables in FlashQ:</h2>";
$result = $conn->query("SHOW TABLES");
if ($result) {
    while ($row = $result->fetch_array()) {
        echo $row[0] . "<br>";
    }
}

echo "<h2>Columns in 'user' table:</h2>";
$result = $conn->query("SHOW COLUMNS FROM user");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "<br>";
    }
} else {
    echo "Table 'user' does not exist.<br>";
}

echo "<h2>Columns in 'users' table:</h2>";
$result = $conn->query("SHOW COLUMNS FROM users");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "<br>";
    }
} else {
    echo "Table 'users' does not exist.<br>";
}

echo "<h2>Check user 'Conrad.Rojas@gmail.com' in 'user':</h2>";
$stmt = $conn->prepare("SELECT * FROM user WHERE UserID = ? OR Email = ? OR Username = ?"); // Guessing column names? Let's try generic first or wait for column list.
// Actually, let's just dump first row or search if columns known.
// I'll wait to see columns before querying data.
// But I can try to find the user if I guess columns.
// Let's just list all users for now (limit 5).
$result = $conn->query("SELECT * FROM user LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
}

?>