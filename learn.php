<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Car Rental</title>
    <!-- Bootstrap Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            font-size: 14px;
            font-family: 'Arial', sans-serif;
            color: #333;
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


        .justone {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            padding: 2rem;
            background: #f3f3f3;
        }

        .justone img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .justone h3 {
            font-size: 1.5rem;
            color: #444;
        }

        .justone p {
            line-height: 1.6;
        }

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
</head>

<body>
    <div>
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
        <div class="justone">
            <div class="textone row">
                <div class="p-5">
                    <div class="d-flex">
                        <img data-aos="fade-up-right" src="./images/car_one.jpg" width="500" alt="">
                        <div class="p-5">
                            <h3 class="text-muted">Transportation Services</h3>
                            <p>Corporate transportation solution includes real-time tracking, SOS alert button, and more. Simplify commute with our employee transportation service. Trusted by 250+ enterprises.</p>
                        </div>
                    </div>
                </div>
                <div class="p-5" data-aos="fade-left">
                    <h3 class="text-muted">AC and Non-AC Vehicles Available</h3>
                    <p>We offer a wide range of vehicles, including AC and Non-AC variants, to suit your travel needs.</p>
                </div>
                <div class="p-5" data-aos="fade-left">
                    <h3 class="text-muted">Baby Seats Available</h3>
                    <p>We prioritize your family’s comfort and safety by offering baby seats in select vehicles.</p>
                </div>
                <div class="p-5" data-aos="fade-left">
                    <h3 class="text-muted">Best Discounts</h3>
                    <p>Use eligible corporate codes or university alumni codes to avail exclusive discounts.</p>
                </div>
            </div>
        </div>
    </div>
    <footer>
        <div class="d-flex container p-5 text-white">
            <div class="w-50 text-muted">
                <h5>About Us</h5>
                <p>We offer the best car rental services with a wide range of vehicles to suit your needs. Our mission is to provide top-quality service and ensure customer satisfaction.</p>
            </div>
            <div class="w-25">
                <h5>Contact Us</h5>
                <p>Email: info@carrental.com</p>
                <p>Phone: +1 123 456 7890</p>
                <p>Address: TS</p>
            </div>
            <div class="w-25">
                <h5>Follow Us</h5>
                <div class="social-icons">
                    <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
                    <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    </footer>
    <script>
        AOS.init();
    </script>
</body>

</html>
