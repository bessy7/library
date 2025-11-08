<?php
session_start();
if(!isset($_SESSION['email'])) {
  header("Location: login.php");
  echo "You are not authorized to access this page";
}
?>
<?php
include "conn.php"; // Include database connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Library Management</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <header>
        <h1>Library Management Admin Dashboard</h1>
    </header>

    <nav>
        <a href="admin.php">Dashboard</a>
        <a href="#manage-books">Manage Books</a>
        <a href="logout.php">Logout</a>
    </nav>

    <div class="container">
        <section id="dashboard">
            <h2>Dashboard Overview</h2>
            <div class="dashboard">
                <div class="card">
                    <h3>Total Books</h3>
                    <p>
                        <?php
                        $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM books");
                        $data = mysqli_fetch_assoc($result);
                        echo $data['total'];
                        ?>
                    </p>
                </div>
                <div class="card">
                    <h3>Available</h3>
                    <p>
                        <?php
                        // Assuming all books are available as there's no status column
                        $result = mysqli_query($conn, "SELECT COUNT(*) AS available FROM books");
                        $data = mysqli_fetch_assoc($result);
                        echo $data['available'];
                        ?>
                    </p>
                </div>
                <div class="card">
                    <h3>Checked Out</h3>
                    <p>
                        <?php
                        // Assuming no books are tracked as checked out
                        // If you have a separate mechanism, adjust the query accordingly
                        $checkedOutCount = 0; // Change this if you implement a checkout system
                        echo $checkedOutCount;
                        ?>
                    </p>
                </div>
            </div>
            <button onclick="document.getElementById('addBookForm').style.display='block';">+ Add Book</button>
        </section>

        <section id="manage-books">
            <h2>Manage Books</h2>
            <input type="text" placeholder="Search books by title or author..." style="width: 100%; padding: 10px; margin-bottom: 10px;">
            <table>
                <thead>
                    <tr>
                        <th>ISBN</th>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Price/Day</th>
                        <th>Date Added</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT * FROM books";
                    $result = mysqli_query($conn, $sql);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['isbn']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['author']) . "</td>";
                            echo "<td>$" . htmlspecialchars($row['price']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['date_added']) . "</td>";
                            echo "<td>
                                    <a href='delete_book.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'><button>Delete</button></a>
                                    <a href='update_book.php?id=" . $row['id'] . "'><button>Edit</button></a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>No books found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>

        <div class="add-book-form" id="addBookForm" style="display:none; margin-top: 20px;">
            <h2>Add New Book</h2>
            <form action="add_book.php" method="POST">
                <div>
                    <label for="bookISBN">ISBN</label>
                    <input type="text" id="bookISBN" name="bookISBN" required>
                </div>
                <div>
                    <label for="bookTitle">Book Title</label>
                    <input type="text" id="bookTitle" name="bookTitle" required>
                </div>
                <div>
                    <label for="bookAuthor">Author</label>
                    <input type="text" id="bookAuthor" name="bookAuthor" required>
                </div>
                <div>
                    <label for="bookPrice">Price per Day ($)</label>
                    <input type="number" id="bookPrice" name="bookPrice" required>
                </div>
                <div>
                    <label for="dateAdded">Date Added</label>
                    <input type="date" id="dateAdded" name="dateAdded" required>
                </div>
                <div>
                    <button type="submit">Add Book</button>
                    <button type="button" onclick="document.getElementById('addBookForm').style.display='none';">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Library Management System. All Rights Reserved.</p>
    </footer>
</body>
</html>