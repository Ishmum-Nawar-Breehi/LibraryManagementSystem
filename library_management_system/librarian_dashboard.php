<?php
session_start();
require 'classes.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$db = new Database();
$conn = $db->conn;
$user_id = $_SESSION['user_id'];

// Fetch librarian details
$stmt = $conn->prepare("SELECT name, picture_url FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// ✅ Handle Add Book
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_book'])) {
    $title = $_POST['book_title'];
    $author = $_POST['book_author'];
    $isbn = $_POST['book_isbn'];
    $category = $_POST['book_category'];
    $publication_year = $_POST['book_publication_year'];
    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare("INSERT INTO books (title, author, isbn, category, publication_year, quantity) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $title, $author, $isbn, $category, $publication_year, $quantity);
    $stmt->execute();
    $stmt->close();

    header("Location: librarian_dashboard.php");
    exit();
}

// ✅ Accept Borrow Request
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accept_borrow'])) {
    $request_id = $_POST['request_id'];
    $book_id = $_POST['book_id'];
    $requester_id = $_POST['requester_id'];

    // Check stock
    $stmt = $conn->prepare("SELECT quantity FROM books WHERE id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $stmt->bind_result($quantity);
    $stmt->fetch();
    $stmt->close();

    if ($quantity > 0) {
        // 1. Update request status
        $stmt = $conn->prepare("UPDATE book_requests SET request_status = 'Accepted' WHERE request_id = ?");
        $stmt->bind_param("i", $request_id);
        $stmt->execute();
        $stmt->close();

        // 2. Add to borrowed_books
        $borrow_date = date("Y-m-d");
        $return_date = date("Y-m-d", strtotime("+14 days"));

        $stmt = $conn->prepare("INSERT INTO borrowed_books (book_id, user_id, borrow_date, return_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $book_id, $requester_id, $borrow_date, $return_date);
        $stmt->execute();
        $stmt->close();

        // 3. Decrease stock
        $stmt = $conn->prepare("UPDATE books SET quantity = quantity - 1 WHERE id = ?");
        $stmt->bind_param("i", $book_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: librarian_dashboard.php");
    exit();
}

// ✅ Accept Return Request
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accept_return'])) {
    $request_id = $_POST['request_id'];
    $book_id = $_POST['book_id'];
    $requester_id = $_POST['requester_id'];

    // 1. Update return_request status
    $stmt = $conn->prepare("UPDATE return_request SET request_status = 'Accepted' WHERE request_id = ?");
    $stmt->bind_param("i", $request_id);
    $stmt->execute();
    $stmt->close();

    // 2. Delete from borrowed_books
    $stmt = $conn->prepare("DELETE FROM borrowed_books WHERE book_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $book_id, $requester_id);
    $stmt->execute();
    $stmt->close();

    // 3. Increase stock
    $stmt = $conn->prepare("UPDATE books SET quantity = quantity + 1 WHERE id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $stmt->close();

    header("Location: librarian_dashboard.php");
    exit();
}

// 📚 Fetch books
$books = $conn->query("SELECT * FROM books");

// 📥 Fetch Pending Borrow Requests
$borrow_requests = $conn->query("
    SELECT br.request_id, br.book_id, br.requester_id, br.request_date, br.request_status, b.title, b.quantity, u.name AS requester_name
    FROM book_requests br
    JOIN books b ON br.book_id = b.id
    JOIN users u ON br.requester_id = u.id
    WHERE br.request_status = 'Pending'
    ORDER BY br.request_date DESC
");

// 🔁 Fetch Pending Return Requests
$return_requests = $conn->query("
    SELECT rr.request_id, rr.book_id, rr.requester_id, rr.request_date, rr.request_status, b.title, u.name AS requester_name
    FROM return_request rr
    JOIN books b ON rr.book_id = b.id
    JOIN users u ON rr.requester_id = u.id
    WHERE rr.request_status = 'Pending'
    ORDER BY rr.request_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Librarian Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Librarian Dashboard</h1>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="search.php">Search Books</a></li>
            <li><a href="logout.php">Logout</a></li>
            <li class="profile-nav">
                <a href="profile.php">
                    <img src="<?php echo htmlspecialchars($user['picture_url'] ?: 'images/default.png'); ?>" class="navbar-profile-pic">
                    <?php echo htmlspecialchars($user['name']); ?>
                </a>
            </li>
        </ul>
    </nav>
</header>

<section class="dashboard-container">
    <h2>📚 Library Book Collection</h2>
    <table>
        <tr><th>Title</th><th>Author</th><th>ISBN</th><th>Availability</th></tr>
        <?php while ($book = $books->fetch_assoc()): ?>
            <tr>
                <td><a href="book_details.php?book_id=<?php echo $book['id']; ?>"><?php echo htmlspecialchars($book['title']); ?></a></td>
                <td><?php echo htmlspecialchars($book['author']); ?></td>
                <td><?php echo htmlspecialchars($book['isbn']); ?></td>
                <td><?php echo htmlspecialchars($book['quantity']); ?> copies</td>
            </tr>
        <?php endwhile; ?>
    </table>
</section>

<section class="dashboard-container">
    <h2>➕ Add New Book</h2>
    <form method="POST">
        <input type="text" name="book_title" placeholder="Book Title" required>
        <input type="text" name="book_author" placeholder="Author" required>
        <input type="text" name="book_isbn" placeholder="ISBN" required>
        <input type="text" name="book_category" placeholder="Category" required>
        <input type="text" name="book_publication_year" placeholder="Publication Year" required>
        <input type="number" name="quantity" placeholder="Copies" min="1" required>
        <button type="submit" name="add_book">Add Book</button>
    </form>
</section>

<section class="dashboard-container">
    <h2>📥 Pending Borrow Requests</h2>
    <?php if ($borrow_requests->num_rows > 0): ?>
        <table>
            <tr><th>Book</th><th>Requested By</th><th>Date</th><th>Stock</th><th>Action</th></tr>
            <?php while ($req = $borrow_requests->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($req['title']); ?></td>
                    <td><?php echo htmlspecialchars($req['requester_name']); ?></td>
                    <td><?php echo htmlspecialchars($req['request_date']); ?></td>
                    <td><?php echo $req['quantity']; ?> copies</td>
                    <td>
                        <?php if ($req['quantity'] > 0): ?>
                            <form method="POST">
                                <input type="hidden" name="request_id" value="<?php echo $req['request_id']; ?>">
                                <input type="hidden" name="book_id" value="<?php echo $req['book_id']; ?>">
                                <input type="hidden" name="requester_id" value="<?php echo $req['requester_id']; ?>">
                                <button name="accept_borrow">Accept</button>
                            </form>
                        <?php else: ?>
                            <button disabled>Out of Stock</button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No pending borrow requests.</p>
    <?php endif; ?>
</section>

<section class="dashboard-container">
    <h2>🔁 Pending Return Requests</h2>
    <?php if ($return_requests->num_rows > 0): ?>
        <table>
            <tr><th>Book</th><th>Requested By</th><th>Date</th><th>Action</th></tr>
            <?php while ($req = $return_requests->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($req['title']); ?></td>
                    <td><?php echo htmlspecialchars($req['requester_name']); ?></td>
                    <td><?php echo htmlspecialchars($req['request_date']); ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="request_id" value="<?php echo $req['request_id']; ?>">
                            <input type="hidden" name="book_id" value="<?php echo $req['book_id']; ?>">
                            <input type="hidden" name="requester_id" value="<?php echo $req['requester_id']; ?>">
                            <button name="accept_return">Accept</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No pending return requests.</p>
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

<script src="script.js"></script>
</body>
</html>