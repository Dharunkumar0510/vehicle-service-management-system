<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_email = $_SESSION['email'];
    $vehicle = $_POST['vehicle'];
    $service_type = $_POST['service_type'];

    $sql = "INSERT INTO service_requests (customer_email, vehicle, service_type, status) VALUES ('$customer_email', '$vehicle', '$service_type', 'Pending')";
    if ($conn->query($sql) === TRUE) {
        $message = "✅ Service request submitted successfully!";
    } else {
        $message = "❌ Error submitting request: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Service - Vehicle Service Center</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        /* Container */
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #2c3e50;
        }

        /* Form */
        form {
            display: flex;
            flex-direction: column;
        }

        label {
            text-align: left;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }

        input, select {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
            width: 100%;
            box-sizing: border-box;
        }

        /* Button */
        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit {
            background: #3498db;
            color: white;
        }

        .btn-submit:hover {
            background: #2980b9;
        }

        .btn-dashboard {
            background: #2c3e50;
            color: white;
            text-decoration: none;
            text-align: center;
            display: block;
        }

        .btn-dashboard:hover {
            background: #1a252f;
        }

        /* Success Message */
        .message {
            margin-top: 15px;
            font-size: 16px;
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Request a Service</h2>

        <?php if ($message): ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="post">
            <label for="vehicle">Vehicle:</label>
            <input type="text" name="vehicle" id="vehicle" required>

            <label for="service_type">Service Type:</label>
            <select name="service_type" id="service_type">
                <option value="Oil Change">Oil Change</option>
                <option value="Tire Replacement">Tire Replacement</option>
                <option value="Engine Repair">Engine Repair</option>
            </select>

            <button type="submit" class="btn btn-submit">Submit Request</button>
        </form>

        <!-- Back to Dashboard Button -->
        <a href="dashboard.php" class="btn btn-dashboard">🔙 Back to Dashboard</a>
    </div>

</body>
</html>
