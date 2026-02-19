<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | UCSI Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Register for UCSI Library</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="search.php">Search Books</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <section class="login-container">
        <h2>Register</h2>
        <form id="registerForm" onsubmit="return validateRegister()">
            <label for="regName">Full Name:</label>
            <input type="text" id="regName" placeholder="Enter your name" required>

            <label for="regEmail">Email:</label>
            <input type="email" id="regEmail" placeholder="Enter your email" required>

            <label for="regPassword">Password:</label>
            <input type="password" id="regPassword" placeholder="Create a password" required>

            <label for="regRole">Register as:</label>
            <select id="regRole">
                <option value="student">Student</option>
                <option value="librarian">Librarian</option>
            </select>

            <button type="submit">Register</button>
            <p>Already have an account? <a href="login.php">Login here</a></p>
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
</html> -->

<?php
        session_start();
        include("classes.php");
        $database = new Database();
        $conn = $database->get_conn();
        error_reporting(0);
    
        if (isset ($_POST['submit'])){
            $name = $_POST['regName'];
            $email = $_POST['regEmail'];
            $pwd = $_POST['regPassword'];
            $address = $_POST['regAddress'];
            $phone = $_POST['regPhone'];
            $role = $_POST['regRole'];
         
            $user = new User($conn);
            $result = $user->register($name, $email, $pwd, $address, $phone, $role);
            if(!$result){
                echo "<script>alert('Registration failed!')</script>";
            } else {
                // $_SESSION['user_id'] = $result['id'];
                // $_SESSION['user_name'] = $result['name'];
                // $_SESSION['user_email'] = $result['email'];
                // $_SESSION['user_address'] = $result['address'];
                // $_SESSION['user_phone'] = $result['phone'];
                // $_SESSION['user_role'] = $result['role'];
                // $_SESSION['user_picture_url'] = $result['picture_url'];
                // if($role == "student"){
                //     header('location:student_dashboard.php');
                // } else {
                //     header('location:librarian_dashboard.php');
                // }
                echo "<script>alert('Registration successful!')</script>";
                header('location:login.php');
            }
    
        }



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | UCSI Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Register for UCSI Library</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="search.php">Search Books</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <section class="login-container">
        <h2>Register</h2>
        <form id="registerForm" onsubmit="return validateRegister()" method="POST" action="">
            <label for="regName">Full Name:</label>
            <input type="text" id="regName" name="regName" placeholder="Enter your name" required>

            <label for="regEmail">Email:</label>
            <input type="email" id="regEmail" name="regEmail" placeholder="Enter your email" required>

            <label for="regPassword">Password:</label>
            <input type="password" id="regPassword" name="regPassword" placeholder="Create a password" required>

            <label for="regAddress">Address:</label>
            <input type="text" id="regAddress" name="regAddress" placeholder="Enter your address" required>

            <label for="regPhone">Phone Number:</label>
            <input type="text" id="regPhone" name="regPhone" placeholder="Enter your phone number" required>

            <label for="regRole">Register as:</label>
            <select id="regRole" name="regRole">
                <option value="student">Student</option>
                <!-- <option value="librarian">Librarian</option> -->
            </select>

            <button type="submit" name="submit">Register</button>
            <p>Already have an account? <a href="login.php">Login here</a></p>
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