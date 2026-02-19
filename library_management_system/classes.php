<?php

class Database {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $dbname = "library_management_system";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->dbname);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function get_conn(){
        return $this->conn;
    }
}

class User {
    protected $conn;
    public $id;
    public $name;
    public $email;
    public $password;
    public $address;
    public $phone;
    public $role;
    public $picture_url;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register($name, $email, $password, $address, $phone, $role) {
        $password = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("INSERT INTO users (name, email, password, address, phone, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $password, $address, $phone, $role);
        return $stmt->execute();
    }

    public function login($email, $password, $role) {
        $stmt = $this->conn->prepare("SELECT id, name, email, password, address, phone, role FROM users WHERE email = ? && role = ?");
        $stmt->bind_param("ss", $email, $role);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        //$total = mysqli_num_rows($result);
        //$hashed_password = password_hash($result['password'], PASSWORD_DEFAULT);
        
        if ($result && password_verify($password, $result['password'])) {
            return $result;
        }
        return false;
    }
}

// class Book {
//     protected $conn;
//     public $id;
//     public $title;
//     public $author;
//     public $isbn;
//     public $publication_year;
//     public $category;
//     public $picture_url;

//     public function __construct($db) {
//         $this->conn = $db;
//     }

//     public function addBook($title, $author, $isbn, $publication_year, $category) {
//         $stmt = $this->conn->prepare("INSERT INTO books (title, author, isbn, publication_year, category) VALUES (?, ?, ?, ?, ?)");
//         $stmt->bind_param("sssis", $title, $author, $isbn, $publication_year, $category);
//         return $stmt->execute();
//     }

//     public function getBooks() {
//         $result = $this->conn->query("SELECT * FROM books");
//         return $result->fetch_all(MYSQLI_ASSOC);
//     }
// }

class Book {
    protected $conn;
    public $id;
    public $title;
    public $author;
    public $isbn;
    public $publication_year;
    public $category;
    public $picture_url;
    public $quantity;  // New attribute for quantity

    public function __construct($db) {
        $this->conn = $db;
    }

    // Modified addBook method to include quantity
    public function add_book($title, $author, $isbn, $publication_year, $category, $quantity) {
        $stmt = $this->conn->prepare("INSERT INTO books (title, author, isbn, publication_year, category, quantity) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssis", $title, $author, $isbn, $publication_year, $category, $quantity);
        return $stmt->execute();
    }

    // Method to get all books
    public function get_books() {
        $result = $this->conn->query("SELECT * FROM books");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // New method to update the quantity of a specific book
    public function update_quantity($book_id, $quantity) {
        $stmt = $this->conn->prepare("UPDATE books SET quantity = ? WHERE id = ?");
        $stmt->bind_param("ii", $quantity, $book_id);  // 'ii' means both parameters are integers
        return $stmt->execute();
    }
}


// class Borrowing {
//     protected $conn;
//     public $id;
//     public $book_id;
//     public $user_id;
//     public $borrow_date;
//     public $return_date;

//     public function __construct($db) {
//         $this->conn = $db;
//     }

//     public function borrow_book($book_id, $user_id) {
//         $stmt = $this->conn->prepare("INSERT INTO borrowed_books (book_id, user_id, borrow_date) VALUES (?, ?, NOW())");
//         $stmt->bind_param("ii", $book_id, $user_id);
//         return $stmt->execute();
//     }

//     public function return_book($book_id, $user_id) {
//         $stmt = $this->conn->prepare("UPDATE borrowed_books SET return_date = NOW() WHERE book_id = ? AND user_id = ? AND return_date IS NULL");
//         $stmt->bind_param("ii", $book_id, $user_id);
//         return $stmt->execute();
//     }
// }

class Borrowing {
    protected $conn;
    public $id;
    public $book_id;
    public $user_id;
    public $borrow_date;
    public $return_date;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Function to borrow a book and update the quantity
    public function borrow_book($book_id, $user_id) {
        // Start a transaction to ensure both updates happen atomically
        $this->conn->begin_transaction();

        try {
            // Insert the borrowing record
            $stmt = $this->conn->prepare("INSERT INTO borrowed_books (book_id, user_id, borrow_date) VALUES (?, ?, NOW())");
            $stmt->bind_param("ii", $book_id, $user_id);
            $stmt->execute();

            // Decrease the quantity of the borrowed book by 1
            $stmt = $this->conn->prepare("UPDATE books SET quantity = quantity - 1 WHERE id = ?");
            $stmt->bind_param("i", $book_id);
            $stmt->execute();

            // Commit the transaction
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            // If something goes wrong, roll back the transaction
            $this->conn->rollback();
            return false;
        }
    }

    // Function to return a book and update the quantity
    public function return_book($book_id, $user_id) {
        // Start a transaction to ensure both updates happen atomically
        $this->conn->begin_transaction();

        try {
            // Update the return date in borrowed_books table
            $stmt = $this->conn->prepare("UPDATE borrowed_books SET return_date = NOW() WHERE book_id = ? AND user_id = ? AND return_date IS NULL");
            $stmt->bind_param("ii", $book_id, $user_id);
            $stmt->execute();

            // Increase the quantity of the returned book by 1
            $stmt = $this->conn->prepare("UPDATE books SET quantity = quantity + 1 WHERE id = ?");
            $stmt->bind_param("i", $book_id);
            $stmt->execute();

            // Commit the transaction
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            // If something goes wrong, roll back the transaction
            $this->conn->rollback();
            return false;
        }
    }
}


?>
