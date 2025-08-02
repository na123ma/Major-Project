<?php
session_start();

// Check if the user is logged in as admin
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Establish database connection
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "car_rental";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch user details from the database
$sql = "SELECT * FROM rental_registrations";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container py-4">
    <div class="text-end mb-3">
        <a href="admin_dashboard.php" class="btn btn-primary" style="font-size: 14px;">Back to Dashboard</a>
        <a href="admin_login.php" class="btn btn-danger" style="font-size: 14px;">Logout</a>
    </div>
    <h3 style="color:orangered" class="text-center mb-4">Manage Users</h3>

    <input type="text" id="searchInput" class="form-control mb-3 w-50 mx-auto" placeholder="Search users..." />

    <div class="text-center mb-4">
        <button id="generateReport" class="btn btn-success" style="font-size: 14px;">Generate PDF Report</button>
    </div>

    <div id="userCards" class="d-flex flex-wrap gap-3 justify-content-center">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="card col-md-4" style="min-width: 300px; max-width: 300px;">';
                echo '<div class="card-header">' . htmlspecialchars($row['username']) . '</div>';
                echo '<div class="card-body">';
                echo '<p><strong>User ID:</strong> ' . htmlspecialchars($row['user_id']) . '</p>';
                echo '<p><strong>Phone:</strong> ' . htmlspecialchars($row['phone']) . '</p>';
                echo '<p><strong>Email:</strong> ' . htmlspecialchars($row['email']) . '</p>';
                echo '<a href="edit_user.php?user_id=' . $row['user_id'] . '" class="btn btn-warning btn-sm">Edit</a>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo "<p class='no-users'>No users found</p>";
        }
        ?>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
    // Search filter for user cards
    document.getElementById("searchInput").addEventListener("keyup", function () {
        const input = this.value.toUpperCase();
        const userCards = document.getElementById("userCards");
        const cards = userCards.getElementsByClassName("card");

        for (let i = 0; i < cards.length; i++) {
            const username = cards[i].getElementsByClassName("card-header")[0].innerText;
            if (username.toUpperCase().indexOf(input) > -1) {
                cards[i].style.display = "";
            } else {
                cards[i].style.display = "none";
            }
        }
    });

    // PDF report generation
    const { jsPDF } = window.jspdf;

    document.getElementById('generateReport').addEventListener('click', () => {
        const userCards = document.getElementById('userCards');

        // Only capture visible cards (those not hidden by search)
        html2canvas(userCards, { scale: 2, useCORS: true }).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const pdf = new jsPDF({
                orientation: 'portrait',
                unit: 'pt',
                format: 'a4'
            });

            const pageWidth = pdf.internal.pageSize.getWidth();
            const imgProps = pdf.getImageProperties(imgData);
            const pdfWidth = pageWidth - 40;
            const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

            pdf.addImage(imgData, 'PNG', 20, 20, pdfWidth, pdfHeight);
            pdf.save('User_Report.pdf');
        });
    });
</script>
</body>
</html>







<style>
      body {
  
    color: #f0f0f0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 14px;
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-top: 50px;
}

.container {
    max-width: 960px;
    width: 100%;
    padding: 20px;
  
    border-radius: 15px;

    backdrop-filter: blur(10px);
    animation: fadeInUp 0.8s ease forwards;
}

h3 {
    text-align: center;
    color: #ffa726; /* Warm orange */
    font-weight: 700;
    margin-bottom: 30px;
    text-shadow: 0 2px 6px rgba(0,0,0,0.3);
    letter-spacing: 1px;
}

.text-end a.btn {
    border-radius: 25px;
    padding: 8px 18px;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.text-end a.btn-primary {
    background-color: #42a5f5;
    border: none;
    color: white;
}

.text-end a.btn-primary:hover {
    background-color: #64b5f6;
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(66, 165, 245, 0.6);
}

.text-end a.btn-danger {
    background-color: #ef5350;
    border: none;
    color: white;
}

.text-end a.btn-danger:hover {
    background-color: #ef9a9a;
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(239, 83, 80, 0.6);
}

#searchInput {
    display: block;
    margin: 0 auto 30px auto;
    width: 50%;
    padding: 12px 20px;
    border-radius: 30px;
    border: 2px solid #ffa726;
    font-size: 14px;
    color: #333;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

#searchInput:focus {
    outline: none;
    border-color: #ffb74d;
    box-shadow: 0 0 8px #ffb74d;
}

#userCards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

.card {
    background: #ffffff;
    color: #333;
    width: 300px;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: default;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 14px 40px rgba(0,0,0,0.3);
}

.card-header {
    background: linear-gradient(90deg, #ff8a65, #ff7043);
    color: #fff;
    font-size: 18px;
    font-weight: 700;
    padding: 16px 20px;
    border-radius: 15px 15px 0 0;
    text-shadow: 0 2px 4px rgba(0,0,0,0.25);
}

.card-body {
    padding: 20px;
    font-size: 14px;
    color: #555;
    flex-grow: 1;
}

.card-body p {
    margin-bottom: 12px;
}

.card-body strong {
    color: #ff7043;
}

.card-body a.btn-warning {
    background-color: #ffa726;
    border: none;
    color: #fff;
    border-radius: 25px;
    padding: 8px 16px;
    font-weight: 600;
    font-size: 14px;
    box-shadow: 0 4px 12px rgba(255, 167, 38, 0.4);
    transition: all 0.3s ease;
    display: inline-block;
}

.card-body a.btn-warning:hover {
    background-color: #ffb74d;
    box-shadow: 0 6px 18px rgba(255, 183, 77, 0.6);
    transform: scale(1.1);
}

.no-users {
    text-align: center;
    font-size: 16px;
    color: #ffcc80;
    font-weight: 600;
    margin-top: 40px;
    text-shadow: 0 1px 2px rgba(0,0,0,0.3);
}

/* Animations */
@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(20px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

    </style>