<?php
session_start();
require 'classes.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// if(!isset($_SESSION['book_id'])){
//     // header("Location: search.php");
//     // exit();
//     if (isset($_SERVER['HTTP_REFERER'])) {
//         header("Location: " . $_SERVER['HTTP_REFERER']);
//         exit();
//     } else {
//         header("Location: search.php");
//         exit();
//     }


// }
if (!isset($_GET['book_id'])) {
    die("Book ID not provided.");
}

// Database connection
$db = new Database();
$conn = $db->conn;
$user_id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

// Fetch book details
//$_GET['book_id']
// if (!isset($_SESSION['book_id'])) {
//     die("Invalid book ID.");
// }
$book_id = $_GET['book_id'];
// $book_id = $_SESSION['book_id'];
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Borrow Book
// Request to Borrow Book
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['borrow'])) {
    if ($role !== 'student') {
        die("Only students can request books.");
    }

    // Check if a request already exists and is pending
    $check = $conn->prepare("SELECT * FROM book_requests WHERE book_id = ? AND requester_id = ? AND request_status = 'Pending'");
    $check->bind_param("ii", $book_id, $user_id);
    $check->execute();
    $result = $check->get_result();
    $check->close();

    if ($result->num_rows > 0) {
        echo "<script>alert('You have already requested this book. Please wait for approval.');</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO book_requests (isbn, book_name, book_author, book_id, requester_id, request_date, request_status) VALUES (?, ?, ?, ?, ?, NOW(), 'Pending')");
        $stmt->bind_param("sssii", $book['isbn'], $book['title'], $book['author'], $book_id, $user_id);
        $stmt->execute();
        $stmt->close();
        echo "<script>alert('Your request has been submitted for approval.'); window.location.href='book_details.php?book_id=$book_id';</script>";
        exit();
    }
}


// Return Book
// if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['return'])) {
//     if ($role !== 'student') {
//         die("Only students can return books.");
//     }
//     $stmt = $conn->prepare("DELETE FROM borrowed_books WHERE book_id = ? AND user_id = ?");
//     $stmt->bind_param("ii", $book_id, $user_id);
//     $stmt->execute();
//     $stmt->close();
//     header("Location: book_details.php?book_id=$book_id");
//     exit();
// }

// Return Book Request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['return'])) {
    if ($role !== 'student') {
        die("Only students can return books.");
    }

    // Check if book is borrowed by this student
    $check = $conn->prepare("SELECT * FROM borrowed_books WHERE book_id = ? AND user_id = ?");
    $check->bind_param("ii", $book_id, $user_id);
    $check->execute();
    $result = $check->get_result();
    $check->close();

    if ($result->num_rows == 0) {
        echo "<script>alert('You have not borrowed this book.');</script>";
    } else {
        // Check if return request already exists
        $checkRequest = $conn->prepare("SELECT * FROM return_request WHERE book_id = ? AND requester_id = ? AND request_status = 'Pending'");
        $checkRequest->bind_param("ii", $book_id, $user_id);
        $checkRequest->execute();
        $existingRequest = $checkRequest->get_result();
        $checkRequest->close();

        if ($existingRequest->num_rows > 0) {
            echo "<script>alert('You have already submitted a return request.');</script>";
        } else {
            // Insert return request
            $stmt = $conn->prepare("INSERT INTO return_request (book_name, book_author, isbn, book_id, requester_id, request_status) VALUES (?, ?, ?, ?, ?, 'Pending')");
            $stmt->bind_param("sssii", $book['title'], $book['author'], $book['isbn'], $book_id, $user_id);
            $stmt->execute();
            $stmt->close();
            echo "<script>alert('Return request submitted. Wait for librarian approval.'); window.location.href='book_details.php?book_id=$book_id';</script>";
            exit();
        }
    }
}




    // Handle profile picture upload
if(isset($_POST['update_cover_picture'])){
    if (!empty($_FILES['cover_picture']['name'])) {
        $target_dir = "images/";
        $target_file = $target_dir . basename($_FILES["cover_picture"]["name"]);
        move_uploaded_file($_FILES["cover_picture"]["tmp_name"], $target_file);
        $book['picture_url'] = $target_file;
    }
    $stmt = $conn->prepare("UPDATE books SET picture_url = ? WHERE id = ?");
    $stmt->bind_param("si", $book['picture_url'], $book_id);
    $stmt->execute();
    $stmt->close();
    header("Location: book_details.php?book_id=$book_id");
    exit();
}
// if (!empty($_FILES['profile_picture']['name'])) {
//     $target_dir = "images/";
//     $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
//     move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file);
//     $book['picture_url'] = $target_file;
// }

// // Update user data in the database
// $stmt = $conn->prepare("UPDATE books SET picture_url = ? WHERE id = ?");
// $stmt->bind_param("si", $book['picture_url'], $book_id);
// $stmt->execute();
// $stmt->close();

// // Refresh user data
// header("Location: profile.php");
// exit();

//new:
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_book'])) {
    if ($role !== 'librarian') {
        die("Only librarians can update book details.");
    }

    $new_title = $_POST['title'];
    $new_author = $_POST['author'];
    $new_isbn = $_POST['isbn'];
    $new_publication_year = $_POST['publication_year'];
    $new_category = $_POST['category'];

    $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, isbn = ?, publication_year = ?, category = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $new_title, $new_author, $new_isbn, $new_publication_year, $new_category, $book_id);
    $stmt->execute();
    $stmt->close();

    // Refresh the page with updated data
    header("Location: book_details.php?book_id=$book_id");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Book Details</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="search.php">Search Books</a></li>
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

    <section class="book-details-container">
    <h2>Book Details</h2>
    <img src="<?php echo htmlspecialchars($book['picture_url'] ?: 'images/default_book.png'); ?>" alt="Book Image" class="book-image">
    
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="cover_picture">Cover Picture:</label>
        <input type="file" name="cover_picture">
        <button type="submit" name="update_cover_picture">Update Cover Picture</button>
    </form>

    <?php if ($role === 'librarian') : ?>
        <!-- Editable Form for Librarians -->
        <form action="book_details.php?book_id=<?php echo $book_id; ?>" method="POST">
            <label for="title">Title:</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>

            <label for="author">Author:</label>
            <input type="text" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>

            <label for="isbn">ISBN:</label>
            <input type="text" name="isbn" value="<?php echo htmlspecialchars($book['isbn']); ?>" required>

            <label for="publication_year">Publication Year:</label>
            <input type="number" name="publication_year" value="<?php echo htmlspecialchars($book['publication_year']); ?>" required>

            <label for="category">Category:</label>
            <input type="text" name="category" value="<?php echo htmlspecialchars($book['category']); ?>" required>

            <button type="submit" name="update_book">Update Book</button>
        </form>
    <?php else : ?>
        <!-- Static Display for Non-Librarians -->
        <p><strong>Title:</strong> <?php echo htmlspecialchars($book['title']); ?></p>
        <p><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
        <p><strong>ISBN:</strong> <?php echo htmlspecialchars($book['isbn']); ?></p>
        <p><strong>Publication Year:</strong> <?php echo htmlspecialchars($book['publication_year']); ?></p>
        <p><strong>Category:</strong> <?php echo htmlspecialchars($book['category']); ?></p>
    <?php endif; ?>
</section>


<?php if ($role === 'student') : ?>
    <form action="book_details.php?book_id=<?php echo $book_id; ?>" method="POST">
        <?php if ($book['quantity'] > 0): ?>
            <button type="submit" name="borrow">Borrow Book</button>
        <?php else: ?>
            <p style="color: red;"><strong>This book is currently unavailable.</strong></p>
        <?php endif; ?>
        <button type="submit" name="return">Return Book</button>
    </form>
<?php endif; ?>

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
