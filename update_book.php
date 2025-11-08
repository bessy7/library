<?php
include 'conn.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
    } else {
        die("Book not found.");
    }
} else {
    die("Book ID not specified.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Book - Library Management</title>
</head>
<body>
    <div class="update-container">
        <h2>Update Book Details</h2>
        <form action="update_book_process.php?id=<?php echo $id; ?>" method="POST">
            <label for="bookTitle">Book Title</label>
            <input type="text" name="bookTitle" id="bookTitle" value="<?php echo htmlspecialchars($row['title']); ?>" required>

            <label for="bookAuthor">Author</label>
            <input type="text" name="bookAuthor" id="bookAuthor" value="<?php echo htmlspecialchars($row['author']); ?>" required>

            <label for="bookPrice">Price per Day ($)</label>
            <input type="number" name="bookPrice" id="bookPrice" value="<?php echo htmlspecialchars($row['price']); ?>" required>

            <label for="bookISBN">ISBN</label>
            <input type="text" name="bookISBN" id="bookISBN" value="<?php echo htmlspecialchars($row['isbn']); ?>" required>

            <label for="dateAdded">Date Added</label>
            <input type="date" name="dateAdded" id="dateAdded" value="<?php echo htmlspecialchars($row['date_added']); ?>" required>

            <div class="form-actions">
                <input type="submit" name="update" value="Update">
                <a href="admin.php">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>