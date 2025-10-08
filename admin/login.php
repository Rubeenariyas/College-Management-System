<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $conn = mysqli_connect("localhost", "root", "", "college_website");

    $sql = "SELECT * FROM users WHERE username = '$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($result && $result->num_rows == 1) {
        header("Location:index.php");
    } else {
        $error_message = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Educational Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        /* Background Styling */
        body {
            font-family: 'Roboto', sans-serif;
            background: url('uploads/WhatsApp Image 2024-12-02 at 18.35.40_80d8a368.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #004953;
        }

        /* Main Login Container */
        .login-container {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            padding: 30px;
            max-width: 450px;
            margin: 80px auto;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        /* Header Section */
        .login-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-header img {
            width: 80px;
            margin-bottom: 10px;
        }

        .login-header h2 {
            font-size: 28px;
            font-weight: bold;
            color: #004953;
        }

        /* Form Styling */
        .form-control {
            border: 1px solid #004953;
            border-radius: 8px;
        }

        /* Button Styling */
        .btn-primary {
            background-color: #004953;
            border: none;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: #003f45;
        }

        /* Footer Section */
        .login-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-header">
                <!-- Replace with your logo -->
                <img src="uploads/Al-Ameen-College-Logo_1.webp" alt="Logo">
                <h2>Welcome to Admin Portal</h2>
                <p style="font-size: 16px; color: #777;">Your gateway to managing academic resources</p>
            </div>
            <form action="login.php" method="POST">
                <?php if (isset($error_message)) { echo "<div class='alert alert-danger'>$error_message</div>"; } ?>
                <div class="form-group mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <div class="login-footer">
                <p>2024 AL AMEEN MEDICAL SCIENCE. </p>
            </div>
        </div>
    </div>
</body>
</html>
