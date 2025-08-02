<?php
session_start();
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "car_rental";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    $sql = "SELECT user_id, username, password FROM rental_registrations WHERE username=?";
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $db_password = $row['password'];

            // Verify the password
            if ($password === $db_password) {
                $_SESSION['user_id'] = $row['user_id']; // Store user ID in session
                $_SESSION['username'] = $row['username'];
                header("Location:index.php?login=success"); // Redirect to user dashboard with success parameter
                exit();
            } else {
                $error_message = "Incorrect username or password.";
            }
        } else {
            $error_message = "Incorrect username or password.";
        }
        mysqli_stmt_close($stmt);
    } else {
        die("Prepare statement failed: " . mysqli_error($conn));
    }
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="./css/login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
</head>

<body class="p-5">
    <div class=" row">
        <h2 class="text-center text-white">Welcome To Online Car Rental System</h2>
        <div class="col-sm-6">
            <img src="./images/car-rental.jpg" alt="Car Rental" class="col-sm-12">
        </div>
        <div class="login-card col-sm-6 p-5">          
            <form action="login.php" method="post">
                <br>
                <br>
                <div class="mb-3 d-flex ">
                    <label for="username" class="form-label  text-white">Username</label>
                    <input type="text" class="form-control w-50 " placeholder="username" id="username" name="username" required>
                </div>
                <br>
                <br>
                <div class="mb-3 d-flex ">
                    <label for="password" class="form-label text-white">Password</label>
                    <input type="password" class="form-control w-50" placeholder="Password" id="password" name="password" required>
                </div>
                <br>
                <br>
                <button type="submit" name="login" class="btn btn-primary w-50">Login</button>
                <br>
                <br>
                <div class="register-link mt-3">
                    <a href="./Register.php" style="color:white">Register</a>
                </div>
            </form>
            <?php if (isset($error_message)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['login']) && $_GET['login'] === 'success'): ?>
            <script>
                window.onload = function() {
                    alert("Login successful!");
                }
            </script>
        <?php endif; ?>
        </div>
    </div>

</body>
</html>



<style>
    /* General styles */
body {
    font-family: Arial, sans-serif;
    font-size: 14px;
    background: linear-gradient(135deg, #6c63ff, #3f3d56);
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    overflow-x: hidden;
}
/* Login container */
.login-container {
    width: 100%;
    max-width: 400px;
    margin: 0 auto;
    padding: 20px;
    border-radius: 10px; 
    animation: slideIn 0.5s ease-in-out;
}
label{
    width: 200px;
}
/* Keyframes for smooth entry animation */
@keyframes slideIn {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Card styles */
.login-card {
    text-align: center;
}

.login-card h2 {
    font-size: 18px;
    font-weight: 700;
    color: #3f3d56;
    margin-bottom: 20px;
}

/* Form styles */
form {
    margin-top: 20px;
}

form .form-label {
    font-size: 14px;
    color: #3f3d56;
}

form .form-control {
    font-size: 14px;
    border-radius: 5px;
}

form .btn-primary {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    font-weight: bold;
    background-color: #6c63ff;
    border: none;
    border-radius: 5px;
    transition: all 0.3s ease-in-out;
}

form .btn-primary:hover {
    background-color: #574bcd;
    cursor: pointer;
}

/* Register link */
.register-link {
    margin-top: 15px;
    font-size: 14px;
}

.register-link a {
    color: #6c63ff;
    text-decoration: none;
    font-weight: bold;
}

.register-link a:hover {
    text-decoration: underline;
}

/* Image styling */
.login-card img {
    width: 100%;
    border-radius: 10px;
    margin-bottom: 20px;
}

</style>