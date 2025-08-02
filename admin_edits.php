<?php
// Database connection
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

// Fetch car details for editing
if (isset($_GET['id'])) {
    $car_id = $_GET['id'];
    $sql = "SELECT * FROM cars WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $car_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $car = $result->fetch_assoc();

    if (!$car) {
        die("Car not found.");
    }
}

// Update car details if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $name = $_POST['name'];
    $price = $_POST['price'];
    $city = $_POST['city'];
    $availability = $_POST['availability'];
    $brand = $_POST['brand'];
    $fuelType = $_POST['fuelType'];
    $description = $_POST['description'];
    $image = $car['image']; // Default to the existing image

    // Check if a new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $image = basename($_FILES['image']['name']);
        $target_dir = "uploads/";
        $target_file = $target_dir . $image;

        // Move the uploaded file
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            die("Failed to upload the image.");
        }
    }

    // Prepare the SQL query
    $sql = "UPDATE cars SET name = ?, price = ?, city = ?, availability = ?, brand = ?, fuel_type = ?, description = ?, image = ? WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sdssssssi', $name, $price, $city, $availability, $brand, $fuelType, $description, $image, $car_id);

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>alert('Car updated successfully'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Car</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body {
        background: #f7f9fc;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
        max-width: 700px;
        background: white;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        margin-top: 50px;
        margin-bottom: 50px;
    }

    h2 {
        color: #0d6efd; /* Bootstrap primary blue */
        font-weight: 700;
        margin-bottom: 30px;
    }

    label {
        font-weight: 600;
        color: #333;
    }

    input.form-control, select.form-control, textarea.form-control {
        border-radius: 8px;
        border: 1.5px solid #ced4da;
        padding: 10px 15px;
        transition: border-color 0.3s ease;
    }

    input.form-control:focus, select.form-control:focus, textarea.form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 8px rgba(13, 110, 253, 0.25);
        outline: none;
    }

    .btn-primary {
        background-color: #0d6efd;
        border: none;
        padding: 12px 30px;
        font-size: 1.1rem;
        border-radius: 8px;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0a58ca;
    }

    img {
        border-radius: 8px;
        margin-top: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }

    img:hover {
        transform: scale(1.05);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .container {
            margin: 20px;
            padding: 20px;
        }
    }
</style>

<body>
    <div class="container">
        <h2 class="text-center my-4">Edit Car Details</h2>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="mb-4">
                <label for="image" class="form-label">Image:</label>
                <input type="file" id="image" name="image" class="form-control">
                <img src="uploads/<?php echo $car['image']; ?>" width="100" alt="Car Image">
            </div>
            <div class="mb-4">
                <label for="name" class="form-label">Car Name:</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo $car['name']; ?>" required>
            </div>
            <div class="mb-4">
                <label for="price" class="form-label">Price:</label>
                <input type="number" id="price" name="price" class="form-control" value="<?php echo $car['price']; ?>" required>
            </div>
            <div class="mb-4">
                <label for="city" class="form-label">City:</label>
                <input type="text" id="city" name="city" class="form-control" value="<?php echo $car['city']; ?>" required>
            </div>
            <div class="mb-4">
                <label for="availability" class="form-label">Availability:</label>
                <input type="text" id="availability" name="availability" class="form-control" value="<?php echo $car['availability']; ?>" required>
            </div>
            <div class="mb-4">
                <label for="brand" class="form-label">Brand:</label>
                <input type="text" id="brand" name="brand" class="form-control" value="<?php echo $car['brand']; ?>" required>
            </div>
            <div class="mb-4">
                <label for="fuelType" class="form-label">Fuel Type:</label>
                <select id="fuelType" name="fuelType" class="form-control" required>
                    <option value="Petrol" <?php if ($car['fuel_type'] == 'Petrol') echo 'selected'; ?>>Petrol</option>
                    <option value="Diesel" <?php if ($car['fuel_type'] == 'Diesel') echo 'selected'; ?>>Diesel</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="description" class="form-label">Description:</label>
                <textarea id="description" name="description" class="form-control" rows="4" required><?php echo $car['description']; ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Car</button>
        </form>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
