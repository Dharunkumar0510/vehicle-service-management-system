<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Service Center</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        /* Header Section */
        .header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            font-size: 24px;
        }

        /* Main Content */
        .container {
            width: 90%;
            max-width: 600px;
            background: white;
            padding: 20px;
            margin: 50px auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 12px 20px;
            margin: 10px;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            color: white;
            border-radius: 5px;
            transition: 0.3s;
        }

        .btn-login {
            background-color: #3498db;
        }

        .btn-register {
            background-color: #27ae60;
        }

        .btn:hover {
            opacity: 0.8;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                width: 95%;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        🚗 Vehicle Service Center 🚗
    </div>

    <div class="container">
        <h2>Welcome to Vehicle Service Center</h2>
        <p>Your trusted partner for vehicle maintenance and services.</p>
        <a href="login.php" class="btn btn-login">Login</a>
        <a href="register.php" class="btn btn-register">Register</a>
    </div>

</body>
</html>
