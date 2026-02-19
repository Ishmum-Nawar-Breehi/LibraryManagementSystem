<?php
    session_start();
    include("classes.php");
    $database = new Database();
    $conn = $database->get_conn();
    error_reporting(0);

    if (isset ($_POST['submit'])){
        $email = $_POST['email'];
        $pwd = $_POST['password'];
        $role = $_POST['role'];
     
        $user = new User($conn);
        $result = $user->login($email,$pwd,$role);
        if(!$result){
            echo "Login failed";
        } else {
            $_SESSION['user_id'] = $result['id'];
            $_SESSION['user_name'] = $result['name'];
            $_SESSION['user_email'] = $result['email'];
            $_SESSION['user_address'] = $result['address'];
            $_SESSION['user_phone'] = $result['phone'];
            $_SESSION['user_role'] = $result['role'];
            $_SESSION['user_picture_url'] = $result['picture_url'];
            if($role == "student"){
                header('location:student_dashboard.php');
            } else {
                header('location:librarian_dashboard.php');
            }
        }

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | UCSI Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <!-- <link rel="stylesheet" href="http://localhost/library_management_system/style.css"> -->
</head>
<body>



    <header>
        <h1>Login to UCSI Library</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="search.php">Search Books</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <section class="login-container">
        <h2>Login</h2>
        <form id="loginForm" action="" method= "post">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>

            <label for="role">Login as:</label>
            <select id="role" name="role">
                <option value="student">Student</option>
                <option value="librarian">Librarian</option>
            </select>

            <button type="submit" name="submit">Login</button>
            <p>Don't have an account? <a href="register.php">Register here</a></p>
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

    <script src="script.js"></script>
</body>
</html>