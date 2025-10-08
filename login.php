<?php
session_start();
include('includes/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE username = '$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($result && $result->num_rows == 1) {
        header("Location: admin/index.php");
    } else {
        $error_message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            color: #004953;
        }
        .login-container {
            background-color: #ffffff;
            border: 1px solid #004953;
            border-radius: 8px;
            padding: 30px;
            max-width: 400px;
            margin: 100px auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .login-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .login-header img {
            width: 100px;
            height: auto;
            margin-bottom: 10px;
        }
        .login-header h2 {
            font-size: 24px;
            color: #004953;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #004953;
            border: none;
        }
        .btn-primary:hover {
            background-color: #003f45;
        }
        .form-control {
            border: 1px solid #004953;
        }
        .alert {
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-header">
                <img src="path-to-your-image/logo.png" alt="Logo">
                <h2>Admin Login</h2>
            </div>
            <form action="login.php" method="POST">
                <?php if (isset($error_message)) { echo "<div class='alert alert-danger'>$error_message</div>"; } ?>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" name="username" placeholder="Enter username" required>
                </div>
                <div class="form-group mt-3">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-4">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
