<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out...</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: white;
        }

        /* Logout Container */
        .logout-container {
            background: rgba(255, 255, 255, 0.2);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.2);
            max-width: 400px;
            text-align: center;
            backdrop-filter: blur(10px);
            animation: fadeIn 1s ease-in-out;
        }

        h2 {
            color: #fff;
            font-size: 24px;
        }

        p {
            font-size: 16px;
            color: #ddd;
        }

        .redirect-message {
            font-size: 14px;
            color: #bbb;
            margin-top: 10px;
        }

        /* Redirect Button */
        .redirect-btn {
            background: white;
            color: #2575fc;
            border: none;
            padding: 12px 24px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
            display: inline-block;
            text-decoration: none;
            transition: 0.3s;
        }

        .redirect-btn:hover {
            background: #2575fc;
            color: white;
        }

        /* Fade-In Animation */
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

    </style>
    <script>
        // Auto Redirect to Homepage in 5 seconds
        setTimeout(function() {
            window.location.href = "index.php";
        }, 5000);
    </script>
</head>
<body>

    <div class="logout-container">
        <h2>You have been logged out</h2>
        <p>Thank you for using our service. You will be redirected to the homepage shortly.</p>
        <p class="redirect-message">If you are not redirected, click the button below.</p>
        <a href="index.php" class="redirect-btn">Go to Homepage</a>
    </div>

</body>
</html>
