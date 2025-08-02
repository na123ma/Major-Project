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

// Check if the admin is logged in (Assuming the admin is logged in with a specific session key)
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$adminId = $_SESSION['admin_id'];

// Handle message submission from admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_message'], $_POST['user_id'])) {
    $userId = $_POST['user_id'];
    $adminMessage = $_POST['admin_message'];

    $sql = "INSERT INTO messages (user_id, admin_id, message) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $userId, $adminId, $adminMessage);
    if ($stmt->execute()) {
        echo "<script>alert('Message sent successfully!');</script>";
    } else {
        echo "<script>alert('Failed to send message. Please try again.');</script>";
    }
    $stmt->close();
}

// Fetch all messages from users for admin
$sql = "SELECT m.message, m.created_at, u.name AS user_name, u.id AS user_id
        FROM messages m
        JOIN users u ON m.user_id = u.id
        WHERE m.admin_id = ?
        ORDER BY m.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $adminId);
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
    <title>Admin Chat with Users</title>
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
            <li><a href="admin_chat.php">Admin Chat</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4 text-center" style="color:orangered;">Admin Chat with Users</h2>
    
    <!-- Display chat messages from users -->
    <div class="chat-box" style="height: 300px; overflow-y: scroll; border: 1px solid #ccc; padding: 10px;">
        <?php foreach ($messages as $msg): ?>
            <div class="message">
                <strong>User: <?= htmlspecialchars($msg['user_name']) ?>:</strong>
                <p><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                <small class="text-muted"><?= $msg['created_at'] ?></small>
            </div>
            <hr>
        <?php endforeach; ?>
    </div>

    <!-- Admin Response Form -->
    <form method="POST" class="mt-3">
        <div class="form-group">
            <label for="user_id">Select User:</label>
            <select name="user_id" id="user_id" class="form-control" required>
                <!-- Fetch users dynamically from the users table -->
                <?php
                $conn = new mysqli($servername, $username, $password, $dbname);
                $result = $conn->query("SELECT id, name FROM users");
                while ($user = $result->fetch_assoc()) {
                    echo "<option value='{$user['id']}'> {$user['name']} </option>";
                }
                ?>
            </select>
        </div>
        <div class="input-group mt-3">
            <textarea name="admin_message" class="form-control" placeholder="Type your message here" required></textarea>
            <button type="submit" class="btn btn-primary">Send Reply</button>
        </div>
    </form>
</div>

</body>
</html>
