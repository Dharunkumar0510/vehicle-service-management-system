<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$result = $conn->query("SELECT * FROM service_requests WHERE customer_email='$email'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Status - Vehicle Service Center</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        /* Container */
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        tr:hover {
            background: #e9ecef;
        }

        /* Status Styling */
        .status {
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
        }

        .status.pending {
            background: #f39c12;
            color: white;
        }

        .status.in-progress {
            background: #17a2b8;
            color: white;
        }

        .status.completed {
            background: #28a745;
            color: white;
        }

        .status.cancelled {
            background: #dc3545;
            color: white;
        }

        /* Button */
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-dashboard {
            background: #2c3e50;
            color: white;
            text-align: center;
        }

        .btn-dashboard:hover {
            background: #1a252f;
        }

    </style>
</head>
<body>

    <div class="container">
        <h2>Service Status</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Vehicle</th>
                <th>Service Type</th>
                <th>Status</th>
                <th>Assigned Mechanic</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['vehicle']); ?></td>
                    <td><?php echo htmlspecialchars($row['service_type']); ?></td>
                    <td>
                        <span class="status 
                            <?php 
                                echo ($row['status'] == 'Pending') ? 'pending' : 
                                     (($row['status'] == 'In Progress') ? 'in-progress' : 
                                     (($row['status'] == 'Completed') ? 'completed' : 'cancelled'));
                            ?>">
                            <?php echo htmlspecialchars($row['status']); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($row['assigned_mechanic']) ?: 'Not Assigned'; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

        <!-- Back to Dashboard Button -->
        <a href="dashboard.php" class="btn btn-dashboard">🔙 Back to Dashboard</a>
    </div>

</body>
</html>
