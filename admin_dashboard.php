<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        background-color: #f8fafc;
    }
    .navbar {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .card {
        border: none;
        border-radius: 10px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }
    .btn-primary {
        background-color: #5a67d8;
        border-color: #5a67d8;
        padding: 6px 12px;
        font-size: 14px;
    }
    .btn-primary:hover {
        background-color: #4c51bf;
        border-color: #4c51bf;
    }
    .stat-card {
        color: white;
        border-radius: 10px;
        overflow: hidden;
    }
    .stat-card h5 {
        font-weight: 500;
    }
    .stat-card .display-4 {
        font-size: 2.5rem;
        font-weight: 600;
    }
    .review-card {
        background: white;
    }
    .review-card h5 {
        color: #4a5568;
        font-weight: 500;
    }
    .review-card .display-4 {
        font-size: 1.75rem;
        font-weight: 600;
        color: #5a67d8;
    }
    footer {
        background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
    }
    .welcome-title {
        color: #4a5568;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
</style>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Car Rental Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="admin_add.php">Add Car</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_users.php">Manage Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_edit.php">Edit car details</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="container my-5">
        <h2 class="text-center mb-5 welcome-title" data-aos="fade-down" style="font-size: 28px; font-weight: 600;">Welcome, Admin!</h2>

        <!-- Cards Section -->
        <div class="row g-4">
            <div class="col-sm-6 col-md-3" data-aos="zoom-in">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <h5 class="card-title mb-3">Add New Car</h5>
                        <p class="card-text mb-4">Add car details to the system.</p>
                        <a href="admin_add.php" class="btn btn-primary mt-auto">Add Car</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3" data-aos="zoom-in" data-aos-delay="100">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <h5 class="card-title mb-3">Reviews</h5>
                        <p class="card-text mb-4">User Reviews</p>
                        <a href="admin_review.php" class="btn btn-primary mt-auto">Reviews</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3" data-aos="zoom-in" data-aos-delay="200">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <h5 class="card-title mb-3">Manage Users</h5>
                        <p class="card-text mb-4">View user records.</p>
                        <a href="manage_users.php" class="btn btn-primary mt-auto">Manage Users</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3" data-aos="zoom-in" data-aos-delay="300">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center d-flex flex-column">
                        <h5 class="card-title mb-3">View Bookings</h5>
                        <p class="card-text mb-4">Review all car rental bookings.</p>
                        <a href="view_bookings.php" class="btn btn-primary mt-auto">View Bookings</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="row mt-4 g-4">
            <div class="col-md-6" data-aos="fade-right">
                <div class="card stat-card h-100" style="background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <h5 class="card-title">Total Cars</h5>
                        <p class="card-text display-4">
                            <?php
                            $conn = new mysqli("localhost:3307", "root", "", "car_rental");
                            $result = $conn->query("SELECT COUNT(*) AS total_cars FROM cars");
                            $row = $result->fetch_assoc();
                            echo $row['total_cars'];
                            ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-left">
                <div class="card stat-card h-100" style="background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <h5 class="card-title">Total Users</h5>
                        <p class="card-text display-4">
                            <?php
                            $result = $conn->query("SELECT COUNT(*) AS total_users FROM rental_registrations");
                            $row = $result->fetch_assoc();
                            echo $row['total_users'];
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Review Breakdown Section -->
        <div class="row mt-4 g-4">
            <?php
            $ratings = [];
            for ($i = 1; $i <= 5; $i++) {
                $result = $conn->query("SELECT COUNT(*) AS count FROM reviews WHERE rating = $i");
                $row = $result->fetch_assoc();
                $ratings[$i] = $row['count'];
            }
            ?>

            <?php foreach ($ratings as $rating => $count): ?>
                <div class="col-sm-6 col-md-4 col-lg-2" data-aos="flip-up" data-aos-delay="<?= $rating * 100 ?>">
                    <div class="card review-card shadow-sm h-100">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <h5 class="card-title mb-3"><?= $rating ?> Star Reviews</h5>
                            <p class="display-4" style="font-size: 24px;"><?= $count ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer class="mt-5 py-3">
        <p class="text-center mb-0">&copy; 2024 Car Rental System. All Rights Reserved.</p>
    </footer>
    
    <script>
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-in-out'
        });
    </script>
</body>
</html>