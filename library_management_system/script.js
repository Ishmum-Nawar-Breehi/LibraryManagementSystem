// =========================
// ✅ LOGIN & ACCESS CONTROL
// =========================

// Redirect to login only if user is not logged in AND not on login page
function checkLogin() {
    let userRole = localStorage.getItem("userRole");
    let currentPage = window.location.pathname.split("/").pop();

    if (!userRole && currentPage !== "login.php") {
        window.location.href = "login.php"; // Redirect only if needed
    }
}

function validateRegister() {
    // Get form values
    let name = document.getElementById("regName").value.trim();
    let email = document.getElementById("regEmail").value.trim();
    let password = document.getElementById("regPassword").value;
    let address = document.getElementById("regAddress").value.trim();
    let phone = document.getElementById("regPhone").value.trim();
    let role = document.getElementById("regRole").value;

    // Regular expressions for validation
    let nameRegex = /^[A-Za-z.\s]+$/;  // Only letters, space, and "."
    let passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_+={}\[\]:;"'<>,.?\/\\|-]{8,}$/; // At least one letter, one number, 8+ chars
    let addressRegex = /^[A-Za-z0-9\s.,#-]+$/; // Letters, numbers, spaces, special chars like .,#
    let phoneRegex = /^01\d{8}$/; // Must start with "01" and be 10 digits
    let emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    // Validation checks
    if (!nameRegex.test(name)) {
        alert("Name can only contain letters, spaces, and '.'");
        return false;
    }

    if(!emailRegex.test(email)){
        alert("Please enter a valid email address.");
        return false;
    }

    if (!passwordRegex.test(password)) {
        alert("Password must be at least 8 characters long and contain both letters and numbers.");
        return false;
    }

    if (!addressRegex.test(address)) {
        alert("Address can only contain letters, numbers, spaces, and common punctuation.");
        return false;
    }

    if (!phoneRegex.test(phone)) {
        alert("Phone number must be exactly 10 digits, start with '01', and contain only numbers.");
        return false;
    }

    return true; // If all checks pass, allow form submission
}


// Redirect to correct dashboard after login
// function validateLogin() {
//     let email = document.getElementById("email").value;
//     let password = document.getElementById("password").value;
//     let role = document.getElementById("role").value;

//     if (email.trim() === "" || password.trim() === "") {
//         alert("Please fill in all fields.");
//         return false;
//     }

//     if (!email.includes("@")) {
//         alert("Please enter a valid email address.");
//         return false;
//     }

//     alert(`Logging in as ${role}...`);

//     // ✅ Store role in localStorage to persist login session
//     localStorage.setItem("userRole", role);

//     // ✅ Redirect to the correct dashboard
//     if (role === "student") {
//         window.location.href = "student_dashboard.php";
//     } else if (role === "librarian") {
//         window.location.href = "librarian_dashboard.php";
//     }
//     return false; // Prevent form submission
// }

// Redirect users to login if they click on dashboard links but are not logged in
function redirectToDashboard(role) {
    //let userRole = localStorage.getItem("userRole");
    var userRole = "<?php echo $_SESSION['user_role']; ?>";

    if (!userRole) {
        alert("You must log in first.");
        window.location.href = "login.php"; // Redirect to login page
        return;
    }

    if (role === "student" && userRole === "student") {
        window.location.href = "student_dashboard.php";
    } else if (role === "librarian" && userRole === "librarian") {
        window.location.href = "librarian_dashboard.php";
    } else {
        alert("Access Denied! You do not have permission to view this page.");
    }
}

// Restrict unauthorized access to dashboards
// function checkAccess(requiredRole) {
//     let userRole = localStorage.getItem("userRole");

//     if (!userRole) {
//         alert("You must log in first.");
//         window.location.href = "login.php"; // Redirect to login page
//         return;
//     }

//     if (userRole !== requiredRole) {
//         alert("Access Denied! You do not have permission to view this page.");
//         window.location.href = "index.php"; // Redirect unauthorized users
//     }
// }

// Logout function
// function logout() {
//     localStorage.removeItem("userRole"); // Remove session
//     alert("Logged out successfully.");
//     window.location.href = "login.php"; // Redirect to login page
// }

// ===========================
// ✅ NAVIGATION BAR UPDATES
// ===========================

// function updateNavbar() {
//     let userRole = localStorage.getItem("userRole");

//     if (userRole === "student") {
//         document.getElementById("studentDashboardLink").style.display = "block";
//         document.getElementById("librarianDashboardLink").style.display = "none";
//     } else if (userRole === "librarian") {
//         document.getElementById("studentDashboardLink").style.display = "none";
//         document.getElementById("librarianDashboardLink").style.display = "block";
//     } else {
//         document.getElementById("studentDashboardLink").style.display = "none";
//         document.getElementById("librarianDashboardLink").style.display = "none";
//     }

//     if (userRole) {
//         document.getElementById("authLink").style.display = "none";
//         document.getElementById("logoutLink").style.display = "block";
//     } else {
//         document.getElementById("authLink").style.display = "block";
//         document.getElementById("logoutLink").style.display = "none";
//     }
// }

// ===========================
// ✅ LIBRARY BOOK FUNCTIONS (For Librarian)
// ===========================

// let books = [
//     { title: "Introduction to JavaScript", author: "John Doe", available: true },
//     { title: "Web Development Basics", author: "Jane Smith", available: false }
// ];

// function loadBooks() {
//     let table = document.getElementById("bookTable");
//     if (!table) return;

//     table.innerHTML = `
//         <tr>
//             <th>Book Title</th>
//             <th>Author</th>
//             <th>Availability</th>
//             <th>Action</th>
//         </tr>`;

//     books.forEach((book, index) => {
//         let row = table.insertRow(-1);
//         row.insertCell(0).innerText = book.title;
//         row.insertCell(1).innerText = book.author;
//         row.insertCell(2).innerText = book.available ? "Available" : "Not Available";

//         let actionCell = row.insertCell(3);
//         let removeBtn = document.createElement("button");
//         removeBtn.innerText = "Remove";
//         removeBtn.className = "remove-btn";
//         removeBtn.onclick = function() { removeBook(index); };
//         actionCell.appendChild(removeBtn);
//     });
// }

// function addBook(event) {
//     event.preventDefault();

//     let title = document.getElementById("bookTitle").value;
//     let author = document.getElementById("bookAuthor").value;

//     if (title.trim() === "" || author.trim() === "") {
//         alert("Please enter book title and author.");
//         return;
//     }

//     books.push({ title: title, author: author, available: true });
//     document.getElementById("bookTitle").value = "";
//     document.getElementById("bookAuthor").value = "";
//     loadBooks();
// }

// function removeBook(index) {
//     if (confirm(`Are you sure you want to remove "${books[index].title}"?`)) {
//         books.splice(index, 1);
//         loadBooks();
//     }
// }

// ===========================
// // ===========================
// ✅ STUDENT BORROW & RETURN BOOK SYSTEM (With Due Date Alerts)
// ===========================

// let borrowedBooks = [];

// function requestBook(event) {
//     event.preventDefault();

//     let bookTitle = document.getElementById("requestBookTitle").value;
//     if (bookTitle.trim() === "") {
//         alert("Please enter a book title.");
//         return;
//     }

//     // Generate a due date (7 days from today)
//     let today = new Date();
//     let dueDate = new Date();
//     dueDate.setDate(today.getDate() + 7); // Due in 7 days
//     let dueDateStr = dueDate.toISOString().split("T")[0]; // Format YYYY-MM-DD

//     borrowedBooks.push({ title: bookTitle, dueDate: dueDateStr });

//     document.getElementById("requestBookTitle").value = "";
//     loadBorrowedBooks();
// }

// function loadBorrowedBooks() {
//     let table = document.getElementById("borrowedBooksTable");
//     if (!table) return;

//     table.innerHTML = `
//         <tr>
//             <th>Book Title</th>
//             <th>Due Date</th>
//             <th>Action</th>
//         </tr>`;

//     let hasOverdueBooks = false;
//     let today = new Date().toISOString().split("T")[0]; // Get today's date in YYYY-MM-DD format

//     borrowedBooks.forEach((book, index) => {
//         let row = table.insertRow(-1);
//         row.insertCell(0).innerText = book.title;

//         let dueDateCell = row.insertCell(1);
//         dueDateCell.innerText = book.dueDate;

//         if (book.dueDate < today) {
//             dueDateCell.style.color = "red"; // Highlight overdue books in red
//             hasOverdueBooks = true;
//         }

//         let returnCell = row.insertCell(2);
//         let returnBtn = document.createElement("button");
//         returnBtn.innerText = "Return";
//         returnBtn.onclick = function() { returnBook(index); };
//         returnCell.appendChild(returnBtn);
//     });

//     // Show overdue alert if any books are overdue
//     if (hasOverdueBooks) {
//         alert("⚠ You have overdue books! Please return them as soon as possible.");
//     }
// }

// function returnBook(index) {
//     alert(`Returning: ${borrowedBooks[index].title}`);
//     borrowedBooks.splice(index, 1);
//     loadBorrowedBooks();
// }


// ===========================
// ✅ PAGE LOAD HANDLING
// ===========================

// window.onload = function() {
//     checkLogin();
//     updateNavbar();

//     let currentPage = window.location.pathname.split("/").pop();
//     if (currentPage === "student_dashboard.php") {
//         checkAccess("student");
//         loadBorrowedBooks();
//     } else if (currentPage === "librarian_dashboard.php") {
//         checkAccess("librarian");
//         loadBooks();
//     }
// };
