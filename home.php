<?php
session_start();
include 'db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;
    $_SESSION['phone'] = $phone;

    // Save user info to the database
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $phone);
    $stmt->execute();
}

// Get search value if any
$search = $_GET['search'] ?? '';
$stmt = $conn->prepare("SELECT * FROM books WHERE name LIKE CONCAT('%', ?, '%')");
$stmt->bind_param("s", $search);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>DIU BOOK STORE - Home</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="top-bar">
        <div style="margin-right: auto;">
            <strong>Welcome:</strong> <?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?>
        </div>
        <form method="GET" action="home.php">
            <button type="button" onclick="window.location.href='add_book.php'">Add Book</button>
            <input type="text" name="search" placeholder="Search books..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <div class="book-list">
        <h2>Available Books</h2>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="book-item">
                    <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
                    <p><strong>Author:</strong> <?= htmlspecialchars($row['author']) ?></p>
                    <p><strong>Category:</strong> <?= htmlspecialchars($row['category']) ?></p>
                    <p><strong>Price:</strong> $<?= htmlspecialchars($row['price']) ?></p>
                    <p><strong>Claimed:</strong> <?= $row['claimed'] ? 'Yes' : 'No' ?></p>
                    <?php if (!$row['claimed']): ?>
                        <form action="claim.php" method="POST">
                            <input type="hidden" name="book_id" value="<?= $row['id'] ?>">
                            <button type="submit">Claim</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No books found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
