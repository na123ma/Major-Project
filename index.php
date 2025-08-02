<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental System</title>

    <!-- Bootstrap link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
  
        body {
            font-size: 14px;
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            background-color: #f9f9f9;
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
         
            gap: 30px;
            align-items: center;
            padding: 50px;
            background-color: #fff;
        }

        .justone img {
            max-width: 400px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .textone h2 {
            font-size: 24px;
            font-weight: bold;
            line-height: 1.8;
        }

        .textone span {
            color: #ff5722;
        }

        .linkthree {
            padding: 10px 20px;
            border-radius: 5px;
            background-color: #ff9800;
            color: #fff;
            text-decoration: none;
            font-size: 16px;
        }

        .linkthree:hover {
            background-color: #e68900;
            text-decoration: none;
        }

        footer {
            background-color: #333;
            color: #fff;
            padding: 40px 20px;
        }

        footer h5 {
            font-size: 18px;
            color: #ffeb3b;
        }

        footer p {
            margin: 5px 0;
        }

        footer a {
            color: #ffc107;
            font-size: 20px;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: #ff9800;
        }

        .social-icons a {
            display: inline-block;
            margin-right: 10px;
        }

        .social-icons a i {
            font-size: 24px;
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

    <div class="row m-5">
        <div class="col-sm-6" data-aos="fade-right">
            <img src="./images/car-rental.jpg" alt="Car Rental">
        </div>
        <div class="textone col-sm-6 p-5" data-aos="fade-left">
            <h2 align="center">DON'T <span>DREAM</span> IT,<br>
                <span>DRIVE</span> IT!<br>
                Better Care With Best Prices!<br>
                <span>
                    Accessible..<br>
                    Affordable.. <br>
                </span>
            </h2>
            <div class="">
                <a class="linkthree" style="font-size: 14px;" href="./catlist.php">Book Now</a>
            </div>
        </div>
    </div>

    <footer>
        <div class="container d-flex justify-content-between">
            <div class="w-50">
                <h5>About Us</h5>
                <p>We offer the best car rental services with a wide range of vehicles to suit your needs. Our mission is to provide top-quality service and ensure customer satisfaction.</p>
            </div>
            <div class="w-25">
                <h5>Contact Us</h5>
                <p>Email: info@carrental.com</p>
                <p>Phone: +1 123 456 7890</p>
                <p>Address: Ts</p>
            </div>
            <div class="w-25">
                <h5>Follow Us</h5>
                <div class="social-icons">
                    <a href="https://facebook.com"><i class="fab fa-facebook"></i></a>
                    <a href="https://twitter.com"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com"><i class="fab fa-instagram"></i></a>
                    <a href="https://linkedin.com"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    </footer>
    <script>
        AOS.init();
        const urlParams = new URLSearchParams(window.location.search);
        const loginSuccess = urlParams.get('login');
        if (loginSuccess === 'success') {
            alert('Login successful!');
        }
    </script>
</body>
</html>
