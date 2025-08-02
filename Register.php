<?php
// Establish database connection
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "car_rental";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['register'])) {
    // Get form data
    $username = $_POST['username'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $c_password = $_POST['c_password'];

    // Validate inputs
    if (!preg_match("/^[a-zA-Z ]*$/", $username)) {
        echo "Only letters and white space allowed in username.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        echo "Invalid phone number.";
    } elseif ($password != $c_password) {
        echo "Passwords do not match.";
    } else {
        // Generate a unique user ID
        $user_id = uniqid();

        // Insert user data into the database
        $sql = "INSERT INTO rental_registrations (user_id, username, phone, email, password) VALUES ('$user_id', '$username', '$phone', '$email', '$password')";
        if (mysqli_query($conn, $sql)) {
            // Alert message upon successful registration
            echo '<script>alert("Registration successful! Your User ID is: ' . $user_id . '");</script>';
            // Redirect to login page
            echo '<script>window.location.href = "./Login.php";</script>';
            exit;
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
    }
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="./css/register.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <br>
    <br>
    <br>
    <h1 align="center">Welcome to online car rental system</h1>
    <div class="formone">
        <h2 align="center">Please Enter Your Details</h2>
        <form action="register.php" method="post">
           <div>
            <label for="username">Enter Name:</label>
            <input class="inputtwo" type="text" id="username" name="username" required><br><br>
           </div>
          <div>
            <label for="Phone">Enter Phone Number:</label>
            <input class="inputtwo" type="tel" id="phone" name="phone" required><br><br>
          </div>
           <div> <label for="email">Enter Email:</label>
            <input class="inputtwo" type="email" id="email" name="email" required><br><br>
           </div>
           <div>
            <label for="password">Password:</label>
            <input class="inputtwo" type="password" id="password" name="password" required><br><br>
           </div>
          <div>
            <label for="c_password">Confirm Password:</label>
            <input class="inputtwo" type="password" id="c_password" name="c_password" required><br><br>
          </div>
            <div style="justify-content: space-around;display:flex">
                <input class="btntwo" type="submit" name="register" value="Register">
                <a class="linktwo" href="./Login.php">Login</a>
            </div>
        </form>
    </div>
</body>
</html>





<style>
    /* General Styles */
body {
    font-family: Arial, sans-serif;
    font-size: 14px;
    background: linear-gradient(135deg, #6c63ff, #3f3d56);
    margin: 0;
    padding: 0;
  
    height: 100vh;
    color: #ffffff;
}

/* Title and Header */
h1 {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 20px;
    text-shadow: 1px 1px 2px #000000;
}

h2 {
    font-size: 18px;
    margin-bottom: 15px;
    text-align: center;
}

/* Form Container */
.formone {
    width: 90%;
    max-width: 400px;

    border-radius: 10px;
    padding: 20px;
   
    color: #ffffff;
    animation: fadeIn 0.5s ease-in-out;
}

/* Keyframes for fade-in effect */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Form Elements */
form {
    display: flex;
    flex-direction: column;
}

label {
    font-size: 14px;
    margin-bottom: 5px;
}

.inputtwo {
    font-size: 14px;
    padding: 8px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 100%;
    box-sizing: border-box;
}

.btntwo {
    font-size: 14px;
    font-weight: bold;
    padding: 10px;
    border: none;
    border-radius: 5px;
    background-color: #6c63ff;
    color: #ffffff;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
}

.btntwo:hover {
    background-color: #574bcd;
}

.linktwo {
    display: inline-block;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    color: #6c63ff;
    margin-left: 10px;
}

.linktwo:hover {
    text-decoration: underline;
}

/* Flexbox for buttons and links */
form > div {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Responsive Design */
@media (max-width: 480px) {
    .formone {
        padding: 15px;
    }

    form > div {
        flex-direction: column;
        gap: 10px;
    }
}

</style>