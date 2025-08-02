<?php
session_start();
require_once __DIR__ . '/vendor/autoload.php'; // mPDF autoload

use Mpdf\Mpdf;

$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "car_rental";

// Connect to the database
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

// Cancel booking or generate PDF (Server-side)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cancel_booking_id'])) {
        $bookingId = intval($_POST['cancel_booking_id']);
        $sql = "UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $bookingId, $userId);
        if ($stmt->execute()) {
            echo "<script>alert('Booking cancelled successfully! Money will be refunded to your account in 24 hours');</script>";
        } else {
            echo "<script>alert('Failed to cancel booking. Please try again.');</script>";
        }
        $stmt->close();
    }
}

// Fetch all bookings for the logged-in user
$sql = "SELECT b.id, c.name AS car_name, b.booking_date, b.return_date, b.amount, b.status
        FROM bookings b
        JOIN cars c ON b.car_id = c.id
        WHERE b.user_id = ?
        ORDER BY b.booking_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Booking History</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
       
      body {
    background-color: #f4f6f8; /* Light grey background */
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    color: #333; /* Dark grey text */
}
:root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #4895ef;
            --danger-color: #f72585;
            --success-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }
  /* Navbar */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        nav div:first-child {
            font-size: 20px;
            color: #ffffff;
            font-weight: bold;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
            margin: 0;
            padding: 0;
        }

        nav ul li {
            display: inline;
        }

        nav ul li a {
            text-decoration: none;
            color: #ffffff;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 12px;
            border-radius: 5px;
        }

        nav ul li a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
.container {
    max-width: 1200px;
    margin: 30px auto 50px;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

h2.text-center.mb-4.text-orange {
    color: #ff8c00; /* Vibrant orange */
    text-align: center;
    margin-bottom: 30px;
    font-weight: 600;
}

.table-responsive {
    overflow-x: auto;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    background-color: #fff;
    box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
    border-radius: 4px;
}

.table th,
.table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.table th {
    background-color: #343a40; /* Dark background for header */
    color: white;
    font-weight: 500;
}

.table tbody tr:nth-child(even) {
    background-color: #f9f9f9; /* Light grey for even rows */
}

.table tbody tr:hover {
    background-color: #f0f0f0; /* Slightly darker on hover */
}

.badge {
    font-size: 0.9rem;
    padding: 0.6em 0.8em;
    border-radius: 5px;
    font-weight: 400;
}

.badge.bg-danger {
    background-color: #dc3545 !important; /* Bootstrap danger */
    color: white;
}

.badge.bg-success {
    background-color: #28a745 !important; /* Bootstrap success */
    color: white;
}

.badge.bg-warning {
    background-color: #ffc107 !important; /* Bootstrap warning */
    color: #212529;
}

.btn-sm {
    padding: 0.3rem 0.7rem;
    font-size: 0.8rem;
    border-radius: 4px;
}

.btn-primary {
    background-color: #007bff; /* Bootstrap primary */
    color: white;
    border: none;
    transition: background-color 0.3s ease;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-danger {
    background-color: #dc3545; /* Bootstrap danger */
    color: white;
    border: none;
    transition: background-color 0.3s ease;
}

.btn-danger:hover {
    background-color: #c82333;
}

.btn-success {
    background-color: #28a745; /* Bootstrap success */
    color: white;
    border: none;
    transition: background-color 0.3s ease;
}

.btn-success:hover {
    background-color: #1e7e34;
}

.btn-info {
    background-color: #17a2b8; /* Bootstrap info */
    color: white;
    border: none;
    transition: background-color 0.3s ease;
}

.btn-info:hover {
    background-color: #117a8b;
}

.text-orange {
    color: #ff8c00;
}

.action-buttons {
    white-space: nowrap;
}

#reportContainer {
    display: none;
    margin-top: 30px;
    padding: 25px;
    border: 1px solid #ddd;
    background-color: #fff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
    border-radius: 6px;
}

#reportContainer h3 {
    color: #343a40;
    margin-bottom: 20px;
    font-weight: 500;
    text-align: center;
}

#reportContainer table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background-color: #fff;
    border-radius: 4px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

#reportContainer th,
#reportContainer td {
    border: 1px solid #eee;
    padding: 10px 12px;
    text-align: left;
}

#reportContainer th {
    background-color: #f8f9fa;
    font-weight: 500;
}

#reportContainer tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

#reportContainer tbody tr:hover {
    background-color: #f0f0f0;
}

#reportContainer #downloadReportBtn {
    margin-top: 20px;
    display: block;
    width: fit-content;
    margin-left: auto;
    margin-right: auto;
}

.alert.alert-info.text-center {
    background-color: #e7f3ff;
    color: #0c5460;
    padding: 15px;
    border: 1px solid #bee5eb;
    border-radius: 4px;
    margin-top: 20px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
        margin-top: 20px;
        margin-bottom: 30px;
    }

    .table-responsive {
        border: 1px solid #ddd;
        border-radius: 4px;
        margin-bottom: 20px;
    }

    .table th,
    .table td {
        white-space: nowrap;
        font-size: 0.9rem;
        padding: 10px;
    }

    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .btn-sm {
        width: 100%;
    }

    #reportContainer {
        padding: 15px;
        margin-top: 20px;
    }

    #reportContainer th,
    #reportContainer td {
        font-size: 0.9rem;
        padding: 8px;
    }
}

@media (max-width: 576px) {
    .table th,
    .table td {
        font-size: 0.8rem;
        padding: 8px;
    }

    #reportContainer th,
    #reportContainer td {
        font-size: 0.8rem;
        padding: 6px;
    }
}
    </style>
</head>
<body>
     <nav>
        <div>Online Car-Rental System</div>
        <div>
            <ul>
                <li><a href="./index.php"><i class="fas fa-home me-1"></i> Home</a></li>
                <li><a href="./profile.php"><i class="fas fa-user me-1"></i> Profile</a></li>
                <li><a href="./learn.php"><i class="fas fa-info-circle me-1"></i> Description</a></li>
                <li><a href="./catlist.php"><i class="fas fa-car me-1"></i> Car List</a></li>
                <li><a href="./review.php"><i class="fas fa-star me-1"></i> Reviews</a></li>
                <li><a href="./user_history.php"><i class="fas fa-history me-1"></i> My History</a></li>
                <li><a href="./logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a></li>
            </ul>
        </div>
    </nav>
<div class="container">
    <h2 class="text-center mb-4 text-orange"><i class="fas fa-history me-2"></i>My Booking History</h2>

    <?php if (!empty($bookings)): ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Booking ID</th>
                    <th>Car</th>
                    <th>Booking Date</th>
                    <th>Return Date</th>
                    <th>Amount (Rs)</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="bookingsTableBody">
                <?php foreach ($bookings as $booking): ?>
                <tr data-booking='<?= json_encode($booking) ?>'>
                    <td><?= htmlspecialchars($booking['id']) ?></td>
                    <td><?= htmlspecialchars($booking['car_name']) ?></td>
                    <td><?= htmlspecialchars($booking['booking_date']) ?></td>
                    <td><?= htmlspecialchars($booking['return_date']) ?></td>
                    <td><strong><?= htmlspecialchars($booking['amount']) ?></strong></td>
                    <td>
                        <span class="badge bg-<?=
                            $booking['status'] === 'Cancelled' ? 'danger' :
                            ($booking['status'] === 'Paid' ? 'success' : 'warning')
                        ?>">
                            <?= htmlspecialchars($booking['status']) ?>
                        </span>
                    </td>
                    <td class="action-buttons">
                        <?php if ($booking['status'] === 'Paid'): ?>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="cancel_booking_id" value="<?= $booking['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm me-1" title="Cancel Booking">
                                    <i class="fas fa-times-circle"></i> Cancel
                                </button>
                            </form>
                        <?php endif; ?>

                        <button class="btn btn-primary btn-sm" onclick="generateClientPDF(<?= $booking['id'] ?>)" title="Download PDF">
                            <i class="fas fa-file-pdf"></i> Download PDF
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="reportContainer">
        <h3><i class="fas fa-file-alt me-2"></i>Booking Report</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Car</th>
                    <th>Booking Date</th>
                    <th>Return Date</th>
                    <th>Amount (Rs)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="reportTableBody">
                </tbody>
        </table>
        <button id="downloadReportBtn" class="btn btn-success"><i class="fas fa-download me-2"></i>Download Report (CSV)</button>
    </div>

    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>No bookings found.
        </div>
    <?php endif; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function generateClientPDF(id) {
    const element = document.querySelector(`tr[data-booking*='"id":${id}']`);
    if (!element) {
        alert('Booking data not found.');
        return;
    }
    const bookingData = JSON.parse(element.dataset.booking);

    let content = `
        <h2 style="color:#e67e22;">Booking Details</h2>
        <table style="width:100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #ddd;"><th style="padding:8px; text-align:left;">Booking ID</th><td style="padding:8px;">${bookingData.id}</td></tr>
            <tr style="border-bottom: 1px solid #ddd;"><th style="padding:8px; text-align:left;">Car Name</th><td style="padding:8px;">${bookingData.car_name}</td></tr>
            <tr style="border-bottom: 1px solid #ddd;"><th style="padding:8px; text-align:left;">Booking Date</th><td style="padding:8px;">${bookingData.booking_date}</td></tr>
            <tr style="border-bottom: 1px solid #ddd;"><th style="padding:8px; text-align:left;">Return Date</th><td style="padding:8px;">${bookingData.return_date}</td></tr>
            <tr style="border-bottom: 1px solid #ddd;"><th style="padding:8px; text-align:left;">Total Amount</th><td style="padding:8px;">Rs ${bookingData.amount}</td></tr>
            <tr style="border-bottom: 1px solid #ddd;"><th style="padding:8px; text-align:left;">Status</th><td style="padding:8px;">${bookingData.status}</td></tr>
        </table>
        <p style="margin-top:20px; font-style:italic;">Thank you for booking with us!</p>
    `;

    const opt = {
        margin:      10,
        filename:    'booking_' + id + '.pdf',
        image:       { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, letterRendering: true, useCORS: true },
        jsPDF:       { unit: 'mm', format: 'a4', orientation: 'portrait', compress: true }
    };

    const originalButton = document.querySelector(`button[onclick="generateClientPDF(${id})"]`);
    const originalHTML = originalButton.innerHTML;
    originalButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
    originalButton.disabled = true;

    html2pdf().set(opt).from(content).toPdf().get('pdf').then(function(pdf) {
        const totalPages = pdf.internal.getNumberOfPages();
        for (let i = 1; i <= totalPages; i++) {
            pdf.setPage(i);
            pdf.setFontSize(40);
            pdf.setTextColor(200, 200, 200);
            pdf.text('Car Rental', pdf.internal.pageSize.getWidth() / 2,
                     pdf.internal.pageSize.getHeight() / 2, {angle: 45, align: 'center'});
        }
    }).save().then(function() {
        originalButton.innerHTML = originalHTML;
        originalButton.disabled = false;
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const generateReportBtn = document.getElementById('generateReportBtn');
    const reportContainer = document.getElementById('reportContainer');
    const reportTableBody = document.getElementById('reportTableBody');
    const downloadReportBtn = document.getElementById('downloadReportBtn');
    const bookingsTableBody = document.getElementById('bookingsTableBody');

    if (generateReportBtn && reportContainer && reportTableBody && downloadReportBtn && bookingsTableBody) {
        generateReportBtn.addEventListener('click', function() {
            reportTableBody.innerHTML = '';
            const bookings = Array.from(bookingsTableBody.querySelectorAll('tr[data-booking]')).map(row => JSON.parse(row.dataset.booking));

            if (bookings.length > 0) {
                bookings.forEach(booking => {
                    const row = reportTableBody.insertRow();
                    row.insertCell().textContent = booking.id;
                    row.insertCell().textContent = booking.car_name;
                    row.insertCell().textContent = booking.booking_date;
                    row.insertCell().textContent = booking.return_date;
                    row.insertCell().textContent = booking.amount;
                    row.insertCell().textContent = booking.status;
                });
                reportContainer.style.display = 'block';
            } else {
                alert('No bookings available to generate a report.');
                reportContainer.style.display = 'none';
            }
        });

        downloadReportBtn.addEventListener('click', function() {
            const bookings = Array.from(bookingsTableBody.querySelectorAll('tr[data-booking]')).map(row => JSON.parse(row.dataset.booking));
            if (bookings.length > 0) {
                let csvContent = "Booking ID,Car,Booking Date,Return Date,Amount (Rs),Status\n";
                bookings.forEach(booking => {
                    csvContent += `${booking.id},"${booking.car_name}",${booking.booking_date},${booking.return_date},${booking.amount},${booking.status}\n`;
                });

                const encodedUri = encodeURI("data:text/csv;charset=utf-8," + csvContent);
                const link = document.createElement("a");
                link.setAttribute("href", encodedUri);
                link.setAttribute("download", "booking_report.csv");
                document.body.appendChild(link); // Required for Firefox

                link.click();

                document.body.removeChild(link);
            } else {
                alert('No bookings available to download.');
            }
        });
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
