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

// Retrieve bookings from the database
$sql = "SELECT * FROM bookings";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bookings</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="text-end mb-3">
            <a href="admin_dashboard.php" class="btn btn-primary">Back to Dashboard</a>
            <a href="admin_login.php" class="btn btn-danger">Logout</a>
        </div>
        <h2 style="color:orangered" class="text-center">Bookings</h2>
        <div class="input-group mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Search for name or email">
            <button class="btn btn-outline-secondary" type="button" id="searchButton">Search</button>
        </div>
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
            <tbody id="bookingsTableBody">
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["car_id"] . "</td>";
                        echo "<td><a href='booking_history.php?email=" . urlencode($row["email"]) . "'>" . $row["name"] . "</a></td>";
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
                    echo "<tr><td colspan='9'>No bookings found</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <button onClick="window.print()" class="btn">Print</button>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('searchButton').addEventListener('click', function() {
            var searchInput = document.getElementById('searchInput').value.toLowerCase();
            var tableRows = document.getElementById('bookingsTableBody').getElementsByTagName('tr');
            for (var i = 0; i < tableRows.length; i++) {
                var name = tableRows[i].getElementsByTagName('td')[2].innerText.toLowerCase();
                var email = tableRows[i].getElementsByTagName('td')[3].innerText.toLowerCase();
                if (name.includes(searchInput) || email.includes(searchInput)) {
                    tableRows[i].style.display = '';
                } else {
                    tableRows[i].style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>


<style>
        body {
            font-size: 14px;
            background-color: #f8f9fa;
        }

        .container {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 24px;
            font-weight: bold;
            color: #333333;
        }

        .btn-primary,
        .btn-danger {
            border-radius: 20px;
            font-size: 14px;
        }

        table {
            margin-top: 20px;
            border: 1px solid #dee2e6;
        }

        table thead {
            background-color: #343a40;
            color: white;
        }

        table tbody tr:hover {
            background-color: #f1f1f1;
        }

        table td {
            vertical-align: middle;
            text-align: center;
        }

        .input-group {
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            table {
                font-size: 12px;
            }

            .btn {
                font-size: 12px;
                padding: 5px 10px;
            }

            h2 {
                font-size: 20px;
            }
        }
        .btn{
            background:;
            border:1px solid black;
            padding:10px 15px;
        }
    </style>