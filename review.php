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

// Handle review form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $review = $_POST['w3review'];
    $rating = $_POST['rating'];

    $sql = "INSERT INTO reviews (name, review, rating, created_at) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $name, $review, $rating);

    if ($stmt->execute()) {
        echo "<script>alert('Your review has been submitted!');</script>";
    } else {
        echo "<script>alert('There was an error submitting your review.');</script>";
    }

    $stmt->close();
}

// Fetch all reviews
$sql = "SELECT * FROM reviews ORDER BY created_at DESC";
$result = $conn->query($sql);

$reviews = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Car-Rental System</title>
      <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- jsPDF library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <!-- Bootstrap link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom CSS -->
</head>
<style>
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
</style>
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
    <div class="">
        <div class="container mt-5">
            <h5 align="center" class="text-primary mb-4">Add Your Review</h5>
            <div class="row">
                <div class="col-sm-6">
                    <form method="POST" class="p-4 p-md-5 bg-light border rounded-3">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name:</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="w3review" class="form-label">Review:</label>
                            <textarea class="form-control" id="w3review" name="w3review" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="rating" class="form-label">Rating:</label>
                            <select class="form-select" id="rating" name="rating" required>
                                <option value="0">0</option>
                                <option value="5">5</option>
                                <option value="4">4</option>
                                <option value="3">3</option>
                                <option value="2">2</option>
                                <option value="1">1</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Submit Review</button>
                    </form>
                </div>
                <div class="col-sm-6 p-5">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">What Our Customers Say</h5>
                            <p class="card-text">"I had a fantastic experience renting a car from this service. The vehicle was in great condition, and the booking process was simple and easy. Highly recommended!" - John D.</p>
                            <p class="card-text">"Excellent customer service and fast response times. The rental process was smooth, and the prices were very competitive." - Sarah K.</p>
                        </div>
                    </div>
                </div>
                
            </div>
            <hr>
            <h5 align="center" class="text-primary mb-4">Customer Reviews</h5>
            <div class="row row-cols-1 row-cols-md-2 g-4">
                <?php foreach ($reviews as $review): ?>
                    <div class="col">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">Review by: <span class="text-danger"><?= htmlspecialchars($review['name']) ?></span></h6>
                                <p class="card-text"><?= htmlspecialchars($review['review']) ?></p>
                                <p class="text-muted">Rating: <?= htmlspecialchars($review['rating']) ?>/5</p>
                                <p class="text-muted">Date: <?= htmlspecialchars($review['created_at']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <br/>
    <br/>
     <!-- footer -->
     <footer class="hello">
            <div class="d-flex container  p-5 text-white">
                <div class="w-50 text-muted fw-bold">
                    <h5 class="text-dark fw-bold">About Us</h5>
                    <br />
                    <br />
                    <p class="w-75">We offer the best car rental services with a wide range of vehicles to suit your needs. Our mission is to provide top-quality service and ensure customer satisfaction.</p>
                </div>
                <div class="w-25">
                    <h5 class="text-dark fw-bold ">Contact Us</h5>
                    <br />
                    <p class="text-muted fw-bold">Email:info@carrental.com</p>
                    <p class="text-muted fw-bold">Phone: +1 123 456 7890</p>
                    <p class="text-muted fw-bold">Address:Ts</p>
                </div>
                <div class="w-25">
                    <h5 class="text-dark fw-bold ">Follow Us</h5>
                    <div class="social-icons ">
                        <a href="https://facebook.com" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook text-primary"></i></a><br /><br />
                        <a href="https://twitter.com" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter text-primary"></i></a><br /><br />
                        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram" style="color: #ff0033;"></i></a><br /><br />
                        <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>

        </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<style>
    /* General styling */
body {
    font-family: Arial, sans-serif;
    font-size: 14px;
    background-color: #f8f9fa;
    color: #212529;
}

nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background: linear-gradient(135deg, #6c63ff, #3f3d56);
}

nav div:first-child {
    font-size: 20px;
    color: #ffffff;
    font-weight: bold;
}

nav ul {
    list-style: none;
    display: flex;
    gap: 15px;
    margin: 0;
    padding: 0;
}

nav ul li {
    display: inline;
}

nav ul li a {
    text-decoration: none;
    color: #ffffff;
    font-weight: 600;
    transition: color 0.3s ease;
}

nav ul li a:hover {
    color: #0056b3;
}
/* General Container Styling */
.container {
    font-family: Arial, sans-serif;
    font-size: 14px;
    color: #333;
}

/* Form Styling */
form {
   
}

form label {
    font-weight: bold;
    color: #555;
}

form .form-control,
form .form-select {
    border: 1px solid #ccc;
    border-radius: 5px;
}

form .btn-primary {
    background-color: #004aad;
    border: none;
    transition: all 0.3s ease-in-out;
}

form .btn-primary:hover {
    background-color: #003380;
    transform: scale(1.05);
}
/* Styling the entire form */
.review-form {
    background-color: #f9f9f9;
    border: 2px solid #ccc;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    max-width: 500px;
    margin: 0 auto;
    transition: all 0.3s ease;
}

/* Adding padding and improving spacing */
.review-form .mb-3 {
    margin-bottom: 20px;
}

.review-form .form-label {
    font-weight: bold;
    font-size: 1.1rem;
    color: #333;
}

/* Styling the input fields */
.form-input {
    padding: 12px;
    font-size: 1rem;
    border-radius: 5px;
    border: 1px solid #ccc;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

/* Add focus effect to inputs */
.form-input:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    outline: none;
}

/* Styling the button */
.submit-btn {
    background-color: #007bff;
    color: white;
    padding: 12px;
    font-size: 1.2rem;
    border: none;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

/* Change button color on hover */
.submit-btn:hover {
    background-color: #0056b3;
    cursor: pointer;
}

/* Adding some additional spacing at the bottom */
.review-form .mb-3:last-child {
    margin-bottom: 0;
}

/* Heading Styling */
h5 {
    font-size: 18px;
    font-weight: bold;
    text-transform: uppercase;
}

.text-primary {
    color: #004aad !important;
}

/* Card Styling for Reviews */
.card {
    border: none;
    border-radius: 10px;
    background-color: #f5f5f5;
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}

.card:hover {
    transform: scale(1.03);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.card-body {
    padding: 20px;
}

.card-title {
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 10px;
}

.card-text {
    font-size: 14px;
    color: #555;
}

.text-muted {
    font-size: 12px;
    color: #777;
}

/* Responsive Layout */
@media (max-width: 768px) {
    .form-control, .form-select {
        font-size: 14px;
    }

    .btn-primary {
        font-size: 14px;
    }

    .card-title {
        font-size: 14px;
    }

    .card-text, .text-muted {
        font-size: 12px;
    }
}


/* Footer styling */
footer {
    background: #343a40;
    color: #fff;
}

footer h5 {
    font-size: 1.25rem;
    margin-bottom: 1rem;
}

footer p {
    line-height: 1.6;
    color: #ccc;
}

footer .social-icons a {
    font-size: 1.5rem;
    color: #ccc;
    margin-right: 1rem;
    transition: color 0.3s;
}

footer .social-icons a:hover {
    color: #f9c74f;
}

.text-muted {
    color: #6c757d !important;
}

</style>