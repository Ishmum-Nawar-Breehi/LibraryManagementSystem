<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Books</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Search Books</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="student_dashboard.php">Student Dashboard</a></li>
                <li><a href="librarian_dashboard.php">Librarian Dashboard</a></li>
                <li><a href="#" onclick="logout()">Logout</a></li>

            </ul>
        </nav>
    </header>

    <section>
        <h2>Find a Book</h2>
        <input type="text" id="searchBox" placeholder="Search by Title or Author...">
        <button>Search</button>

        <div id="results"></div>
    </section>

    <section class="dashboard-container">
        <h2>Available Books</h2>
        <table id="availableBooksTable">
            <tr>
                <th>Book Title</th>
                <th>Author</th>
                <th>Availability</th>
                <th>Action</th>
            </tr>
        </table>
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
require 'classes.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$db = new Database();
$conn = $db->conn;
$search_results = [];

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['query'])) {
    $query = '%' . $_GET['query'] . '%';
    $stmt = $conn->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ?");
    $stmt->bind_param("ss", $query, $query);
    $stmt->execute();
    $result = $stmt->get_result();
    $search_results = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Books</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Search Books</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="books.php">Books</a></li>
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

    <section class="search-container">
        <h2>Find a Book</h2>
        <form action="search.php" method="GET">
            <input type="text" name="query" placeholder="Enter book title or author" required>
            <button type="submit">Search</button>
        </form>
    </section>

    <section class="search-results">
        <?php if (!empty($search_results)) : ?>
            <h3>Search Results:</h3>
            <table>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Publication Year</th>
                    <th>Category</th>
                    <th>Detail</th>
                </tr>
                <?php foreach ($search_results as $book) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                        <td><?php echo htmlspecialchars($book['publication_year']); ?></td>
                        <td><?php echo htmlspecialchars($book['category']); ?></td>
                        <td><a href="book_details.php?book_id=<?php echo $book['id']; ?>">View Details</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php elseif ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['query'])) : ?>
            <p>No books found matching your search.</p>
        <?php endif; ?>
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