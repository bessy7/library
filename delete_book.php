<?php
include 'conn.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ensure the ID is an integer
    $sql = "DELETE FROM books WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php"); // Redirect back to the admin dashboard
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "No book ID specified.";
}

mysqli_close($conn);
?>