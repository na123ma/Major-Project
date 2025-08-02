<?php
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if the login is for the admin
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['username'] = 'admin';
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error_message = "Incorrect username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
   
</head>



<body>
    <div class="login-container">
        <div class="login-card">
            <h2>Admin Login</h2>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            <form action="admin_login.php" method="post">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary">Login</button>
            </form>
        </div>
    </div>
</body>
</html>


<style>
    /* General styles */
    body {
        font-family: 'Arial', sans-serif;
        font-size: 14px;
        background: linear-gradient(135deg, #007bff, #0056b3);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        overflow: hidden;
        animation: gradientAnimation 10s ease infinite;
    }

    @keyframes gradientAnimation {
        0% {
            background: linear-gradient(135deg, #007bff, #0056b3);
        }
        50% {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
        }
        100% {
            background: linear-gradient(135deg, #007bff, #0056b3);
        }
    }

    .login-container {
        width: 100%;
        max-width: 400px;
        padding: 20px;
        animation: fadeIn 1.5s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-card {
        background-color: rgba(255, 255, 255, 0.9);
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        padding: 30px 25px;
        transform: scale(0.9);
        animation: zoomIn 1.2s ease-in-out forwards;
    }

    @keyframes zoomIn {
        from {
            transform: scale(0.8);
        }
        to {
            transform: scale(1);
        }
    }

    .login-card h2 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 22px;
        color: #343a40;
        font-weight: bold;
        animation: textPop 1.2s ease forwards;
    }

    @keyframes textPop {
        from {
            letter-spacing: -2px;
            opacity: 0;
        }
        to {
            letter-spacing: 1px;
            opacity: 1;
        }
    }

    /* Input fields styling */
    .form-control {
        font-size: 14px;
        border-radius: 8px;
        padding: 10px;
        border: 1px solid #ced4da;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
        transform: translateY(-2px);
    }

    /* Button styles */
    .btn-primary {
        font-size: 14px;
        font-weight: bold;
        border-radius: 8px;
        padding: 10px 15px;
        width: 100%;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #004085;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
    }

    /* Alert box styling */
    .alert {
        font-size: 14px;
        margin-bottom: 15px;
        animation: fadeIn 0.8s ease-in-out;
    }

    /* Media query for smaller screens */
    @media (max-width: 576px) {
        .login-card {
            padding: 15px;
        }

        .login-card h2 {
            font-size: 18px;
        }
    }
</style>