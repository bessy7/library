<?php
include "conn.php"; // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isbn = mysqli_real_escape_string($conn, $_POST['bookISBN']);
    $title = mysqli_real_escape_string($conn, $_POST['bookTitle']);
    $author = mysqli_real_escape_string($conn, $_POST['bookAuthor']);
    $price = mysqli_real_escape_string($conn, $_POST['bookPrice']);
    $date_added = mysqli_real_escape_string($conn, $_POST['dateAdded']);

    // Insert into the database
    $sql = "INSERT INTO books (isbn, title, author, price, date_added) VALUES ('$isbn', '$title', '$author', '$price', '$date_added')";
    
    if (mysqli_query($conn, $sql)) {
        // Redirect to the dashboard after successful addition
        header("Location: admin.php?success=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>