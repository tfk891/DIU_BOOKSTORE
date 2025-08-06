<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'db.php';
    $book_id = $_POST['book_id'];
    $stmt = $conn->prepare("UPDATE books SET claimed = 1 WHERE id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    echo "<script>alert('You have claimed the book successfully!'); window.location.href='home.php';</script>";
}
?>