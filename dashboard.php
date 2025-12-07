<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT Username, FirstName, LastName, Email FROM user WHERE UserID = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
} else {
    // Session invalid or user deleted
    session_destroy();
    header("Location: login.php");
    exit();
}

$stmt->close();
$conn->close();

// Calculate initials for avatar
$initials = '';
if (!empty($user['FirstName'])) {
    $initials .= strtoupper(substr($user['FirstName'], 0, 1));
}
if (!empty($user['LastName'])) {
    $initials .= strtoupper(substr($user['LastName'], 0, 1));
}
if (empty($initials)) {
    $initials = strtoupper(substr($user['Username'], 0, 2));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Flash-Q</title>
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
            <div class="user-dropdown-container">
                <div class="avatar-small" id="user-avatar-btn"><?php echo htmlspecialchars($initials); ?></div>
                <div class="dropdown-menu" id="user-dropdown-menu">

                    <a href="logout.php" class="dropdown-item">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M9 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H9"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M16 17L21 12L16 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        Logout
                    </a>
                </div>
            </div>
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

    <main class="main-content dashboard-container">
        <h1 class="page-title">My Profile</h1>

        <!-- Profile Header -->
        <div class="profile-card">
            <div class="profile-info">
                <div class="avatar-large">
                    <?php echo htmlspecialchars($initials); ?>
                </div>
                <div class="profile-details">
                    <h2><?php echo htmlspecialchars($user['FirstName'] . ' ' . $user['LastName']); ?></h2>
                    <p class="email"><?php echo htmlspecialchars($user['Email']); ?></p>
                    <p class="member-since">Member since January 2024</p>
                </div>
            </div>
            <button class="btn-primary edit-profile-btn">Edit Profile</button>
        </div>

        <!-- Quick Actions -->
        <div class="dashboard-grid">
            <div class="dashboard-card action-card">
                <div class="card-icon blue">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>
                <h3>Create Flashcards</h3>
                <p>Start creating new flashcard sets</p>
            </div>
            <div class="dashboard-card action-card">
                <div class="card-icon blue">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2" />
                        <path d="M3 9H21" stroke="currentColor" stroke-width="2" />
                    </svg>
                </div>
                <h3>View Flashcards</h3>
                <p>Browse your flashcard collection</p>
            </div>
            <div class="dashboard-card action-card">
                <div class="card-icon blue">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M14 2H6C5.46957 2 4.96086 2.21071 4.58579 2.58579C4.21071 2.96086 4 3.46957 4 4V20C4 20.5304 4.21071 21.0391 4.58579 21.4142C4.96086 21.7893 5.46957 22 6 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V8L14 2Z"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M14 2V8H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <circle cx="12" cy="14" r="3" stroke="currentColor" stroke-width="2" />
                        <path d="M12 14V11" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        <path d="M10 14H14" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div>
                <h3>Upload Document</h3>
                <p>Import documents to generate cards</p>
            </div>
            <div class="dashboard-card action-card">
                <div class="card-icon blue">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" />
                        <path d="M12 6V12L16 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>
                <h3>Publish Cards</h3>
                <p>Share your cards with others</p>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="dashboard-section">
            <h2 class="section-title">Recent Activity</h2>
            <div class="activity-list">
                <div class="activity-item">
                    <div class="activity-content">
                        <h4>Created flashcard "Biology 101 - Chapter 3"</h4>
                        <span class="activity-time">2 hours ago</span>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-content">
                        <h4>Completed study session for "Math Basics"</h4>
                        <span class="activity-time">Yesterday</span>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-content">
                        <h4>Added 5 new cards to "Programming Concepts"</h4>
                        <span class="activity-time">3 days ago</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings -->
        <div class="dashboard-section">
            <h2 class="section-title">Settings</h2>
            <div class="settings-list">
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Email Notifications</h4>
                        <p>Receive updates about new features</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" checked>
                        <span class="slider round"></span>
                    </label>
                </div>
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Public Profile</h4>
                        <p>Allow others to see your flash cards</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox">
                        <span class="slider round"></span>
                    </label>
                </div>
            </div>
        </div>
    </main>

    <!-- Edit Profile Modal -->
    <div class="modal" id="edit-profile-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Profile</h2>
                <button class="close-modal" id="close-profile-modal">&times;</button>
            </div>
            <form class="card-form" id="edit-profile-form" action="update_profile.php" method="POST">
                <div class="form-group">
                    <label for="firstName">First Name</label>
                    <input type="text" id="firstName" name="firstName"
                        value="<?php echo htmlspecialchars($user['FirstName']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="lastName">Last Name</label>
                    <input type="text" id="lastName" name="lastName"
                        value="<?php echo htmlspecialchars($user['LastName']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                        value="<?php echo htmlspecialchars($user['Username']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['Email']); ?>"
                        required>
                </div>
                <div class="form-group">
                    <label for="newPassword">New Password (leave blank to keep current)</label>
                    <input type="password" id="newPassword" name="newPassword" placeholder="New Password">
                </div>
                <div class="form-group">
                    <label for="confirmPassword">Confirm New Password</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm Password">
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-secondary" id="cancel-profile-edit">Cancel</button>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>

</html>