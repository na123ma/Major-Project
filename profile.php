<?php
session_start();
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "car_rental";

// Establish database connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details from the database
$sql = "SELECT username, phone, email FROM rental_registrations WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
    } else {
        echo "User details not found.";
        exit();
    }
    mysqli_stmt_close($stmt);
} else {
    die("Prepare statement failed: " . mysqli_error($conn));
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User Profile</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- jsPDF library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <style>
        /* --- CSS starts here --- */

        /* Reset */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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

        /* Main heading */
        h2.text-center {
            margin-top: 2rem;
            font-weight: 700;
            color: #f3f4f6;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.3);
        }

        /* Profile Card */
        .card {
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            background-color: #fefefe;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            max-width: 350px;
            margin: 3rem auto 1rem;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }

        .card-header {
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: 1px;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        /* Profile info */
        .card-body p {
            font-size: 1.1rem;
            margin-bottom: 0.8rem;
            color: #4b5563;
        }

        /* Download button */
        #downloadReport {
            display: block;
            max-width: 350px;
            margin: 1rem auto 3rem;
            font-weight: 600;
        }

        /* Footer */
        footer {
            background-color: #1e40af;
            color: #e0e7ff;
            padding: 2rem 3rem;
            margin-top: auto;
            font-size: 0.9rem;
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
        }
        footer h5 {
            font-weight: 700;
            margin-bottom: 1rem;
        }
        footer .container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            width: 100%;
        }
        footer .w-50,
        footer .w-25 {
            min-width: 200px;
        }
        .social-icons a {
            color: #c7d2fe;
            margin-right: 15px;
            font-size: 1.5rem;
            transition: color 0.3s ease;
            text-decoration: none;
        }
        .social-icons a:hover {
            color: #a5b4fc;
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                background-color: #1e40af;
                position: absolute;
                right: 0;
                top: 60px;
                width: 100%;
                display: none; /* You can add a toggle for mobile menu */
            }
            nav ul.show {
                display: flex;
            }
            footer {
                flex-direction: column;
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

    <h2 class="text-center text-dark">Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h2>

    <div class="card">
        <div class="card-header text-dark ">
            <p>Your Profile Details</p>
        </div>
        <div class="card-body">
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        </div>
    </div>

    <button id="downloadReport" class="btn btn-success">Download Profile Report (PDF)</button>

    <footer>
        <div class="container d-flex justify-content-between">
            <div class="w-50">
                <h5>About Us</h5>
                <p>We offer the best car rental services with a wide range of vehicles to suit your needs. Our mission is to provide top-quality service and ensure customer satisfaction.</p>
            </div>
            <div class="w-25">
                <h5>Contact Us</h5>
                <p>Email: info@carrental.com</p>
                <p>Phone: +1 123 456 7890</p>
                <p>Address: Ts</p>
            </div>
            <div class="w-25">
                <h5>Follow Us</h5>
                <div class="social-icons">
                    <a href="https://facebook.com" target="_blank" rel="noopener"><i class="fab fa-facebook"></i>Facebook</a><br />
                    <a href="https://twitter.com" target="_blank" rel="noopener"><i class="fab fa-twitter"></i>Twitter</a><br />
                    <a href="https://instagram.com" target="_blank" rel="noopener"><i class="fab fa-instagram"></i>Instagram</a><br />
                    <a href="https://linkedin.com" target="_blank" rel="noopener"><i class="fab fa-linkedin"></i>LinkedIn</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jsPDF library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        document.getElementById('downloadReport').addEventListener('click', () => {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            const username = "<?php echo addslashes(htmlspecialchars($user['username'])); ?>";
            const phone = "<?php echo addslashes(htmlspecialchars($user['phone'])); ?>";
            const email = "<?php echo addslashes(htmlspecialchars($user['email'])); ?>";

            doc.setFontSize(18);
            doc.text("User Profile Report", 20, 20);

            doc.setFontSize(14);
            doc.text(`Username: ${username}`, 20, 40);
            doc.text(`Phone: ${phone}`, 20, 55);
            doc.text(`Email: ${email}`, 20, 70);

            doc.save("UserProfileReport.pdf");
        });
    </script>
</body>
</html>

