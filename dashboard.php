<?php
session_start();
include 'db.php';

// Ensure the user is logged in
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

// Fetch user details
$email = $_SESSION['email'];
$user_query = $conn->query("SELECT name FROM users WHERE email='$email'");
$user = $user_query->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - Vehicle Service Center</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        /* Navbar */
        nav {
            background: #2c3e50;
            padding: 15px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            margin: 0 15px;
            padding: 10px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }

        nav a:hover {
            background: #3498db;
        }

        /* Container */
        .container {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h2, h3 {
            color: #2c3e50;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #2c3e50;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #f1f1f1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                width: 95%;
            }

            nav a {
                display: block;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>

    <nav>
        <a href="service_request.php">Schedule Service</a> 
        <a href="service_status.php">Track Service</a> 
        <a href="service_history.php">View History</a> 
        <a href="logout.php">Logout</a>
    </nav>

    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
        <h3>Your Active Service Requests</h3>

        <table>
            <tr>
                <th>Vehicle</th>
                <th>Service Type</th>
                <th>Status</th>
                <th>Assigned Mechanic</th>
            </tr>
            <?php
            $services = $conn->query("SELECT * FROM service_requests WHERE customer_email='$email'");

            if ($services->num_rows > 0) {
                while ($row = $services->fetch_assoc()) {
                    echo "<tr>
                        <td>" . htmlspecialchars($row['vehicle']) . "</td>
                        <td>" . htmlspecialchars($row['service_type']) . "</td>
                        <td>" . htmlspecialchars($row['status']) . "</td>
                        <td>" . htmlspecialchars($row['assigned_mechanic']) . "</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No active service requests found.</td></tr>";
            }
            ?>
        </table>
    </div>

</body>
</html>
