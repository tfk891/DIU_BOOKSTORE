<!DOCTYPE html>
<html>
<head>
    <title>Add Book - DIU BOOK STORE</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="add-book-form">
        <h2>Add a Book</h2>
        <form action="add_book.php" method="POST">
            <input type="text" name="name" placeholder="Book Name" required>
            <input type="text" name="author" placeholder="Author" required>
            <input type="text" name="category" placeholder="Category" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <button type="submit" name="submit">Submit</button>
        </form>
    </div>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    include 'db.php';
    $name = $_POST['name'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("INSERT INTO books (name, author, category, price, claimed) VALUES (?, ?, ?, ?, 0)");
    $stmt->bind_param("sssd", $name, $author, $category, $price);
    $stmt->execute();
    header("Location: home.php");
    exit();
}
?>