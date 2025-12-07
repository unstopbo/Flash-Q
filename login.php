<?php
require_once 'db_connection.php';

$error = '';
$success = '';

if (isset($_GET['registered'])) {
    $success = "Registration successful! Please log in.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please enter both username/email and password.";
    } else {
        $stmt = $conn->prepare("SELECT UserID, Username, Password, FirstName, LastName FROM user WHERE Username = ? OR Email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $db_username, $db_password, $first_name, $last_name);
            $stmt->fetch();

            // Check if password matches plain text (legacy) OR hashed (new)
            if ($password === $db_password || password_verify($password, $db_password)) {
                // Password is correct, start a new session
                session_start();
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $db_username;
                $_SESSION['first_name'] = $first_name;
                $_SESSION['last_name'] = $last_name;

                header("Location: index.html");
                exit();
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Invalid username or password.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Flash-Q</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="logo">
            <a href="index.html" class="logo-link">
                <img src="images/logo.png" alt="Flash-Q Logo" class="logo-icon" width="50" height="50">
                <span class="logo-text">Flash-Q</span>
            </a>
        </div>
        <nav class="nav">
            <button id="theme-toggle" class="theme-toggle" aria-label="Toggle theme">
                <svg class="sun-icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="5" fill="currentColor" />
                    <path
                        d="M12 1V3M12 21V23M23 12H21M3 12H1M20.49 20.49L19.07 19.07M4.93 4.93L3.51 3.51M20.49 3.51L19.07 4.93M4.93 19.07L3.51 20.49"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
                <svg class="moon-icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" fill="currentColor" />
                </svg>
            </button>
        </nav>
    </header>

    <main class="auth-container">
        <div class="auth-card">
            <button class="auth-close-btn" onclick="window.location.href='index.html'">&times;</button>

            <h1 class="auth-title">Welcome Back</h1>
            <p class="auth-subtitle">Login to your Flash-Q account</p>

            <?php if ($success): ?>
                <div style="color: green; text-align: center; margin-bottom: 1rem;"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div style="color: red; text-align: center; margin-bottom: 1rem;"><?php echo $error; ?></div>
            <?php endif; ?>

            <form class="auth-form" method="POST" action="login.php">
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username or email" required
                        value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox">
                        <span>Remember me</span>
                    </label>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>

                <button type="submit" class="auth-button">Log In</button>
            </form>

            <div class="auth-footer">
                <p>Don't have an account? <a href="signup.php" class="auth-link">Sign Up</a></p>
            </div>
        </div>
    </main>
    <script src="script.js"></script>
</body>

</html>