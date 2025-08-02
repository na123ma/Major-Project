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

// Delete car if delete request is made
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // SQL query to delete the car
    $sql = "DELETE FROM cars WHERE id = $delete_id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Car deleted successfully'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch cars from the database
$sql = "SELECT * FROM cars";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4895ef;
            --danger-color:rgb(31, 237, 216);
            --success-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fb;
            color: #333;
        }
        
        .container {
            max-width: 1200px;
            margin-top: 30px;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .btn-add {
            background-color: var(--success-color);
            border-color: var(--success-color);
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-add:hover {
            background-color: #3aa8d8;
            border-color: #3aa8d8;
            transform: translateY(-2px);
        }
        
        .btn-report {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-report:hover {
            background-color: #e5177e;
            border-color: #e5177e;
            transform: translateY(-2px);
        }
        
        .table-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }
        
        .table th {
            font-weight: 500;
            padding: 12px 15px;
        }
        
        .table td {
            padding: 12px 15px;
            vertical-align: middle;
        }
        
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(67, 97, 238, 0.05);
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.1);
        }
        
        .btn-action {
            padding: 5px 12px;
            font-size: 13px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .btn-edit {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }
        
        .btn-edit:hover {
            background-color: #3a7bc8;
            border-color: #3a7bc8;
            transform: translateY(-1px);
        }
        
        .btn-delete {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
        }
        
        .btn-delete:hover {
            background-color: #e5177e;
            border-color: #e5177e;
            transform: translateY(-1px);
        }
        
        .availability-available {
            color: #2ecc71;
            font-weight: 500;
        }
        
        .availability-unavailable {
            color: #e74c3c;
            font-weight: 500;
        }
        
        .price-badge {
            background-color: rgba(52, 152, 219, 0.1);
            color: #3498db;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="dashboard-header">
            <h2 class="text-center mb-0"><i class="fas fa-tachometer-alt me-2"></i>Car Rental Dashboard</h2>
        </div>
        
        <!-- Action buttons -->
        <div class="d-flex mb-4">
            <a href="admin_add.php" class="btn btn-add me-3">
                <i class="fas fa-plus-circle me-2"></i>Add New Car
            </a>
            
            <button id="generateReport" class="btn btn-report">
                <i class="fas fa-file-pdf me-2"></i>Generate PDF Report
            </button>
        </div>

        <!-- Cars table -->
        <div class="table-container">
            <?php
            if ($result->num_rows > 0) {
                echo '<table class="table table-striped table-hover">';
                echo '<thead><tr>
                        <th><i class="fas fa-hashtag"></i> ID</th>
                        <th><i class="fas fa-car"></i> Car Name</th>
                        <th><i class="fas fa-tag"></i> Price</th>
                        <th><i class="fas fa-city"></i> City</th>
                        <th><i class="fas fa-check-circle"></i> Availability</th>
                        <th><i class="fas fa-industry"></i> Brand</th>
                        <th><i class="fas fa-gas-pump"></i> Fuel Type</th>
                        <th><i class="fas fa-cog"></i> Actions</th>
                    </tr></thead>';
                echo '<tbody>';
                while ($row = $result->fetch_assoc()) {
                    $availabilityClass = ($row['availability'] == 'Available') ? 'availability-available' : 'availability-unavailable';
                    echo '<tr>';
                    echo '<td>' . $row['id'] . '</td>';
                    echo '<td><strong>' . $row['name'] . '</strong></td>';
                    echo '<td><span class="price-badge">Rs ' . $row['price'] . '/day</span></td>';
                    echo '<td>' . $row['city'] . '</td>';
                    echo '<td class="' . $availabilityClass . '">' . $row['availability'] . '</td>';
                    echo '<td>' . $row['brand'] . '</td>';
                    echo '<td>' . $row['fuel_type'] . '</td>';
                    echo '<td>
                            <a href="admin_edits.php?id=' . $row['id'] . '" class="btn btn-action btn-edit btn-sm me-2">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="?delete_id=' . $row['id'] . '" class="btn btn-action btn-delete btn-sm" onclick="return confirm(\'Are you sure you want to delete this car?\')">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>
                          </td>';
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
            } else {
                echo '<div class="alert alert-warning text-center py-4">
                        <i class="fas fa-exclamation-circle me-2"></i>No cars available in the database.
                      </div>';
            }
            ?>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jsPDF library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <!-- jsPDF AutoTable plugin -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

    <script>
    document.getElementById('generateReport').addEventListener('click', () => {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({
            orientation: 'landscape'
        });

        // Title
        doc.setFontSize(20);
        doc.setTextColor(67, 97, 238);
        doc.setFont('helvetica', 'bold');
        doc.text("Car Rental Inventory Report", 14, 20);
        
        // Date
        doc.setFontSize(10);
        doc.setTextColor(100, 100, 100);
        doc.text(`Generated on: ${new Date().toLocaleDateString()}`, 14, 27);

        const columns = [
            { header: 'ID', dataKey: 'id' },
            { header: 'Car Name', dataKey: 'name' },
            { header: 'Price (Rs/day)', dataKey: 'price' },
            { header: 'City', dataKey: 'city' },
            { header: 'Availability', dataKey: 'availability' },
            { header: 'Brand', dataKey: 'brand' },
            { header: 'Fuel Type', dataKey: 'fuel_type' }
        ];

        const rows = [];
        const tableRows = document.querySelectorAll('table tbody tr');

        tableRows.forEach(row => {
            const cells = row.querySelectorAll('td');
            rows.push({
                id: cells[0].innerText,
                name: cells[1].innerText,
                price: cells[2].innerText.replace('Rs ', '').replace('/day', '').trim(),
                city: cells[3].innerText,
                availability: cells[4].innerText,
                brand: cells[5].innerText,
                fuel_type: cells[6].innerText,
            });
        });

        doc.autoTable({
            startY: 35,
            columns: columns,
            body: rows,
            styles: { 
                fontSize: 10,
                cellPadding: 5,
                overflow: 'linebreak'
            },
            headStyles: { 
                fillColor: [67, 97, 238],
                textColor: 255,
                fontStyle: 'bold'
            },
            alternateRowStyles: {
                fillColor: [240, 240, 240]
            },
            margin: { top: 35 }
        });

        // Footer
        const pageCount = doc.internal.getNumberOfPages();
        for(let i = 1; i <= pageCount; i++) {
            doc.setPage(i);
            doc.setFontSize(10);
            doc.setTextColor(150);
            doc.text(`Page ${i} of ${pageCount}`, doc.internal.pageSize.width - 40, doc.internal.pageSize.height - 10);
        }

        doc.save(`car_rental_report_${new Date().toISOString().slice(0,10)}.pdf`);
    });
    </script>
</body>
</html>

<?php
$conn->close();
?>