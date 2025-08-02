<?php
session_start(); // Start the session

$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "car_rental";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$carId = isset($_GET['id']) ? $_GET['id'] : null;
if ($carId === null) {
    die("Car ID is required.");
}

// Get car details
$sql = "SELECT * FROM cars WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $carId);
$stmt->execute();
$result = $stmt->get_result();
$car = $result->fetch_assoc();
$stmt->close();

if (!$car) {
    die("Car not found.");
}

// Handle booking form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        die("You must be logged in to make a booking.");
    }
    $userId = $_SESSION['user_id'];

    $name = $_POST['name']; // Get user's name
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address']; // Get user's address
    $bookingDate = $_POST['bookingDate'];
    $returnDate = $_POST['returnDate'];

    // Calculate the number of days
    $date1 = new DateTime($bookingDate);
    $date2 = new DateTime($returnDate);
    $interval = $date1->diff($date2);
    $days = $interval->days;

    // Calculate the total amount
    $amount = $days * $car['price'];

    // Insert booking into database
    $sql = "INSERT INTO bookings (user_id, car_id, name, email, phone, address, booking_date, return_date, amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("iissssssd", $userId, $carId, $name, $email, $phone, $address, $bookingDate, $returnDate, $amount);

    if ($stmt->execute()) {
        header("Location: " . $_SERVER['PHP_SELF'] . "?id=$carId&status=success&amount=$amount");
        exit;
    } else {
        header("Location: " . $_SERVER['PHP_SELF'] . "?id=$carId&status=error&message=" . urlencode($stmt->error));
        exit;
    }

    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

 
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
    <div id="alert" class="alert alert-dismissible fade show" role="alert" style="display: none;">
        <span id="alert-message"></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <h2 class="mb-4" style="color: orangered;">Car Details</h2>
    <div class="row">
        <div class="col-md-6">
            <div class="car-card">
            <img src="images/<?= htmlspecialchars($car['image']); ?>" class="img-fluid" alt="<?= htmlspecialchars($car['name']); ?>">

                <div class="p-3">
                    <h5 class="fw-bold"><?= htmlspecialchars($car['name']) ?></h5>
                    <p class="text-success fw-bold" id="price">Price: Rs <?= htmlspecialchars($car['price']) ?>/day</p>
                    <p>City: <?= htmlspecialchars($car['city']) ?></p>
                    <p>Fuel Type: <?= htmlspecialchars($car['fuelType']) ?></p>
                    <p>Availability: <?= htmlspecialchars($car['availability']) ?></p>
                    <p>Brand: <?= htmlspecialchars($car['brand']) ?></p>
                    <div class="row mt-4">
        <div class="col-md-12">
            <h3>Description</h3>
            <p><?= htmlspecialchars($car['description']) ?></p>
        </div>
    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <h3  style="color: orangered;">Book This Car</h3>
            <form method="POST" id="bookingForm">
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" id="phone" name="phone" required>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="address" name="address" required>
                </div>
                <div class="mb-3">
                    <label for="bookingDate" class="form-label">Booking Date</label>
                    <input type="date" class="form-control" id="bookingDate" name="bookingDate" required>
                </div>
                <div class="mb-3">
                    <label for="returnDate" class="form-label">Return Date</label>
                    <input type="date" class="form-control" id="returnDate" name="returnDate" required>
                </div>
                <!-- Payment Fields -->
                <div class="mb-3">
                    <label for="cardNumber" class="form-label">Credit Card Number</label>
                    <input type="text" class="form-control" id="cardNumber" name="cardNumber" required>
                </div>
                <div class="mb-3">
                    <label for="cardName" class="form-label">Cardholder's Name</label>
                    <input type="text" class="form-control" id="cardName" name="cardName" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="expirationDate" class="form-label">Expiration Date</label>
                        <input type="text" class="form-control" id="expirationDate" name="expirationDate" placeholder="MM/YYYY" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="cvv" class="form-label">CVV</label>
                        <input type="text" class="form-control" id="cvv" name="cvv" required>
                    </div>
                </div>
                <!-- End of Payment Fields -->
                <button type="submit" class="btn btn-primary w-100" style="font-size: 14px;background:orangered">Confirm Booking</button>
            </form>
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
<!-- JavaScript for Dynamic Price Calculation and Alert Display -->
<script>
    // Function to calculate and update the total price
    function updatePrice() {
        var bookingDate = new Date(document.getElementById('bookingDate').value);
        var returnDate = new Date(document.getElementById('returnDate').value);
        var timeDiff = returnDate.getTime() - bookingDate.getTime();
        var days = Math.ceil(timeDiff / (1000 * 3600 * 24));
        var pricePerDay = <?= $car['price'] ?>;
        var totalPrice = days * pricePerDay;
        document.getElementById('price').innerText = "Price: Rs " + totalPrice + "/total";
    }
    // Function to add event listeners to date inputs
    function addDateEventListeners() {
        var bookingDateInput = document.getElementById('bookingDate');
        var returnDateInput = document.getElementById('returnDate');
        // Add event listener to booking date input
        bookingDateInput.addEventListener('change', function() {
            updatePrice();
        });
        // Add event listener to return date input
        returnDateInput.addEventListener('change', function() {
            updatePrice();
        });
    }
    // Call the function to add event listeners when the page loads
    window.addEventListener('load', function() {
        addDateEventListeners();
        // Check for status in the URL
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        const alertDiv = document.getElementById('alert');
        const alertMessage = document.getElementById('alert-message');
        if (status === 'success') {
            const amount = urlParams.get('amount');
            alertMessage.innerText = `Booking successful! Total amount: Rs ${amount}`;
            alertDiv.classList.add('alert-success');
            alertDiv.style.display = 'block';
        } else if (status === 'error') {
            const message = urlParams.get('message');
            alertMessage.innerText = `Booking failed: ${message}`;
            alertDiv.classList.add('alert-danger');
            alertDiv.style.display = 'block';
        }
    });
    document.getElementById('bookingForm').addEventListener('submit', function(event) {
        event.preventDefault();
        updatePrice();
        this.submit();
    });
    // Add event listener to alert close button to redirect to index.php
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('btn-close')) {
            window.location.href = 'index.php';
        }
    });
</script>
</body>
</html>



<style>
    /* General Styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    padding: 0;
    font-size: 14px;
}

/* Navbar Styles */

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

/* Car Details Section */
.container {
    margin-top: 50px;
}

/* Car Card Styles */
.car-card {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    font-family: 'Arial', sans-serif; /* General font for the car card */
}

.car-img {
    width: 100%;
    height: auto;
    border-radius: 10px;
}

/* Heading Styles */
.car-card h5 {
    font-family: 'Helvetica Neue', sans-serif; /* Lighter and modern font for car name */
    font-size: 1.5rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 15px;
}

.car-card p {
    font-family: 'Georgia', serif; /* Serif font for descriptions for a more readable style */
    font-size: 1rem;
    color: #555;
    line-height: 1.6;
    margin-bottom: 10px;
}

/* Price Style */
#price {
    font-family: 'Arial', sans-serif; /* Sans-serif for price for clarity */
    font-size: 1.2rem;
    font-weight: bold;
    color: #28a745; /* Green color for price */
}

/* Description Section */
h3 {
    font-family: 'Georgia', serif; /* Serif font for better readability */
    font-size: 1.4rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 10px;
}

.car-card .row p {
    font-family: 'Georgia', serif;
    font-size: 1rem;
    color: #555;
    margin-top: 10px;
    line-height: 1.5;
}

/* Responsive Font Adjustment */
@media screen and (max-width: 768px) {
    .car-card h5 {
        font-size: 1.3rem; /* Adjust heading size for mobile */
    }

    .car-card p {
        font-size: 0.95rem; /* Adjust paragraph size for mobile */
    }

    #price {
        font-size: 1.1rem; /* Adjust price size for mobile */
    }

    h3 {
        font-size: 1.2rem; /* Adjust description title for mobile */
    }
}


/* Booking Form */
#bookingForm {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    margin-top: 30px;
}

#bookingForm .form-label {
    font-weight: bold;
}

#bookingForm .form-control {
    border-radius: 5px;
}

#bookingForm button {
    background-color: #f8b400;
    color: white;
    border: none;
    font-size: 1.2rem;
    font-weight: bold;
    padding: 15px;
    width: 100%;
    border-radius: 5px;
    cursor: pointer;
}

#bookingForm button:hover {
    background-color: #e68900;
}

/* Footer Styles */
footer {
    background-color: #343a40;
    color: #fff;
    padding: 30px 0;
}

footer .hello {
    display: flex;
    justify-content: space-between;
}

footer .text-muted {
    font-size: 1rem;
}

footer .social-icons a {
    margin-right: 20px;
    font-size: 1.5rem;
    color: #f8b400;
}

footer .social-icons a:hover {
    color: #ffffff;
}

/* Alert Box Styles */
.alert {
    display: none;
}

.alert .btn-close {
    color: #ffffff;
}

/* Responsive Design */
@media screen and (max-width: 768px) {
    .navbar-nav {
        text-align: center;
    }

    .car-card, #bookingForm {
        margin-top: 30px;
    }

    .social-icons {
        text-align: center;
    }

    footer {
        text-align: center;
    }
}

</style>