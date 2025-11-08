<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $title = $_POST['bookTitle'];
    $author = $_POST['bookAuthor'];
    $price = $_POST['bookPrice'];
    $isbn = $_POST['bookISBN'];
    $date_added = $_POST['dateAdded'];

    // Update the book details in the database
    $sql = "UPDATE books SET title='$title', author='$author', price='$price', isbn='$isbn', date_added='$date_added' WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php"); // Redirect back to the admin dashboard
        exit();
    } else {
        echo "Error updating book: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}

mysqli_close($conn);
?>