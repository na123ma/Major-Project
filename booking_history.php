<?php
session_start();

// Check if the user is logged in as admin
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "car_rental";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the email parameter from the URL
$email = isset($_GET['email']) ? $_GET['email'] : '';

// Retrieve bookings for the selected email from the database
$sql = "SELECT * FROM bookings WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body{
        font-size: 14px;
    }
</style>
<body>
    <div class="container mt-5">
        <div class="text-end mb-3">
            <a href="view_bookings.php" class="btn btn-primary">Back to Bookings</a>
        </div>
        <h2 class="text-center" style="color:orangered">Booking History for <?php echo htmlspecialchars($email); ?></h2>
        <h2 style="color:orangered"><center>Online Car Rental Platform</center></h2>
        <h5 style="color:orangered"><center>Survay.No172<br>KBHP,NagarSociety Hydrabad<br>(1845)158756</center></h5>
        <h6 style="color:orangered"><center>Onlinecarrental172@gmail.com</center></h6>
        <h6><?php echo "Date: " . date("Y/m/d") . "<br>";?></h6>
        <h6><?php
// Set timezone to Indian Standard Time
date_default_timezone_set('Asia/Kolkata');

// Display current time in 24-hour format
echo"Time: " . date("H:i:s");
?></h6>

        <table class="table table-hover table-bordered">
            <thead style="color:purple" class="text-center">
                <tr>
                    <th style="color:purple">ID</th>
                    <th style="color:purple">Car ID</th>
                    <th style="color:purple">Name</th>
                    <th style="color:purple">Email</th>
                    <th style="color:purple">Phone</th>
                    <th style="color:purple">Address</th>
                    <th style="color:purple">Booking Date</th>
                    <th style="color:purple">Return Date</th>
                    <th style="color:purple">Amount</th>
                    <th style="color:purple">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["car_id"] . "</td>";
                        echo "<td>" . $row["name"] . "</td>";
                        echo "<td>" . $row["email"] . "</td>";
                        echo "<td>" . $row["phone"] . "</td>";
                        echo "<td>" . $row["address"] . "</td>";
                        echo "<td>" . $row["booking_date"] . "</td>";
                        echo "<td>" . $row["return_date"] . "</td>";
                        echo "<td>" . $row["amount"] . "</td>";
                        echo "<td>" . $row["status"] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='10'>No bookings found for this user</td></tr>";
                }
                ?>
            </tbody>
        </table>
         <button onClick="window.print()" class="btn">Print</button>
         <center>Thanks for Booking <?php echo htmlspecialchars($email); ?></center>
         <center>Visit Once again@online car Rental Platform</center>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
