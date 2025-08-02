<?php
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// Database connection
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "car_rental";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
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
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Dashboard - Reviews</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
<style>
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3a0ca3;
        --accent-color: #4895ef;
        --danger-color: #f72585;
        --success-color: #4cc9f0;
        --light-color: #f8f9fa;
        --dark-color: #212529;
        --star-color: #ffc107;
    }
    
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f5f7fb;
        color: #333;
    }
    
    .navbar {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .navbar-brand {
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    .nav-link {
        font-weight: 500;
        padding: 8px 15px !important;
        border-radius: 5px;
        transition: all 0.3s ease;
    }
    
    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
    }
    
    .container {
        max-width: 1200px;
        margin-top: 30px;
        padding-bottom: 50px;
    }
    
    .review-heading {
        color: var(--secondary-color);
        font-weight: 600;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(67, 97, 238, 0.2);
        position: relative;
    }
    
    .review-heading::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -2px;
        width: 100px;
        height: 2px;
        background: var(--primary-color);
    }
    
    #generateReport {
        background-color: var(--danger-color);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        font-weight: 500;
        margin-bottom: 30px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    #generateReport:hover {
        background-color: #e5177e;
        transform: translateY(-2px);
        box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
    }
    
    #generateReport i {
        margin-right: 8px;
    }
    
    .review-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        height: 100%;
        background-color: white;
    }
    
    .review-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }
    
    .card-body {
        padding: 25px;
    }
    
    .card-title {
        font-weight: 600;
        color: var(--secondary-color);
        margin-bottom: 15px;
        font-size: 1.1rem;
    }
    
    .card-text {
        color: #555;
        line-height: 1.6;
        margin-bottom: 20px;
    }
    
    .text-muted {
        font-size: 0.85rem;
    }
    
    .rating {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }
    
    .stars {
        color: var(--star-color);
        margin-right: 8px;
    }
    
    .no-reviews {
        font-size: 1.1rem;
        color: #6c757d;
        padding: 30px;
        text-align: center;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    /* For PDF generation */
    .pdf-dark-text .card-title,
    .pdf-dark-text .card-text,
    .pdf-dark-text .text-muted {
        color: #333 !important;
    }
    
    @media (max-width: 768px) {
        .review-heading {
            font-size: 1.5rem;
        }
        
        .container {
            padding: 0 15px;
        }
    }
</style>
</head>
<body>
<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><i class="fas fa-car me-2"></i>Car Rental Dashboard</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="admin_dashboard.php"><i class="fas fa-tachometer-alt me-1"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="admin_add.php"><i class="fas fa-plus-circle me-1"></i> Add Car</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_users.php"><i class="fas fa-users me-1"></i> Manage Users</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>  

<div class="container">
    <h2 class="review-heading"><i class="fas fa-star me-2"></i>Customer Reviews</h2>

    <button id="generateReport" class="btn"><i class="fas fa-file-pdf"></i> Generate PDF Report</button>

    <div class="row" id="reviewsContainer">
        <?php foreach ($reviews as $review): ?> 
        <div class="col-md-4 mb-4">
            <div class="card review-card">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($review['name']) ?></h5>
                    <p class="card-text"><?= nl2br(htmlspecialchars($review['review'])) ?></p>
                    <div class="rating">
                        <div class="stars">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <?php if ($i < $review['rating']): ?>
                                    <i class="fas fa-star"></i>
                                <?php else: ?>
                                    <i class="far fa-star"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        <span class="text-muted"><?= htmlspecialchars($review['rating']) ?>/5</span>
                    </div>
                    <p class="text-muted"><i class="far fa-clock me-1"></i> <?= htmlspecialchars($review['created_at']) ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($reviews)) : ?>
            <div class="col-12">
                <div class="no-reviews">
                    <i class="far fa-comment-dots fa-2x mb-3"></i>
                    <p>No reviews found.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- jsPDF and html2canvas for PDF generation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
    const { jsPDF } = window.jspdf;

    document.getElementById('generateReport').addEventListener('click', () => {
        const reviewsContainer = document.getElementById('reviewsContainer');
        const originalButtonText = document.getElementById('generateReport').innerHTML;
        
        // Show loading state
        document.getElementById('generateReport').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating Report...';
        document.getElementById('generateReport').disabled = true;

        // Add class to force dark text colors for PDF
        reviewsContainer.classList.add('pdf-dark-text');

        html2canvas(reviewsContainer, { 
            scale: 2, 
            useCORS: true,
            logging: true,
            allowTaint: true
        }).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const pdf = new jsPDF('p', 'pt', 'a4');
            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();

            const imgProps = pdf.getImageProperties(imgData);
            const pdfWidth = pageWidth - 40;
            const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

            let position = 20;

            // Add header
            pdf.setFontSize(20);
            pdf.setTextColor(67, 97, 238);
            pdf.setFont('helvetica', 'bold');
            pdf.text("Customer Reviews Report", pageWidth / 2, 30, { align: 'center' });
            
            // Add date
            pdf.setFontSize(10);
            pdf.setTextColor(100, 100, 100);
            pdf.text(`Generated on: ${new Date().toLocaleDateString()}`, pageWidth - 40, 45, { align: 'right' });

            // Add content
            if (pdfHeight < pageHeight - 60) {
                pdf.addImage(imgData, 'PNG', 20, 60, pdfWidth, pdfHeight);
            } else {
                pdf.addImage(imgData, 'PNG', 20, 60, pdfWidth, pdfHeight);
            }

            // Footer
            const pageCount = pdf.internal.getNumberOfPages();
            for(let i = 1; i <= pageCount; i++) {
                pdf.setPage(i);
                pdf.setFontSize(10);
                pdf.setTextColor(150);
                pdf.text(`Page ${i} of ${pageCount}`, pageWidth - 40, pageHeight - 20);
            }

            pdf.save(`Customer_Reviews_${new Date().toISOString().slice(0,10)}.pdf`);

            // Remove the class after PDF generation to restore styles
            reviewsContainer.classList.remove('pdf-dark-text');
            
            // Restore button state
            document.getElementById('generateReport').innerHTML = originalButtonText;
            document.getElementById('generateReport').disabled = false;
        }).catch(err => {
            console.error("Failed to generate PDF:", err);
            alert("Failed to generate PDF. Please try again.");
            reviewsContainer.classList.remove('pdf-dark-text');
            document.getElementById('generateReport').innerHTML = originalButtonText;
            document.getElementById('generateReport').disabled = false;
        });
    });
</script>

</body>
</html>