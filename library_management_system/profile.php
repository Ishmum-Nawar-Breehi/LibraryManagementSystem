<?php
session_start();
require 'classes.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$db = new Database();
$conn = $db->conn;
$user_id = $_SESSION['user_id'];

// Fetch user details
$stmt = $conn->prepare("SELECT name, email, address, phone, picture_url FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Handle form submission for profile update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    // Handle profile picture upload
    if (!empty($_FILES['profile_picture']['name'])) {
        $target_dir = "images/";
        $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
        move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file);
        $user['picture_url'] = $target_file;
    }
    
    // Update user data in the database
    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, address = ?, phone = ?, picture_url = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $name, $email, $address, $phone, $user['picture_url'], $user_id);
    $stmt->execute();
    $stmt->close();
    
    // Refresh user data
    header("Location: profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Profile</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li>
                <?php
                if (isset($_SESSION['user_role'])) {
                    if ($_SESSION['user_role'] === 'librarian') {
                        echo '<a href="librarian_dashboard.php">Dashboard</a>';
                    } else {
                        echo '<a href="student_dashboard.php">Dashboard</a>';
                    }
                } else {
                    echo '<a href="index.php">Home</a>';
                }
                ?>
                </li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <section class="profile-container">
        <h2>Your Profile</h2>
        <img src="<?php echo htmlspecialchars($user['picture_url'] ?: 'images/default.png'); ?>" alt="Profile Picture" class="profile-pic">
        
        <form action="profile.php" method="post" enctype="multipart/form-data">
            <label for="name">Name:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            
            <label for="email">Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            
            <label for="address">Address:</label>
            <input type="text" name="address" value="<?php echo htmlspecialchars($user['address']); ?>">
            
            <label for="phone">Phone:</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
            
            <label for="profile_picture">Profile Picture:</label>
            <input type="file" name="profile_picture">
            
            <button type="submit" name="submit">Update Profile</button>
        </form>
    </section>

    <footer class="fixed-footer">
        <div class="footer-line">&copy; 2025 UCSI BD Library Management System. All Rights Reserved.</div>
        <div class="footer-social">
            <a href="https://www.facebook.com" target="_blank" aria-label="Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://www.instagram.com" target="_blank" aria-label="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://www.twitter.com" target="_blank" aria-label="Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="https://www.linkedin.com" target="_blank" aria-label="LinkedIn">
                <i class="fab fa-linkedin-in"></i>
            </a>
        </div>
    </footer>
</body>
</html>