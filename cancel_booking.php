<?php
session_start(); // Start the session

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

// Check if booking ID is provided
if (isset($_POST['booking_id'])) {
    $bookingId = intval($_POST['booking_id']);
    $userId = $_SESSION['user_id'];

    // Update the booking status to 'Cancelled'
    $sql = "UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $bookingId, $userId);

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Booking cancelled successfully.";
    } else {
        $_SESSION['error_msg'] = "Failed to cancel the booking. Please try again.";
    }

    $stmt->close();
}

$conn->close();

// Redirect back to the booking history page
header("Location: user_history.php");
exit;
?>
