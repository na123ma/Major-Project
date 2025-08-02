<?php
session_start();

// Database connection
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "car_rental";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Handle message submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $message = $_POST['message'];

    $sql = "INSERT INTO messages (user_id, admin_id, message) VALUES (?, 1, ?)"; // Assuming admin_id = 1
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $userId, $message);
    if ($stmt->execute()) {
        echo "<script>alert('Message sent successfully!');</script>";
    } else {
        echo "<script>alert('Failed to send message. Please try again.');</script>";
    }
    $stmt->close();
}

// Fetch all messages for the logged-in user
$sql = "SELECT m.message, m.created_at, u.name AS sender_name
        FROM messages m
        JOIN users u ON m.user_id = u.id
        WHERE m.user_id = ? OR m.admin_id = 1
        ORDER BY m.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$messages = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav>
    <div>Online Car-Rental System</div>
    <div>
        <ul>
            <li><a href="./index.php">Home</a></li>
            <li><a href="./learn.php">Description</a></li>
            <li><a href="./catlist.php">Car List</a></li>
            <li><a href="./review.php">Reviews</a></li>
            <li><a href="user_history.php">My History</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4 text-center" style="color:orangered;">Chat with Admin</h2>
    
    <!-- Display chat messages -->
    <div class="chat-box" style="height: 300px; overflow-y: scroll; border: 1px solid #ccc; padding: 10px;">
        <?php foreach ($messages as $msg): ?>
            <div class="message">
                <strong><?= htmlspecialchars($msg['sender_name']) ?>:</strong>
                <p><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                <small class="text-muted"><?= $msg['created_at'] ?></small>
            </div>
            <hr>
        <?php endforeach; ?>
    </div>

    <!-- Send message form -->
    <form method="POST" class="mt-3">
        <div class="input-group">
            <textarea name="message" class="form-control" placeholder="Type your message" required></textarea>
            <button type="submit" class="btn btn-primary">Send</button>
        </div>
    </form>
</div>

</body>
</html>
