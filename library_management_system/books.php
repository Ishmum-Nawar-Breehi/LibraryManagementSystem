<?php
session_start();
require_once "classes.php";

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$db = new Database();
$conn = $db->get_conn();

// Fetch categories
$categoryQuery = "SELECT DISTINCT category FROM books";
$categoryResult = $conn->query($categoryQuery);

// Fetch books based on category filter
$categoryFilter = isset($_GET['category']) ? $_GET['category'] : '';
$bookQuery = "SELECT * FROM books";
if ($categoryFilter) {
    $bookQuery .= " WHERE category = ?";
    $stmt = $conn->prepare($bookQuery);
    $stmt->bind_param("s", $categoryFilter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($bookQuery);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Library Management System</h1>
        <nav>
            <ul>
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
                <li><a href="profile.php">Profile</a></li>
                <li><a href="search.php">Search Books</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
    
    <div class="books-container">
        <h2>All Books</h2>
        <form method="GET" action="books.php" class="category-filter">
            <label for="category">Organize by Category:</label>
            <select name="category" id="category" onchange="this.form.submit()">
                <option value="">All</option>
                <?php while ($row = $categoryResult->fetch_assoc()): ?>
                    <option value="<?php echo $row['category']; ?>" <?php echo ($row['category'] == $categoryFilter) ? 'selected' : ''; ?>>
                        <?php echo $row['category']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </form>

        
        <table>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Cover</th>
                <th>Details</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td><img src="<?php echo htmlspecialchars($row['picture_url']); ?>" alt="Book Cover" class="book-cover"></td>
                    <td><a href="book_details.php?book_id=<?php echo $row['id'];?>" class="btn">View Details</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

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