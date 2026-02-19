<?php
session_start();
require 'classes.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user details
$db = new Database();
$conn = $db->conn;
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name, picture_url FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// ✅ Fetch borrowed books for this user
$borrowedBooks = [];
$stmt = $conn->prepare("
    SELECT bb.book_id, b.title, bb.return_date 
    FROM borrowed_books bb
    JOIN books b ON bb.book_id = b.id
    WHERE bb.user_id = ?
    ORDER BY bb.return_date ASC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $borrowedBooks[] = $row;
}
$stmt->close();

// ✅ Fetch pending book requests
$pendingRequests = [];
$stmt = $conn->prepare("
    SELECT br.request_id, br.request_date, b.title, br.request_status 
    FROM book_requests br
    JOIN books b ON br.book_id = b.id
    WHERE br.requester_id = ?
    ORDER BY br.request_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $pendingRequests[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | UCSI Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Student Dashboard</h1>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="search.php">Search Books</a></li>
            <li><a href="books.php">Books</a></li>
            <li><a href="logout.php">Logout</a></li>
            <li class="profile-nav">
                <a href="profile.php">
                    <img src="<?php echo htmlspecialchars($user['picture_url'] ?: 'images/default.png'); ?>" alt="Profile Picture" class="navbar-profile-pic">
                    <?php echo htmlspecialchars($user['name']); ?>
                </a>
            </li>
        </ul>
    </nav>
</header>

<section class="dashboard-container">
    <h2>Your Borrowed Books</h2>

    <!-- ✅ Overdue Book Alert (Hidden Initially) -->
    <div id="overdueAlert" style="color: red; font-weight: bold; display: none;">
        ⚠ You have overdue books! Please return them as soon as possible.
    </div>

    <table id="borrowedBooksTable">
        <tr>
            <th>Book Title</th>
            <th>Due Date</th>
            <th>Action</th>
        </tr>
        <?php if (empty($borrowedBooks)): ?>
            <tr><td colspan="3">You have not borrowed any books.</td></tr>
        <?php else: ?>
            <?php foreach ($borrowedBooks as $book): ?>
                <tr <?php echo (strtotime($book['return_date']) < time()) ? 'style="background-color: #ffe6e6;"' : ''; ?>>
                <td>
                    <a href="book_details.php?book_id=<?php echo urlencode($book['book_id']); ?>">
                        <?php echo htmlspecialchars($book['title']); ?>
                    </a>
                </td>

                    <td><?php echo htmlspecialchars(date("F j, Y", strtotime($book['return_date']))); ?></td>
                    <td><button disabled>Return (coming soon)</button></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</section>

<section class="dashboard-container">
    <h2>Pending Book Requests</h2>

    <?php if (empty($pendingRequests)): ?>
        <p>You have no pending book requests.</p>
    <?php else: ?>
        <ul id="pendingRequests">
            <?php foreach ($pendingRequests as $request): ?>
                <li>
                    📚 <strong><?php echo htmlspecialchars($request['title']); ?></strong>
                    — Requested on <?php echo date("F j, Y", strtotime($request['request_date'])); ?>
                    — Status: <em><?php echo htmlspecialchars($request['request_status']); ?></em>
                </li>
            <?php endforeach; ?>
        </ul>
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

<script>
// 🔔 Show overdue warning if any book is overdue
document.addEventListener("DOMContentLoaded", function() {
    const rows = document.querySelectorAll("#borrowedBooksTable tr");
    let hasOverdue = false;
    const today = new Date().toISOString().split("T")[0];

    rows.forEach((row, index) => {
        if (index === 0) return; // skip header
        const dueDateText = row.cells[1]?.innerText;
        if (dueDateText) {
            const dueDate = new Date(dueDateText);
            if (dueDate < new Date()) {
                hasOverdue = true;
            }
        }
    });

    if (hasOverdue) {
        document.getElementById("overdueAlert").style.display = "block";
    }
});
</script>

</body>
</html>