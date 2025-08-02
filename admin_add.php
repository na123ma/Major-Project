<?php
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "car_rental"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $name = $_POST['name'];
    $price = $_POST['price'];
    $city = $_POST['city'];
    $availability = $_POST['availability'];
    $brand = $_POST['brand'];
    $fuelType = $_POST['fuelType'];
    $description = $_POST['description'];

    // Handle file upload
    $image = $_FILES['image']['name'];
    $target_dir = "uploads/";  // Directory where the image will be uploaded
    $target_file = $target_dir . basename($image);
    
    // Check if file is a valid image
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        // Insert data into database
        $sql = "INSERT INTO cars (name, price, city, availability, brand, fuel_type, description, image) 
                VALUES ('$name', '$price', '$city', '$availability', '$brand', '$fuelType', '$description', '$image')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Car added successfully'); window.location.href='admin_dashboard.php';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Add Car</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        /* Reset & base */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            min-height: 100vh;
            margin: 0;
            padding: 40px 15px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .container {
            background: #fff;
            border-radius: 12px;
            padding: 30px 40px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
            max-width: 700px;
            width: 100%;
            transition: transform 0.3s ease;
        }
        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .header h2 {
            font-weight: 700;
            color: #333;
            font-size: 1.8rem;
            margin: 0;
        }

        .header a {
            font-size: 0.9rem;
            padding: 8px 18px;
            border-radius: 6px;
            transition: background-color 0.3s ease;
            text-decoration: none;
            font-weight: 600;
            margin-left: 10px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            color: #fff;
        }
        .btn-custom {
            background-color: #007bff;
        }
        .btn-custom:hover {
            background-color: #0056b3;
        }
        .btn-danger {
            background-color: #e74c3c;
        }
        .btn-danger:hover {
            background-color: #c0392b;
        }

        form label {
            font-weight: 600;
            color: #444;
            display: block;
            margin-bottom: 8px;
            font-size: 1rem;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 12px 15px;
            font-size: 1rem;
            border-radius: 8px;
            border: 1.8px solid #ddd;
            box-sizing: border-box;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus,
        input[type="file"]:focus {
            border-color: #7a42f4;
            box-shadow: 0 0 5px #7a42f4aa;
            outline: none;
        }

        textarea {
            resize: vertical;
        }

        .mb-4 {
            margin-bottom: 20px !important;
        }

        button.bt {
            width: 100%;
            background: #7a42f4;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            padding: 15px 0;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(122, 66, 244, 0.5);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
        button.bt:hover {
            background: #5929b4;
            box-shadow: 0 8px 20px rgba(89, 41, 180, 0.7);
        }

        @media (max-width: 576px) {
            .container {
                padding: 20px;
                margin: 20px;
            }
            .header h2 {
                font-size: 1.4rem;
            }
            button.bt {
                font-size: 1rem;
                padding: 12px 0;
            }
        }
    </style>
</head>
<body>

    <div class="container shadow-sm">
        <div class="header">
            <h2>Add New Car</h2>
            <div>
                <a href="admin_dashboard.php" class="btn btn-custom">Dashboard</a>
                <a href="admin_logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <form method="POST" action="admin_add.php" enctype="multipart/form-data" novalidate>
            <div class="mb-4">
                <label for="image">Car Image:</label>
                <input type="file" id="image" name="image" accept="image/*" required />
            </div>
            <div class="mb-4">
                <label for="name">Car Name:</label>
                <input type="text" id="name" name="name" placeholder="Enter car name" required />
            </div>
            <div class="mb-4">
                <label for="price">Price ($):</label>
                <input type="number" id="price" name="price" placeholder="Enter price" min="0" required />
            </div>
            <div class="mb-4">
                <label for="city">City:</label>
                <input type="text" id="city" name="city" placeholder="Enter city" required />
            </div>
            <div class="mb-4">
                <label for="availability">Availability:</label>
                <input type="text" id="availability" name="availability" placeholder="Available / Not Available" required />
            </div>
            <div class="mb-4">
                <label for="brand">Brand:</label>
                <input type="text" id="brand" name="brand" placeholder="Enter brand name" required />
            </div>
            <div class="mb-4">
                <label for="fuelType">Fuel Type:</label>
                <select id="fuelType" name="fuelType" required>
                    <option value="" disabled selected>Select Fuel Type</option>
                    <option value="Petrol">Petrol</option>
                    <option value="Diesel">Diesel</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="description">Car Description:</label>
                <textarea id="description" name="description" rows="4" placeholder="Enter car description" required></textarea>
            </div>

            <button type="submit" class="bt">Add Car</button>
        </form>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
