<?php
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

// Get filter parameters
$maxPrice = isset($_GET['maxPrice']) ? $_GET['maxPrice'] : null;
$minPrice = isset($_GET['minPrice']) ? $_GET['minPrice'] : null;
$city = isset($_GET['city']) ? $_GET['city'] : null;
$fuelType = isset($_GET['fuelType']) ? $_GET['fuelType'] : null;

// Build SQL query with filters using prepared statements
$sql = "SELECT * FROM cars WHERE 1=1";
$params = [];
$types = "";

if ($maxPrice !== null) {
    $sql .= " AND price <= ?";
    $params[] = $maxPrice;
    $types .= "i";
}
if ($minPrice !== null) {
    $sql .= " AND price >= ?";
    $params[] = $minPrice;
    $types .= "i";
}
if ($city !== null) {
    $sql .= " AND city = ?";
    $params[] = $city;
    $types .= "s";
}
if ($fuelType !== null) {
    $sql .= " AND fuelType = ?";
    $params[] = $fuelType;
    $types .= "s";
}

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
      <!-- bootstrap link -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
<link rel="stylesheet" href="./css/index.css">

    <style>
        .car {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 10px;
        }
        .hello {
        background: skyblue;
    }
    </style>
</head>
<body>
<nav>
            <div style="    font-size: 18px;color:blue;font-weight:600">Online Car-Rental System</div>
            <div>
                <ul>
                    <li><a  href="./index.php">Home</a></li>
                    <li><a  href="./learn.php">Description</a></li>
                    <li><a  href="./catlist.php">Car List</a></li>
                    <li><a  href="./review.php">Reviews</a></li>
                   
                    <li class="nav-item"><a class="nav-link fw-bold" href="user_history.php">My History</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
 </nav> 
    <div class="container">
        <h2>Available Cars</h2>
        <div class="row">
            <div class="col-sm-3">
                <!-- Filter Form -->
                <form method="GET">
                    <div class="mb-3">
                        <label for="minPrice" class="form-label">Min Price</label>
                        <input type="number" class="form-control" id="minPrice" name="minPrice" value="<?= htmlspecialchars($minPrice) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="maxPrice" class="form-label">Max Price</label>
                        <input type="number" class="form-control" id="maxPrice" name="maxPrice" value="<?= htmlspecialchars($maxPrice) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="city" class="form-label">City</label>
                        <input type="text" class="form-control" id="city" name="city" value="<?= htmlspecialchars($city) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="fuelType" class="form-label">Fuel Type</label>
                        <select class="form-select" id="fuelType" name="fuelType">
                            <option value="">Any</option>
                            <option value="Diesel" <?= ($fuelType === "Diesel") ? "selected" : "" ?>>Diesel</option>
                            <option value="Petrol" <?= ($fuelType === "Petrol") ? "selected" : "" ?>>Petrol</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                    <a href="booking.php" class="btn btn-secondary">Clear Filters</a>
                </form>
            </div>
            <div class="col-sm-9">
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='d-flex'>";
                        echo "<div class='car card w-50'>";
                        echo "<img class='w-100' style='height:300px'  src='" . htmlspecialchars($row["image"]) . "' alt='" . htmlspecialchars($row["name"]) . "' style='width: 100px; height: 100px;'>";
                        echo "</div>";
                        echo "<div class='card w-50' style='box-shadow:10px 10px 10px grey'>";
                        echo "<p class='text-center mt-3'>Name: " . htmlspecialchars($row["name"]) . "</p>";
                        echo "<p class='text-center'>Price: Rs " . htmlspecialchars($row["price"]) . "</p>";
                        echo "<p class='text-center'>City: " . htmlspecialchars($row["city"]) . "</p>";
                        echo "<p class='text-center'>Fuel Type: " . htmlspecialchars($row["fuelType"]) . "</p>";
                        echo "<p class='text-center'>Availability: " . htmlspecialchars($row["availability"]) . "</p>";
                        echo "<p class='text-center'>Brand: " . htmlspecialchars($row["brand"]) . "</p>";
                        echo "</div>";
                        echo "</div>";

                    }
                } else {
                    echo "No cars available";
                }
                $conn->close();
                ?>
            </div>
        </div>
    </div>
</body>
</html>
