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
$fuelType = isset($_GET['fuel_type']) ? $_GET['fuel_type'] : null;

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
    $sql .= " AND fuel_type = ?";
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- jsPDF library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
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
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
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

        /* Container */
        .container {
            max-width: 1200px;
            margin-top: 30px;
            padding-bottom: 30px;
        }

        /* Filter Form */
        .filter-form {
            position: -webkit-sticky;
            position: sticky;
            top: 20px;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .filter-form label {
            font-weight: 500;
            color: var(--secondary-color);
        }

        .filter-form .form-control,
        .filter-form .form-select {
            border-radius: 8px;
            padding: 10px;
            border: 1px solid #ced4da;
            transition: all 0.3s ease;
        }

        .filter-form .form-control:focus,
        .filter-form .form-select:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(72, 149, 239, 0.25);
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background-color: #e5177e;
            border-color: #e5177e;
            transform: translateY(-2px);
        }

        /* Car Cards */
        .car-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 25px;
            background-color: #fff;
        }

        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .car-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }

        .car-card-body {
            padding: 20px;
        }

        .car-title {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 10px;
        }

        .car-price {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .car-detail {
            color: #6c757d;
            margin-bottom: 5px;
        }

        /* Report Button */
        .report-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 99;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: var(--danger-color);
            color: white;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .report-btn:hover {
            background-color: #e5177e;
            transform: translateY(-3px) scale(1.05);
        }

        .report-btn i {
            font-size: 24px;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #2d3748, #1a202c);
            color: #fff;
            padding: 40px 0 20px;
        }

        footer h5 {
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            color: #fff;
            font-weight: 600;
        }

        footer p {
            color: #adb5bd;
            line-height: 1.8;
        }

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 10px;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background-color: var(--primary-color);
            transform: translateY(-3px);
        }

        /* Responsive */
        @media (max-width: 991px) {
            .filter-form {
                position: static;
                margin-bottom: 30px;
            }
            
            nav {
                flex-direction: column;
                padding: 15px;
            }
            
            nav ul {
                margin-top: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        @media (max-width: 767px) {
            .car-card {
                margin-bottom: 20px;
            }
            
            .report-btn {
                width: 50px;
                height: 50px;
                bottom: 20px;
                right: 20px;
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

    <div class="container mt-5">
        <h2 class="mb-4 text-center" style="color: var(--secondary-color); font-weight: 600;">
            <i class="fas fa-car me-2"></i>Available Cars
        </h2>
        
        <div class="row">
            <div class="col-lg-3">
                <!-- Filter Form -->
                <form class="filter-form" method="GET" id="filterForm">
                    <h5 class="mb-4" style="color: var(--primary-color);">
                        <i class="fas fa-filter me-2"></i>Filter Cars
                    </h5>
                    <div class="mb-3">
                        <label for="minPrice" class="form-label">Min Price (Rs)</label>
                        <input type="number" class="form-control" id="minPrice" name="minPrice" 
                               value="<?= htmlspecialchars($minPrice) ?>" placeholder="Minimum price">
                    </div>
                    <div class="mb-3">
                        <label for="maxPrice" class="form-label">Max Price (Rs)</label>
                        <input type="number" class="form-control" id="maxPrice" name="maxPrice" 
                               value="<?= htmlspecialchars($maxPrice) ?>" placeholder="Maximum price">
                    </div>
                    <div class="mb-3">
                        <label for="city" class="form-label">City</label>
                        <input type="text" class="form-control" id="city" name="city" 
                               value="<?= htmlspecialchars($city) ?>" placeholder="Enter city">
                    </div>
                    <div class="mb-3">
                        <label for="fuel_type" class="form-label">Fuel Type</label>
                        <select class="form-select" id="fuel_type" name="fuel_type">
                            <option value="">Any Fuel Type</option>
                            <option value="Diesel" <?= ($fuelType === "Diesel") ? "selected" : "" ?>>Diesel</option>
                            <option value="Petrol" <?= ($fuelType === "Petrol") ? "selected" : "" ?>>Petrol</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-search me-2"></i>Apply Filters
                    </button>
                    <button type="button" class="btn btn-outline-secondary w-100" onclick="clearFilters()">
                        <i class="fas fa-times me-2"></i>Clear Filters
                    </button>
                </form>
            </div>
            
            <div class="col-lg-9">
                <div class="row" id="carsContainer">
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $imagePath = 'uploads/' . htmlspecialchars($row["image"]);
                            echo "<div class='col-md-6 col-lg-4'>";
                            echo "<div class='car-card'>";
                            echo "<img src='" . $imagePath . "' class='car-img' alt='" . htmlspecialchars($row["name"]) . "'>";
                            echo "<div class='car-card-body'>";
                            echo "<h5 class='car-title'>" . htmlspecialchars($row["name"]) . "</h5>";
                            echo "<p class='car-price'>Rs " . number_format(htmlspecialchars($row["price"])) . "/day</p>";
                            echo "<p class='car-detail'><i class='fas fa-map-marker-alt me-2'></i>" . htmlspecialchars($row["city"]) . "</p>";
                            echo "<p class='car-detail'><i class='fas fa-gas-pump me-2'></i>" . htmlspecialchars($row["fuel_type"]) . "</p>";
                            echo "<p class='car-detail'><i class='fas fa-check-circle me-2'></i>" . htmlspecialchars($row["availability"]) . "</p>";
                            echo "<p class='car-detail'><i class='fas fa-tag me-2'></i>" . htmlspecialchars($row["brand"]) . "</p>";
                            echo "<a href='car_details.php?id=" . htmlspecialchars($row["id"]) . "' class='btn btn-primary w-100 mt-3'>";
                            echo "<i class='fas fa-calendar-check me-2'></i>Book Now";
                            echo "</a>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                    } else {
                        echo "<div class='col-12'>";
                        echo "<div class='alert alert-warning text-center py-4'>";
                        echo "<i class='fas fa-car-crash fa-2x mb-3'></i>";
                        echo "<h4>No cars available matching your criteria</h4>";
                        echo "<p class='mb-0'>Try adjusting your filters or check back later</p>";
                        echo "</div>";
                        echo "</div>";
                    }
                    $conn->close();
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Report Button -->
    <button class="report-btn" id="generateReport" title="Generate PDF Report">
        <i class="fas fa-file-pdf"></i>
    </button>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h5><i class="fas fa-car me-2"></i>About Us</h5>
                    <p>We offer the best car rental services with a wide range of vehicles to suit your needs. Our mission is to provide top-quality service and ensure customer satisfaction.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5><i class="fas fa-phone me-2"></i>Contact Us</h5>
                    <p><i class="fas fa-envelope me-2"></i> info@carrental.com</p>
                    <p><i class="fas fa-phone me-2"></i> +1 123 456 7890</p>
                    <p><i class="fas fa-map-marker-alt me-2"></i> TS, India</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5><i class="fas fa-share-alt me-2"></i>Follow Us</h5>
                    <div class="social-icons">
                        <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div class="text-center pt-3 border-top">
                <p class="mb-0">&copy; 2023 Car Rental System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Clear filters function
        function clearFilters() {
            document.getElementById('filterForm').reset();
            window.location.href = "catlist.php";
        }

        // PDF Report Generation
        document.getElementById('generateReport').addEventListener('click', function() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({
                orientation: 'landscape'
            });
            
            // Set document properties
            doc.setProperties({
                title: 'Car Rental Inventory Report',
                subject: 'Available Cars',
                author: 'Car Rental System',
                keywords: 'cars, rental, inventory',
                creator: 'Car Rental System'
            });
            
            // Add title
            doc.setFontSize(20);
            doc.setTextColor(67, 97, 238);
            doc.setFont('helvetica', 'bold');
            doc.text("Car Rental Inventory Report", 15, 20);
            
            // Add date
            doc.setFontSize(10);
            doc.setTextColor(100, 100, 100);
            doc.text(`Generated on: ${new Date().toLocaleDateString()}`, doc.internal.pageSize.width - 15, 20, { align: 'right' });
            
            // Add filter information
            doc.setFontSize(12);
            doc.setTextColor(0, 0, 0);
            
            let filterText = "All Cars";
            const minPrice = document.getElementById('minPrice').value;
            const maxPrice = document.getElementById('maxPrice').value;
            const city = document.getElementById('city').value;
            const fuelType = document.getElementById('fuel_type').value;
            
            if (minPrice || maxPrice || city || fuelType) {
                filterText = "Filtered Cars: ";
                if (minPrice) filterText += `Min Price: Rs${minPrice} `;
                if (maxPrice) filterText += `Max Price: Rs${maxPrice} `;
                if (city) filterText += `City: ${city} `;
                if (fuelType) filterText += `Fuel: ${fuelType}`;
            }
            
            doc.text(filterText, 15, 30);
            
            // Prepare data for the table
            const tableColumns = [
                { header: 'Car Name', dataKey: 'name' },
                { header: 'Brand', dataKey: 'brand' },
                { header: 'Price (Rs/day)', dataKey: 'price' },
                { header: 'City', dataKey: 'city' },
                { header: 'Fuel Type', dataKey: 'fuel_type' },
                { header: 'Availability', dataKey: 'availability' }
            ];
            
            const tableRows = [];
            const carCards = document.querySelectorAll('.car-card');
            
            carCards.forEach(card => {
                const name = card.querySelector('.car-title').textContent;
                const price = card.querySelector('.car-price').textContent.replace('Rs ', '').replace('/day', '').trim();
                const city = card.querySelectorAll('.car-detail')[0].textContent.replace('📍', '').trim();
                const fuelType = card.querySelectorAll('.car-detail')[1].textContent.replace('⛽', '').trim();
                const availability = card.querySelectorAll('.car-detail')[2].textContent.replace('✅', '').trim();
                const brand = card.querySelectorAll('.car-detail')[3].textContent.replace('🏷️', '').trim();
                
                tableRows.push({
                    name: name,
                    brand: brand,
                    price: price,
                    city: city,
                    fuel_type: fuelType,
                    availability: availability
                });
            });
            
            // Add the table
            doc.autoTable({
                startY: 40,
                columns: tableColumns,
                body: tableRows,
                styles: { 
                    fontSize: 10,
                    cellPadding: 5,
                    overflow: 'linebreak',
                    valign: 'middle'
                },
                headStyles: {
                    fillColor: [67, 97, 238],
                    textColor: 255,
                    fontStyle: 'bold',
                    halign: 'center'
                },
                bodyStyles: {
                    textColor: [0, 0, 0],
                    halign: 'center'
                },
                alternateRowStyles: {
                    fillColor: [240, 240, 240]
                },
                margin: { top: 40 }
            });
            
            // Add footer
            const pageCount = doc.internal.getNumberOfPages();
            for(let i = 1; i <= pageCount; i++) {
                doc.setPage(i);
                doc.setFontSize(10);
                doc.setTextColor(150);
                doc.text(`Page ${i} of ${pageCount}`, doc.internal.pageSize.width - 20, doc.internal.pageSize.height - 10, { align: 'right' });
            }
            
            // Save the PDF
            doc.save(`Car_Rental_Report_${new Date().toISOString().slice(0,10)}.pdf`);
        });
    </script>
</body>
</html>