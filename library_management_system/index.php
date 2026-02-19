<?php
    session_start();
    include("classes.php");
    $database = new Database();
    $conn = $database->get_conn();
    error_reporting(0);

    if (isset($_SESSION['user_role'])) {
        if ($_SESSION['user_role'] === 'student') {
            header('Location: student_dashboard.php');
            exit();
        } elseif ($_SESSION['user_role'] === 'librarian') {
            header('Location: librarian_dashboard.php');
            exit();
        }
    }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCSI Library Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navigation Bar -->
    <header>
        <h1>UCSI BD Library Management System</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="search.php">Search Books</a></li>
                <li><a href="books.php">Books</a></li>
                <li id="studentDashboardLink"><a href="login.php" onclick="redirectToDashboard('student')">Student Dashboard</a></li>
                <li id="librarianDashboardLink"><a href="login.php" onclick="redirectToDashboard('librarian')">Librarian Dashboard</a></li>
                <li id="authLink"><a href="login.php">Login</a></li>
                <li id="logoutLink" style="display:none;"><a href="#" onclick="logout()">Logout</a></li>
            </ul>
        </nav>        
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h2>Welcome to UCSI Library</h2>
        <p>Find books, borrow online, and manage your library account with ease.</p>
        <a href="search.php" class="btn">Search for Books</a>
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